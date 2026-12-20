<?php

namespace App\Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    /**
     * Ambil data menu beserta relasi toko, bakery, dan produk Outlet.
     */
    private function getMenuRows(array $ids, bool $lock = false)
    {
        $query = DB::table('menu as m')
            ->join('toko as t', 't.id', '=', 'm.toko_id')
            ->leftJoin('bakeries as b', 'b.id', '=', 't.bakery_id')
            ->leftJoin('products as p', 'p.menu_id', '=', 'm.id')
            ->whereIn('m.id', $ids)
            ->select(
                'm.id',
                'm.toko_id',
                'm.nama_menu',
                'm.harga',
                'm.foto',
                'm.status',
                't.nama_toko',
                't.bakery_id as toko_bakery_id',
                'b.is_active as bakery_active',
                'p.id as product_id',
                'p.bakery_id as product_bakery_id',
                'p.is_available'
            );

        if ($lock) {
            $query->lockForUpdate();
        }

        return $query->get()->keyBy('id');
    }

    /**
     * Pastikan menu siap dibeli dan dapat diterbitkan menjadi voucher.
     */
    private function validatePurchasableMenu($menu): void
    {
        if ($menu->status !== 'Tersedia') {
            throw new \Exception(
                "Menu {$menu->nama_menu} sedang tidak tersedia."
            );
        }

        if (
            !$menu->toko_bakery_id ||
            (int) $menu->bakery_active !== 1
        ) {
            throw new \Exception(
                "Outlet untuk menu {$menu->nama_menu} belum aktif atau belum terhubung."
            );
        }

        if (
            !$menu->product_id ||
            (int) $menu->product_bakery_id !== (int) $menu->toko_bakery_id ||
            !(bool) $menu->is_available
        ) {
            throw new \Exception(
                "Produk Outlet untuk menu {$menu->nama_menu} belum siap. Periksa sinkronisasi produk Outlet."
            );
        }
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $request->validate([
            'produk_dipilih' => 'required|array|min:1',
            'produk_dipilih.*' => 'required|integer',
        ], [
            'produk_dipilih.required' => 'Pilih minimal satu produk.',
            'produk_dipilih.min' => 'Pilih minimal satu produk.',
        ]);

        $cart = session()->get('cart', []);

        $selectedIds = collect($request->produk_dipilih)
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        try {
            $items = [];

            foreach ($selectedIds as $id) {
                if (!isset($cart[$id])) {
                    throw new \Exception(
                        'Ada menu yang tidak ditemukan di keranjang.'
                    );
                }
            }

            $menus = $this->getMenuRows($selectedIds);

            if ($menus->count() !== count($selectedIds)) {
                throw new \Exception(
                    'Ada menu yang sudah tidak tersedia.'
                );
            }

            $tokoIds = [];

            foreach ($selectedIds as $id) {
                $menu = $menus->get($id);

                $this->validatePurchasableMenu($menu);

                $jumlah = (int) ($cart[$id]['jumlah'] ?? 0);

                if ($jumlah < 1) {
                    throw new \Exception(
                        'Jumlah menu tidak valid.'
                    );
                }

                $harga = (int) round((float) $menu->harga);

                if ($harga < 1) {
                    throw new \Exception(
                        'Harga menu tidak valid.'
                    );
                }

                $tokoIds[] = (int) $menu->toko_id;

                $items[$id] = [
                    'id' => (int) $menu->id,
                    'toko_id' => (int) $menu->toko_id,
                    'nama_produk' => $menu->nama_menu,
                    'nama_toko' => $menu->nama_toko,
                    'harga' => $harga,
                    'image' => $menu->foto,
                    'jumlah' => $jumlah,
                ];
            }

            if (count(array_unique($tokoIds)) !== 1) {
                throw new \Exception(
                    'Produk yang dipilih harus berasal dari toko yang sama.'
                );
            }

            $total = 0;

            foreach ($items as $item) {
                $total += $item['harga'] * $item['jumlah'];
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

        } catch (\Throwable $e) {
            return redirect()
                ->route('cart.index')
                ->with('error', $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_penerima' => 'required|string|max:100',
            'no_hp_penerima' => 'required|string|max:20',
            'tgl_ambil' => 'required|date|after_or_equal:today',
            'jam_ambil' => 'required|date_format:H:i',
        ]);

        $items = session()->get('checkout_items', []);

        if (empty($items)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Data checkout tidak ditemukan.');
        }

        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        try {
            $transaksiId = DB::transaction(function () use (
                $items,
                $request,
                $user
            ) {
                $menuIds = array_map('intval', array_keys($items));

                $menus = $this->getMenuRows($menuIds, true);

                if ($menus->count() !== count($items)) {
                    throw new \Exception(
                        'Ada menu yang sudah tidak tersedia.'
                    );
                }

                $tokoIds = [];
                $total = 0;
                $detailItems = [];

                foreach ($items as $id => $item) {
                    $id = (int) $id;
                    $menu = $menus->get($id);

                    if (!$menu) {
                        throw new \Exception(
                            'Menu tidak ditemukan.'
                        );
                    }

                    $this->validatePurchasableMenu($menu);

                    $jumlah = (int) ($item['jumlah'] ?? 0);
                    $harga = (int) round((float) $menu->harga);

                    if ($jumlah < 1 || $harga < 1) {
                        throw new \Exception(
                            'Jumlah atau harga menu tidak valid.'
                        );
                    }

                    $subtotal = $harga * $jumlah;

                    $total += $subtotal;
                    $tokoIds[] = (int) $menu->toko_id;

                    $detailItems[] = [
                        'menu_id' => $menu->id,
                        'jumlah' => $jumlah,
                        'harga' => $harga,
                        'subtotal' => $subtotal,
                    ];
                }

                $tokoIds = array_unique($tokoIds);

                if (count($tokoIds) !== 1) {
                    throw new \Exception(
                        'Produk yang dipilih harus berasal dari toko yang sama.'
                    );
                }

                if ($total < 1) {
                    throw new \Exception(
                        'Total transaksi tidak valid.'
                    );
                }

                do {
                    $kodeTransaksi = 'BM-' . now()->format('Ymd')
                        . '-' . Str::upper(Str::random(8));
                } while (
                    DB::table('transaksi')
                        ->where('kode_transaksi', $kodeTransaksi)
                        ->exists()
                );

                $transaksiId = DB::table('transaksi')->insertGetId([
                    'toko_id' => reset($tokoIds),
                    'user_id' => $user->id,
                    'kode_transaksi' => $kodeTransaksi,
                    'total_harga' => $total,
                    'komisi' => 0,
                    'status' => 'Menunggu',
                    'tanggal_transaksi' => now(),
                    'nama_penerima' => $request->nama_penerima,
                    'no_hp_penerima' => $request->no_hp_penerima,
                    'tgl_ambil' => $request->tgl_ambil,
                    'jam_ambil' => $request->jam_ambil,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($detailItems as $detail) {
                    DB::table('detail_transaksi')->insert([
                        'transaksi_id' => $transaksiId,
                        'menu_id' => $detail['menu_id'],
                        'jumlah' => $detail['jumlah'],
                        'harga' => $detail['harga'],
                        'subtotal' => $detail['subtotal'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                return $transaksiId;
            });

            session()->put('checkout_transaksi_id', $transaksiId);

            return redirect()->route(
                'payment.show',
                $transaksiId
            );

        } catch (\Throwable $e) {
            report($e);

            return redirect()
                ->route('cart.index')
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }
}