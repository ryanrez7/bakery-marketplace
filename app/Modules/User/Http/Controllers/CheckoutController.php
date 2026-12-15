<?php

namespace App\Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $cart = session()->get('cart', []);

        $request->validate([
            'produk_dipilih' => 'required|array|min:1',
            'produk_dipilih.*' => 'required|integer',
        ], [
            'produk_dipilih.required' => 'Pilih minimal satu produk.',
            'produk_dipilih.min' => 'Pilih minimal satu produk.',
        ]);

        $selectedIds = $request->produk_dipilih;
        $items = [];

        foreach ($selectedIds as $id) {
            if (!isset($cart[$id])) {
                return redirect()->route('cart.index')
                    ->with('error', 'Produk tidak ditemukan di keranjang.');
            }

            $items[$id] = $cart[$id];
        }

        $tokoIds = array_unique(
            array_column($items, 'toko_id')
        );

        if (count($tokoIds) > 1) {
            return redirect()->route('cart.index')
                ->with('error', 'Produk yang dipilih harus berasal dari toko yang sama.');
        }

        $total = 0;

        foreach ($items as $item) {
            $total += $item['harga'] * $item['jumlah'];
        }

        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        session()->put('checkout_items', $items);
        session()->put('checkout_toko_id', reset($tokoIds));

        $namaPenerima = $user->name ?? '';
        $noHpPenerima = $user->no_hp ?? '';

        return view('user::checkout', compact(
            'items',
            'total',
            'namaPenerima',
            'noHpPenerima'
        ));
    }

    public function store(Request $request)
    {
        // Validasi data checkout
        $request->validate([
            'nama_penerima' => 'required|string|max:100',
            'no_hp_penerima' => 'required|string|max:20',
            'tgl_ambil' => 'required|date|after_or_equal:today',
            'jam_ambil' => 'required|date_format:H:i',
        ]);

        // Ambil produk checkout dari session
        $items = session()->get('checkout_items', []);

        if (empty($items)) {
            return redirect()->route('cart.index')
                ->with('error', 'Data checkout tidak ditemukan.');
        }

        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        try {
            $pesananId = DB::transaction(function () use ($items, $request, $user) {

                $produkIds = array_keys($items);

                // Ambil data produk terbaru dari database
                $produks = DB::table('produk')
                    ->whereIn('id', $produkIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                if ($produks->count() !== count($items)) {
                    throw new \Exception('Ada produk yang sudah tidak tersedia.');
                }

                $tokoIds = $produks->pluck('toko_id')
                    ->unique()
                    ->values();

                // Pastikan produk berasal dari satu toko
                if ($tokoIds->count() !== 1) {
                    throw new \Exception('Produk harus berasal dari toko yang sama.');
                }

                $tokoId = $tokoIds->first();

                // Hitung total berdasarkan harga database terbaru
                $total = 0;

                foreach ($items as $id => $item) {
                    $produk = $produks->get($id);

                    if ($produk->stok < $item['jumlah']) {
                        throw new \Exception(
                            'Stok produk ' . $produk->nama_produk . ' tidak mencukupi.'
                        );
                    }

                    $total += $produk->harga * $item['jumlah'];
                }

                // Buat kode transaksi unik
                do {
                    $kodeTransaksi = 'BM-' . now()->format('Ymd')
                        . '-' . Str::upper(Str::random(8));
                } while (
                    DB::table('pesanan')
                        ->where('kode_transaksi', $kodeTransaksi)
                        ->exists()
                );

                // Simpan pesanan
                $pesananId = DB::table('pesanan')->insertGetId([
                    'kode_transaksi' => $kodeTransaksi,
                    'pelanggan_id' => $user->id,
                    'toko_id' => $tokoId,
                    'tgl_ambil' => $request->tgl_ambil,
                    'jam_ambil' => $request->jam_ambil,
                    'total_bayar' => $total,
                    'status_pembayaran' => 'pending',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Simpan detail pesanan
                foreach ($items as $id => $item) {
                    $produk = $produks->get($id);

                    DB::table('detail_pesanan')->insert([
                        'pesanan_id' => $pesananId,
                        'produk_id' => $produk->id,
                        'jumlah' => $item['jumlah'],
                        'harga_satuan' => $produk->harga,
                        'catatan' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                return $pesananId;
            });

            // Simpan ID pesanan untuk proses pembayaran berikutnya
            session()->put('checkout_pesanan_id', $pesananId);

            return redirect()->route('payment.show', $pesananId);

        } catch (\Exception $e) {
            return redirect()->route('cart.index')
                ->with('error', $e->getMessage());
        }
    }
}
