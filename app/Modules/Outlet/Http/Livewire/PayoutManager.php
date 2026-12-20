<?php

namespace App\Modules\Outlet\Http\Livewire;

use App\Modules\Outlet\Models\Bakery;
use App\Modules\Outlet\Models\Payout;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('outlet::layouts.app')]
#[Title('Keuangan & Payout')]
class PayoutManager extends Component
{
    use WithPagination;

    public const MIN_AMOUNT = 10000;

    public string $amount = '';

    public string $notice = '';

    public string $noticeType = 'success';

    public function requestPayout(): void
    {
        $this->validate(
            ['amount' => ['required', 'integer', 'min:'.self::MIN_AMOUNT]],
            [
                'amount.required' => 'Jumlah penarikan wajib diisi.',
                'amount.integer' => 'Jumlah harus berupa angka bulat.',
                'amount.min' => 'Penarikan minimal Rp '.number_format(self::MIN_AMOUNT, 0, ',', '.').'.',
            ]
        );

        $amount = (int) $this->amount;
        $bakeryId = (int) auth()->user()->bakery_id;

        [$ok, $message] = DB::transaction(function () use ($amount, $bakeryId) {
            // Kunci baris toko agar dua pengajuan bersamaan tidak melewati saldo.
            $bakery = Bakery::query()->lockForUpdate()->findOrFail($bakeryId);

            if (! $bakery->bank_name || ! $bakery->bank_account_number || ! $bakery->bank_account_name) {
                return [false, 'Lengkapi data rekening bank di menu Profil Toko terlebih dahulu.'];
            }

            if ($amount > $bakery->available_balance) {
                return [false, 'Saldo tersedia tidak mencukupi.'];
            }

            $bakery->available_balance -= $amount;
            $bakery->save();

            Payout::create([
                'bakery_id' => $bakeryId,
                'amount' => $amount,
                'status' => 'pending',
                'bank_name' => $bakery->bank_name,
                'account_number' => $bakery->bank_account_number,
                'account_name' => $bakery->bank_account_name,
                'requested_at' => now(),
            ]);

            return [true, 'Pengajuan payout berhasil dikirim dan menunggu persetujuan admin.'];
        });

        $this->notice = $message;
        $this->noticeType = $ok ? 'success' : 'error';

        if ($ok) {
            $this->reset('amount');
            $this->resetPage();
        }
    }

    public function render()
    {
        $bakery = Bakery::query()->find((int) auth()->user()->bakery_id);

        $payouts = Payout::query()
            ->where('bakery_id', (int) auth()->user()->bakery_id)
            ->latest('requested_at')
            ->latest('id')
            ->paginate(10);

        return view('outlet::livewire.payout-manager', [
            'bakery' => $bakery,
            'payouts' => $payouts,
        ]);
    }
}