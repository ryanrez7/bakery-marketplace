<?php

namespace App\Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function show($id)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $pesanan = DB::table('pesanan')
            ->where('id', $id)
            ->where('pelanggan_id', $user->id)
            ->first();

        if (!$pesanan) {
            abort(404, 'Pesanan tidak ditemukan.');
        }

        $payment = DB::table('pembayaran')
            ->where('pesanan_id', $pesanan->id)
            ->first();

        // Periksa batas waktu pembayaran.
        if (
            $payment &&
            $payment->status === 'pending' &&
            now()->greaterThanOrEqualTo($payment->waktu_kedaluwarsa)
        ) {
            DB::transaction(function () use ($payment, $pesanan) {
                DB::table('pembayaran')
                    ->where('id', $payment->id)
                    ->where('status', 'pending')
                    ->update([
                        'status' => 'expired',
                        'updated_at' => now(),
                    ]);

                DB::table('pesanan')
                    ->where('id', $pesanan->id)
                    ->where('status_pembayaran', 'pending')
                    ->update([
                        'status_pembayaran' => 'expired',
                        'updated_at' => now(),
                    ]);
            });

            $payment = DB::table('pembayaran')
                ->where('pesanan_id', $pesanan->id)
                ->first();

            $pesanan = DB::table('pesanan')
                ->where('id', $pesanan->id)
                ->first();
        }

        $items = DB::table('detail_pesanan')
            ->join(
                'produk',
                'detail_pesanan.produk_id',
                '=',
                'produk.id'
            )
            ->where('detail_pesanan.pesanan_id', $pesanan->id)
            ->select(
                'produk.nama_produk',
                'detail_pesanan.jumlah',
                'detail_pesanan.harga_satuan'
            )
            ->get();

        return view('user::payment', compact(
            'pesanan',
            'items',
            'payment'
        ));
    }

    public function create(Request $request, $id)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        try {
            $pesanan = DB::table('pesanan')
                ->where('id', $id)
                ->where('pelanggan_id', $user->id)
                ->first();

            if (!$pesanan) {
                abort(404, 'Pesanan tidak ditemukan.');
            }

            if ($pesanan->status_pembayaran === 'paid') {
                return redirect()
                    ->route('payment.show', $id)
                    ->with('success', 'Pesanan ini sudah dibayar.');
            }

            // Ambil data pembayaran sebelumnya.
            $payment = DB::table('pembayaran')
                ->where('pesanan_id', $pesanan->id)
                ->first();

            // Gunakan transaksi aktif jika masih tersedia.
            if (
                $payment &&
                $payment->status === 'pending' &&
                now()->lt($payment->waktu_kedaluwarsa) &&
                $payment->snap_token
            ) {
                return redirect()->route('payment.show', $id);
            }

            // Pastikan konfigurasi Midtrans tersedia.
            $serverKey = config('midtrans.server_key');

            if (!$serverKey) {
                throw new \Exception(
                    'Midtrans Server Key belum dikonfigurasi.'
                );
            }

            \Midtrans\Config::$serverKey = $serverKey;
            \Midtrans\Config::$isProduction =
                (bool) config('midtrans.is_production', false);
            \Midtrans\Config::$isSanitized = true;
            \Midtrans\Config::$is3ds = true;

            // Ambil detail produk pesanan.
            $items = DB::table('detail_pesanan')
                ->join(
                    'produk',
                    'detail_pesanan.produk_id',
                    '=',
                    'produk.id'
                )
                ->where('detail_pesanan.pesanan_id', $pesanan->id)
                ->select(
                    'produk.id',
                    'produk.nama_produk',
                    'detail_pesanan.jumlah',
                    'detail_pesanan.harga_satuan'
                )
                ->get();

            if ($items->isEmpty()) {
                throw new \Exception(
                    'Detail produk pesanan tidak ditemukan.'
                );
            }

            // Buat ID transaksi baru untuk setiap percobaan pembayaran.
            $kodePembayaran = 'PAY-' . Str::upper(
                Str::random(12)
            );

            $itemDetails = [];

            foreach ($items as $item) {
                $itemDetails[] = [
                    'id' => (string) $item->id,
                    'price' => (int) $item->harga_satuan,
                    'quantity' => (int) $item->jumlah,
                    'name' => Str::limit(
                        $item->nama_produk,
                        50,
                        ''
                    ),
                ];
            }

            $params = [
                'transaction_details' => [
                    'order_id' => $kodePembayaran,
                    'gross_amount' => (int) $pesanan->total_bayar,
                ],

                'item_details' => $itemDetails,

                'customer_details' => [
                    'first_name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->no_hp ?? '',
                ],

                // Batas waktu pembayaran 15 menit.
                'expiry' => [
                    'start_time' => now()->format(
                        'Y-m-d H:i:s O'
                    ),
                    'unit' => 'minute',
                    'duration' => 15,
                ],
            ];

            // Minta Snap Token ke Midtrans.
            $snapResponse = \Midtrans\Snap::createTransaction(
                $params
            );

            if (
                empty($snapResponse->token) ||
                empty($snapResponse->redirect_url)
            ) {
                throw new \Exception(
                    'Midtrans tidak mengembalikan data pembayaran.'
                );
            }

            // Simpan data pembayaran.
            $data = [
                'metode_pembayaran' => null,
                'kode_pembayaran' => $kodePembayaran,
                'snap_token' => $snapResponse->token,
                'snap_redirect_url' => $snapResponse->redirect_url,
                'midtrans_transaction_id' => null,
                'status' => 'pending',
                'waktu_kedaluwarsa' => now()->addMinutes(15),
                'paid_at' => null,
                'updated_at' => now(),
            ];

            if ($payment) {
                DB::table('pembayaran')
                    ->where('id', $payment->id)
                    ->update($data);
            } else {
                $data['pesanan_id'] = $pesanan->id;
                $data['created_at'] = now();

                DB::table('pembayaran')->insert($data);
            }

            DB::table('pesanan')
                ->where('id', $pesanan->id)
                ->update([
                    'status_pembayaran' => 'pending',
                    'updated_at' => now(),
                ]);

            return redirect()
                ->route('payment.show', $id)
                ->with('success', 'Halaman pembayaran berhasil dibuat.');

        } catch (\Throwable $e) {
            report($e);

            return redirect()
                ->route('payment.show', $id)
                ->with(
                    'error',
                    'Gagal membuat pembayaran. Silakan coba lagi.'
                );
        }
    }
}