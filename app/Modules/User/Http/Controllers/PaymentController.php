<?php

namespace App\Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    private function configureMidtrans(): void
    {
        $serverKey = config('midtrans.server_key');

        if (!$serverKey) {
            throw new \RuntimeException('Midtrans Server Key belum dikonfigurasi.');
        }

        \Midtrans\Config::$serverKey = $serverKey;
        \Midtrans\Config::$isProduction = (bool) config('midtrans.is_production', false);
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;
    }

    /**
     * Menampilkan halaman pembayaran milik pengguna yang sedang login.
     */
    public function show($id)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $transaksi = DB::table('transaksi')
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        if (!$transaksi) {
            abort(404, 'Transaksi tidak ditemukan.');
        }

        $payment = DB::table('pembayaran')
            ->where('transaksi_id', $transaksi->id)
            ->first();

        // Tandai kedaluwarsa berdasarkan batas waktu Snap.
        // Notifikasi sukses yang valid tetap dapat memproses transaksi
        // walaupun notifikasinya datang terlambat.
        if (
            $payment &&
            $payment->status === 'pending' &&
            $payment->waktu_kedaluwarsa &&
            now()->greaterThanOrEqualTo($payment->waktu_kedaluwarsa)
        ) {
            DB::table('pembayaran')
                ->where('id', $payment->id)
                ->where('status', 'pending')
                ->update([
                    'status' => 'expired',
                    'updated_at' => now(),
                ]);

            $payment = DB::table('pembayaran')
                ->where('transaksi_id', $transaksi->id)
                ->first();
        }

        $items = DB::table('detail_transaksi as d')
            ->join('menu as m', 'm.id', '=', 'd.menu_id')
            ->where('d.transaksi_id', $transaksi->id)
            ->select(
                'm.nama_menu as nama_produk',
                'm.foto as gambar',
                'd.jumlah',
                'd.harga as harga_satuan'
            )
            ->get();

        // Menjaga nama properti agar tetap cocok dengan payment.blade.php.
        $pesanan = (object) array_merge((array) $transaksi, [
            'total_bayar' => $transaksi->total_harga,
            'status_pembayaran' => $payment->status ?? 'unpaid',
        ]);

        return view('user::payment', compact(
            'pesanan',
            'items',
            'payment'
        ));
    }

    /**
     * Membuat Snap Token pembayaran.
     */
    public function create(Request $request, $id)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        try {
            $this->configureMidtrans();

            $result = DB::transaction(function () use ($id, $user) {
                $transaksi = DB::table('transaksi')
                    ->where('id', $id)
                    ->where('user_id', $user->id)
                    ->lockForUpdate()
                    ->first();

                if (!$transaksi) {
                    abort(404, 'Transaksi tidak ditemukan.');
                }

                $payment = DB::table('pembayaran')
                    ->where('transaksi_id', $transaksi->id)
                    ->lockForUpdate()
                    ->first();

                if ($payment && $payment->status === 'paid') {
                    return redirect()
                        ->route('payment.show', $id)
                        ->with('success', 'Transaksi ini sudah dibayar.');
                }

                if ($transaksi->status === 'Diterima') {
                    return redirect()
                        ->route('payment.show', $id)
                        ->with('success', 'Transaksi ini sudah dikonfirmasi.');
                }

                if (
                    $payment &&
                    $payment->status === 'pending' &&
                    $payment->snap_token &&
                    $payment->waktu_kedaluwarsa &&
                    now()->lt($payment->waktu_kedaluwarsa)
                ) {
                    return redirect()->route('payment.show', $id);
                }

                if (
                    $payment &&
                    $payment->status === 'pending' &&
                    $payment->waktu_kedaluwarsa &&
                    now()->greaterThanOrEqualTo($payment->waktu_kedaluwarsa)
                ) {
                    DB::table('pembayaran')
                        ->where('id', $payment->id)
                        ->update([
                            'status' => 'expired',
                            'updated_at' => now(),
                        ]);
                }

                $items = DB::table('detail_transaksi as d')
                    ->join('menu as m', 'm.id', '=', 'd.menu_id')
                    ->where('d.transaksi_id', $transaksi->id)
                    ->select(
                        'm.id',
                        'm.nama_menu',
                        'd.jumlah',
                        'd.harga',
                        'd.subtotal'
                    )
                    ->get();

                if ($items->isEmpty()) {
                    throw new \RuntimeException(
                        'Detail transaksi tidak ditemukan.'
                    );
                }

                $total = (int) round((float) $transaksi->total_harga);
                $itemTotal = 0;
                $itemDetails = [];

                foreach ($items as $item) {
                    $harga = (int) round((float) $item->harga);
                    $jumlah = (int) $item->jumlah;

                    if ($harga < 1 || $jumlah < 1) {
                        throw new \RuntimeException(
                            'Harga atau jumlah menu tidak valid.'
                        );
                    }

                    $itemTotal += $harga * $jumlah;

                    $itemDetails[] = [
                        'id' => (string) $item->id,
                        'price' => $harga,
                        'quantity' => $jumlah,
                        'name' => Str::limit($item->nama_menu, 50, ''),
                    ];
                }

                if ($itemTotal !== $total) {
                    throw new \RuntimeException(
                        'Total detail transaksi tidak sama dengan total pembayaran.'
                    );
                }

                $kodePembayaran = 'PAY-' . Str::upper(Str::random(16));

                $params = [
                    'transaction_details' => [
                        'order_id' => $kodePembayaran,
                        'gross_amount' => $total,
                    ],
                    'item_details' => $itemDetails,
                    'customer_details' => [
                        'first_name' => $transaksi->nama_penerima
                            ?: $user->name,
                        'email' => $user->email,
                        'phone' => $transaksi->no_hp_penerima
                            ?: ($user->no_hp ?? ''),
                    ],
                    'expiry' => [
                        'start_time' => now()->format('Y-m-d H:i:s O'),
                        'unit' => 'minute',
                        'duration' => 15,
                    ],
                ];

                $snapResponse = \Midtrans\Snap::createTransaction($params);

                if (
                    empty($snapResponse->token) ||
                    empty($snapResponse->redirect_url)
                ) {
                    throw new \RuntimeException(
                        'Midtrans tidak mengembalikan Snap Token.'
                    );
                }

                $paymentData = [
                    'metode_pembayaran' => null,
                    'kode_pembayaran' => $kodePembayaran,
                    'snap_token' => $snapResponse->token,
                    'snap_redirect_url' => $snapResponse->redirect_url,
                    'midtrans_transaction_id' => null,
                    'status' => 'pending',
                    'payment_type' => null,
                    'fraud_status' => null,
                    'waktu_kedaluwarsa' => now()->addMinutes(15),
                    'paid_at' => null,
                    'updated_at' => now(),
                ];

                if ($payment) {
                    DB::table('pembayaran')
                        ->where('id', $payment->id)
                        ->update($paymentData);
                } else {
                    $paymentData['transaksi_id'] = $transaksi->id;
                    $paymentData['created_at'] = now();

                    DB::table('pembayaran')->insert($paymentData);
                }

                return redirect()
                    ->route('payment.show', $id)
                    ->with('success', 'Halaman pembayaran berhasil dibuat.');
            });

            return $result;

        } catch (\Throwable $e) {
            report($e);

            return redirect()
                ->route('payment.show', $id)
                ->with(
                    'error',
                    'Gagal membuat pembayaran. Periksa konfigurasi Midtrans dan coba lagi.'
                );
        }
    }

    /**
     * Endpoint notifikasi Midtrans.
     * Dipanggil melalui routes/api.php, bukan dari browser pengguna.
     */
    public function notification(Request $request)
    {
        $data = $request->json()->all();

        $required = [
            'order_id',
            'status_code',
            'gross_amount',
            'signature_key',
            'transaction_status',
        ];

        foreach ($required as $field) {
            if (!isset($data[$field]) || $data[$field] === '') {
                return response()->json([
                    'message' => 'Data notifikasi tidak lengkap.',
                ], 422);
            }
        }

        // Signature Secret Key terpisah dari Server Key.
        $signatureSecret = config('midtrans.signature_secret_key');

        if (!$signatureSecret) {
            report(new \RuntimeException(
                'MIDTRANS_SIGNATURE_KEY belum dikonfigurasi.'
            ));

            return response()->json([
                'message' => 'Konfigurasi verifikasi Midtrans belum tersedia.',
            ], 503);
        }

        $expectedSignature = hash(
            'sha512',
            $data['order_id']
                . $data['status_code']
                . $data['gross_amount']
                . $signatureSecret
        );

        if (!hash_equals(
            $expectedSignature,
            strtolower((string) $data['signature_key'])
        )) {
            return response()->json([
                'message' => 'Signature notifikasi tidak valid.',
            ], 403);
        }

        $payment = DB::table('pembayaran')
            ->where('kode_pembayaran', $data['order_id'])
            ->first();

        if (!$payment) {
            return response()->json([
                'message' => 'Pembayaran tidak ditemukan.',
            ], 404);
        }

        $transaksi = DB::table('transaksi')
            ->where('id', $payment->transaksi_id)
            ->first();

        if (!$transaksi) {
            return response()->json([
                'message' => 'Transaksi tidak ditemukan.',
            ], 404);
        }

        $expectedAmount = number_format(
            (float) $transaksi->total_harga,
            2,
            '.',
            ''
        );

        $receivedAmount = number_format(
            (float) $data['gross_amount'],
            2,
            '.',
            ''
        );

        if ($expectedAmount !== $receivedAmount) {
            return response()->json([
                'message' => 'Nominal notifikasi tidak cocok dengan transaksi.',
            ], 422);
        }

        if (
            isset($data['currency']) &&
            strtoupper($data['currency']) !== 'IDR'
        ) {
            return response()->json([
                'message' => 'Mata uang pembayaran tidak valid.',
            ], 422);
        }

        $transactionStatus = strtolower(
            (string) $data['transaction_status']
        );

        $fraudStatus = strtolower(
            (string) ($data['fraud_status'] ?? '')
        );

        $isPaid = $data['status_code'] === '200'
            && (
                $transactionStatus === 'settlement' ||
                (
                    $transactionStatus === 'capture' &&
                    $fraudStatus === 'accept'
                )
            );

        try {
            if ($isPaid) {
                $this->processSuccessfulPayment($payment->id, $data);

                return response()->json([
                    'message' => 'Pembayaran berhasil diproses.',
                ]);
            }

            // Status challenge tidak dianggap lunas.
            $newStatus = match ($transactionStatus) {
                'pending', 'capture' => 'pending',
                'expire' => 'expired',
                'cancel', 'deny' => 'cancelled',
                default => null,
            };

            // Refund harus melalui alur rekonsiliasi tersendiri.
            // Jangan mengubah saldo atau voucher secara otomatis di sini.
            if ($newStatus === null) {
                return response()->json([
                    'message' => 'Notifikasi diterima untuk pemeriksaan lanjutan.',
                ]);
            }

            DB::transaction(function () use (
                $payment,
                $data,
                $newStatus,
                $fraudStatus
            ) {
                $lockedPayment = DB::table('pembayaran')
                    ->where('id', $payment->id)
                    ->lockForUpdate()
                    ->first();

                if (!$lockedPayment || $lockedPayment->status === 'paid') {
                    return;
                }

                DB::table('pembayaran')
                    ->where('id', $lockedPayment->id)
                    ->update([
                        'status' => $newStatus,
                        'midtrans_transaction_id' => $data['transaction_id'] ?? null,
                        'metode_pembayaran' => $data['payment_type'] ?? null,
                        'payment_type' => $data['payment_type'] ?? null,
                        'fraud_status' => $fraudStatus ?: null,
                        'updated_at' => now(),
                    ]);
            });

            return response()->json([
                'message' => 'Status pembayaran berhasil diperbarui.',
            ]);

        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'message' => 'Pembayaran belum berhasil diproses di server.',
            ], 500);
        }
    }

    /**
     * Mencatat transaksi sukses, komisi, saldo Outlet, dan voucher
     * dalam satu database transaction agar tidak terjadi pembayaran ganda.
     */
    private function processSuccessfulPayment(int $paymentId, array $data): void
    {
        DB::transaction(function () use ($paymentId, $data) {
            $payment = DB::table('pembayaran')
                ->where('id', $paymentId)
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                throw new \RuntimeException(
                    'Data pembayaran tidak ditemukan.'
                );
            }

            // Idempotensi: notifikasi sukses berulang tidak menambah saldo
            // maupun membuat voucher baru.
            if ($payment->status === 'paid') {
                return;
            }

            $transaksi = DB::table('transaksi')
                ->where('id', $payment->transaksi_id)
                ->lockForUpdate()
                ->first();

            if (!$transaksi) {
                throw new \RuntimeException(
                    'Data transaksi tidak ditemukan.'
                );
            }

            $total = (int) round((float) $transaksi->total_harga);

            $grossAmount = (int) round((float) $data['gross_amount']);

            if ($total < 1 || $grossAmount !== $total) {
                throw new \RuntimeException(
                    'Nominal pembayaran tidak sesuai.'
                );
            }

            $toko = DB::table('toko')
                ->where('id', $transaksi->toko_id)
                ->first();

            if (!$toko || !$toko->bakery_id) {
                throw new \RuntimeException(
                    'Toko belum terhubung dengan data Bakery Outlet.'
                );
            }

            $bakery = DB::table('bakeries')
                ->where('id', $toko->bakery_id)
                ->lockForUpdate()
                ->first();

            if (!$bakery) {
                throw new \RuntimeException(
                    'Data Bakery Outlet tidak ditemukan.'
                );
            }

            $details = DB::table('detail_transaksi as d')
                ->join('menu as m', 'm.id', '=', 'd.menu_id')
                ->leftJoin('products as p', 'p.menu_id', '=', 'm.id')
                ->where('d.transaksi_id', $transaksi->id)
                ->select(
                    'd.menu_id',
                    'd.jumlah',
                    'd.harga',
                    'd.subtotal',
                    'p.id as product_id',
                    'p.bakery_id as product_bakery_id'
                )
                ->get();

            if ($details->isEmpty()) {
                throw new \RuntimeException(
                    'Detail transaksi tidak ditemukan.'
                );
            }

            $detailTotal = 0;

            foreach ($details as $detail) {
                if (
                    !$detail->product_id ||
                    (int) $detail->product_bakery_id !== (int) $bakery->id
                ) {
                    throw new \RuntimeException(
                        'Produk Outlet belum terhubung dengan menu transaksi.'
                    );
                }

                $jumlah = (int) $detail->jumlah;
                $harga = (int) round((float) $detail->harga);
                $subtotal = (int) round((float) $detail->subtotal);

                if (
                    $jumlah < 1 ||
                    $harga < 1 ||
                    $subtotal !== ($jumlah * $harga)
                ) {
                    throw new \RuntimeException(
                        'Rincian nominal transaksi tidak valid.'
                    );
                }

                $detailTotal += $subtotal;
            }

            if ($detailTotal !== $total) {
                throw new \RuntimeException(
                    'Jumlah detail transaksi tidak sama dengan total transaksi.'
                );
            }

            // Komisi Admin 10%; nilai Outlet 90%.
            $komisiAdmin = (int) round(
                $total * 0.10,
                0,
                PHP_ROUND_HALF_UP
            );

            $saldoOutlet = $total - $komisiAdmin;

            // Kode transaksi digunakan sebagai kode order agar mudah
            // dilacak dan mencegah order ganda.
            $existingOrder = DB::table('orders')
                ->where('code', $transaksi->kode_transaksi)
                ->exists();

            if ($existingOrder) {
                throw new \RuntimeException(
                    'Kode order sudah digunakan. Perlu pemeriksaan admin.'
                );
            }

            $orderId = DB::table('orders')->insertGetId([
                'bakery_id' => $bakery->id,
                'user_id' => $transaksi->user_id,
                'code' => $transaksi->kode_transaksi,
                'total_amount' => $total,
                'status' => 'paid',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Alokasikan nilai voucher secara proporsional.
            // Jumlah seluruh voucher harus tepat sama dengan saldo Outlet.
            $allocated = 0;
            $lastIndex = $details->count() - 1;

            foreach ($details as $index => $detail) {
                $subtotal = (int) round((float) $detail->subtotal);

                if ($index === $lastIndex) {
                    $voucherAmount = $saldoOutlet - $allocated;
                } else {
                    $voucherAmount = intdiv(
                        $subtotal * $saldoOutlet,
                        $total
                    );
                    $allocated += $voucherAmount;
                }

                if ($voucherAmount < 1) {
                    throw new \RuntimeException(
                        'Nilai voucher tidak valid.'
                    );
                }

                do {
                    $token = Str::upper(Str::random(40));
                } while (
                    DB::table('vouchers')
                        ->where('token', $token)
                        ->exists()
                );

                DB::table('vouchers')->insert([
                    'bakery_id' => $bakery->id,
                    'order_id' => $orderId,
                    'product_id' => $detail->product_id,
                    'token' => $token,
                    'quantity' => (int) $detail->jumlah,
                    'amount' => $voucherAmount,
                    'status' => 'ACTIVE',
                    'expires_at' => null,
                    'redeemed_at' => null,
                    'redeemed_by' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Tambahkan saldo tertahan hanya setelah order dan voucher dibuat.
            DB::table('bakeries')
                ->where('id', $bakery->id)
                ->increment('hold_balance', $saldoOutlet, [
                    'updated_at' => now(),
                ]);

            DB::table('transaksi')
                ->where('id', $transaksi->id)
                ->update([
                    'komisi' => $komisiAdmin,
                    'status' => 'Diterima',
                    'updated_at' => now(),
                ]);

            DB::table('pembayaran')
                ->where('id', $payment->id)
                ->update([
                    'status' => 'paid',
                    'midtrans_transaction_id' => $data['transaction_id'] ?? null,
                    'metode_pembayaran' => $data['payment_type'] ?? null,
                    'payment_type' => $data['payment_type'] ?? null,
                    'fraud_status' => $data['fraud_status'] ?? null,
                    'paid_at' => now(),
                    'updated_at' => now(),
                ]);
        });
    }
}