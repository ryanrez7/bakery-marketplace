<?php

namespace App\Modules\Outlet\Http\Livewire;

use App\Modules\Outlet\Services\VoucherRedemptionService;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('outlet::layouts.app')]
#[Title('Pemindai Voucher')]
class QrRedemptionScanner extends Component
{
    public string $manualToken = '';

    /** @var array{ok: bool, code: string, message: string, detail: array<string, mixed>|null}|null */
    public ?array $result = null;

    public function submitManual(): void
    {
        $this->redeem($this->manualToken);
    }

    public function redeem(string $token): void
    {
        $user = auth()->user();
        $key = 'outlet-redeem:'.$user->id;

        // Cegah tebak-tebakan token (brute force).
        if (RateLimiter::tooManyAttempts($key, 40)) {
            $this->setResult(false, 'THROTTLED', 'Terlalu banyak percobaan. Tunggu sebentar lalu coba lagi.');

            return;
        }

        RateLimiter::hit($key, 60);

        $token = trim($token);

        if ($token === '' || strlen($token) > 64 || ! preg_match('/^[A-Za-z0-9\-]+$/', $token)) {
            $this->setResult(false, 'INVALID_FORMAT', 'Format kode tidak valid.');

            return;
        }

        $this->result = app(VoucherRedemptionService::class)->redeem($token, $user);
        $this->manualToken = '';
        $this->dispatch('scan-result', ok: $this->result['ok']);
    }

    public function resetResult(): void
    {
        $this->result = null;
        $this->manualToken = '';
        $this->dispatch('scanner-ready');
    }

    private function setResult(bool $ok, string $code, string $message): void
    {
        $this->result = ['ok' => $ok, 'code' => $code, 'message' => $message, 'detail' => null];
        $this->dispatch('scan-result', ok: $ok);
    }

    public function render()
    {
        return view('outlet::livewire.qr-redemption-scanner');
    }
}