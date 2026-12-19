<?php

namespace App\Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentNotificationController extends Controller
{
    public function __invoke(Request $request)
    {
        $notification = $request->all();

        // Ambil data notifikasi dari Midtrans.
        $orderId = $notification['order_id'] ?? null;
        $statusCode = $notification['status_code'] ?? null;
        $grossAmount = $notification['gross_amount'] ?? null;
        $signatureKey = $notification['signature_key'] ?? null;

        if (!$orderId || !$statusCode || !$grossAmount || !$signatureKey) {
            return response()->json([
                'message' => 'Data notifikasi tidak lengkap.'
            ], 400);
        }

        // Verifikasi tanda tangan dari Midtrans.
        $serverKey = config('midtrans.server_key');

        $expectedSignature = hash(
            'sha512',
            $orderId . $statusCode . $grossAmount . $serverKey
        );

        if (!hash_equals($expectedSignature, $signatureKey)) {
            return response()->json([
                'message' => 'Signature tidak valid.'
            ], 403);
        }

        // Tentukan status pembayaran.
        $transactionStatus = $notification['transaction_status'] ?? '';
        $fraudStatus = $notification['fraud_status'] ?? '';

        if (
            $transactionStatus === 'settlement' ||
            ($transactionStatus === 'capture' && $fraudStatus === 'accept')
        ) {
            $newStatus = 'paid';
        } elseif (
            $transactionStatus === 'pending' ||
            ($transactionStatus === 'capture' && $fraudStatus === 'challenge')
        ) {
            $newStatus = 'pending';
        } elseif ($transactionStatus === 'expire') {
            $newStatus = 'expired';
        } elseif (
            $transactionStatus === 'cancel' ||
            $transactionStatus === 'deny'
        ) {
            $newStatus = 'cancelled';
        } else {
            return response()->json([
                'message' => 'Status transaksi tidak diproses.'
            ], 200);
        }

        DB::transaction(function () use (
            $orderId,
            $grossAmount,
            $newStatus,
            $notification
        ) {
            // Cari pembayaran dan kunci baris selama transaksi.
            $payment = DB::table('pembayaran')
                ->where('kode_pembayaran', $orderId)
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                abort(404, 'Data pembayaran tidak ditemukan.');
            }

            $pesanan = DB::table('pesanan')
                ->where('id', $payment->pesanan_id)
                ->lockForUpdate()
                ->first();

            if (!$pesanan) {
                abort(404, 'Data pesanan tidak ditemukan.');
            }

            // Pastikan nominal notifikasi sesuai total pesanan.
            $nominalNotifikasi = (int) round((float) $grossAmount * 100);
            $nominalPesanan = (int) $pesanan->total_bayar * 100;

            if ($nominalNotifikasi !== $nominalPesanan) {
                abort(400, 'Nominal pembayaran tidak sesuai.');
            }

            // Pembayaran yang sudah lunas tidak boleh turun status.
            $finalStatus = $payment->status === 'paid'
                ? 'paid'
                : $newStatus;

            DB::table('pembayaran')
                ->where('id', $payment->id)
                ->update([
                    'status' => $finalStatus,
                    'midtrans_transaction_id' =>
                        $notification['transaction_id'] ?? null,
                    'paid_at' => $finalStatus === 'paid'
                        ? ($payment->paid_at ?? now())
                        : $payment->paid_at,
                    'updated_at' => now(),
                ]);

            DB::table('pesanan')
                ->where('id', $pesanan->id)
                ->update([
                    'status_pembayaran' => $finalStatus,
                    'updated_at' => now(),
                ]);

            // Buat voucher hanya setelah pembayaran berhasil.
            if ($finalStatus === 'paid') {
                $voucherExists = DB::table('voucher')
                    ->where('pesanan_id', $pesanan->id)
                    ->exists();

                if (!$voucherExists) {
                    DB::table('voucher')->insert([
                        'pesanan_id' => $pesanan->id,
                        'kode_qr' => Str::random(48),
                        'tgl_ambil' => $pesanan->tgl_ambil,
                        'jam_ambil' => $pesanan->jam_ambil,
                        'status' => 'active',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });

        return response()->json([
            'message' => 'Notifikasi pembayaran berhasil diproses.'
        ], 200);
    }
}
