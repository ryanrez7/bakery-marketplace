<?php

namespace App\Modules\Outlet\Services;

use App\Models\User;
use App\Modules\Outlet\Enums\VoucherStatus;
use App\Modules\Outlet\Models\Bakery;
use App\Modules\Outlet\Models\RedemptionLog;
use App\Modules\Outlet\Models\Voucher;
use Illuminate\Support\Facades\DB;

final class VoucherRedemptionService
{
    /**
     * @return array{ok: bool, code: string, message: string, detail: array<string, mixed>|null}
     */
    public function redeem(string $rawToken, User $staff): array
    {
        $token = strtoupper(trim($rawToken));
        $bakeryId = (int) $staff->bakery_id;

        return DB::transaction(function () use ($token, $staff, $bakeryId) {
            // Global scope dimatikan agar voucher toko lain dikenali sebagai "Beda Toko",
            // bukan sekadar "tidak ditemukan". Isolasi tetap dijaga oleh cek bakery_id di bawah.
            $voucher = Voucher::withoutGlobalScopes()
                ->where('token', $token)
                ->lockForUpdate()
                ->first();

            if (! $voucher) {
                return $this->reject($bakeryId, $staff, null, $token, 'NOT_FOUND',
                    'Voucher tidak ditemukan. Periksa kembali kode QR.');
            }

            if ((int) $voucher->bakery_id !== $bakeryId) {
                // Sengaja tidak menyimpan voucher_id dan tidak membocorkan detail milik toko lain.
                return $this->reject($bakeryId, $staff, null, $token, 'WRONG_BAKERY',
                    'Voucher ini bukan untuk toko Anda. Tolak transaksi.');
            }

            if ($voucher->status === VoucherStatus::Redeemed) {
                $when = $voucher->redeemed_at?->timezone(config('app.timezone'))->format('d M Y H:i');

                return $this->reject($bakeryId, $staff, $voucher, $token, 'ALREADY_REDEEMED',
                    "Voucher sudah digunakan pada {$when}.");
            }

            if ($voucher->status === VoucherStatus::Expired || $voucher->expires_at?->isPast()) {
                if ($voucher->status === VoucherStatus::Active) {
                    $voucher->update(['status' => VoucherStatus::Expired]);
                }

                return $this->reject($bakeryId, $staff, $voucher, $token, 'EXPIRED',
                    'Voucher sudah kedaluwarsa.');
            }

            // Urutan lock konsisten: voucher dulu, lalu bakery.
            $bakery = Bakery::query()->lockForUpdate()->find($bakeryId);

            if (! $bakery || ! $bakery->is_active) {
                return $this->reject($bakeryId, $staff, $voucher, $token, 'BAKERY_INACTIVE',
                    'Toko tidak aktif. Hubungi admin.');
            }

            if ($bakery->hold_balance < $voucher->amount) {
                return $this->reject($bakeryId, $staff, $voucher, $token, 'BALANCE_MISMATCH',
                    'Saldo tertahan tidak sinkron. Hubungi admin sebelum melayani pelanggan.');
            }

            // Pindahkan Hold Balance -> Available Balance.
            $bakery->hold_balance -= $voucher->amount;
            $bakery->available_balance += $voucher->amount;
            $bakery->save();

            $voucher->update([
                'status' => VoucherStatus::Redeemed,
                'redeemed_at' => now(),
                'redeemed_by' => $staff->id,
            ]);

            $voucher->load(['product', 'order.user']);

            RedemptionLog::create([
                'bakery_id' => $bakeryId,
                'voucher_id' => $voucher->id,
                'scanned_by' => $staff->id,
                'token_input' => $token,
                'result' => 'SUCCESS',
                'reason_code' => null,
                'message' => 'Voucher berhasil ditukar.',
                'ip_address' => request()->ip(),
            ]);

            return [
                'ok' => true,
                'code' => 'SUCCESS',
                'message' => 'Voucher valid. Serahkan pesanan kepada pelanggan.',
                'detail' => [
                    'product_name' => $voucher->product?->name ?? '-',
                    'quantity' => $voucher->quantity,
                    'amount' => $voucher->amount,
                    'order_code' => $voucher->order?->code ?? '-',
                    'customer_name' => $voucher->order?->user?->name ?? '-',
                    'redeemed_at' => $voucher->redeemed_at
                        ->timezone(config('app.timezone'))
                        ->format('d M Y H:i:s'),
                ],
            ];
        });
    }

    /**
     * @return array{ok: bool, code: string, message: string, detail: null}
     */
    private function reject(
        int $bakeryId,
        User $staff,
        ?Voucher $voucher,
        string $token,
        string $code,
        string $message
    ): array {
        RedemptionLog::create([
            'bakery_id' => $bakeryId,
            'voucher_id' => $voucher?->id,
            'scanned_by' => $staff->id,
            'token_input' => substr($token, 0, 64),
            'result' => 'REJECTED',
            'reason_code' => $code,
            'message' => $message,
            'ip_address' => request()->ip(),
        ]);

        return ['ok' => false, 'code' => $code, 'message' => $message, 'detail' => null];
    }
}