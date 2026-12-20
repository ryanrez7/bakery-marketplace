@php
    $rp = fn ($n) => 'Rp '.number_format((int) $n, 0, ',', '.');
    $badge = [
        'pending' => ['Menunggu', 'bg-yellow-100 text-yellow-800'],
        'paid' => ['Dibayar', 'bg-green-100 text-green-800'],
        'rejected' => ['Ditolak', 'bg-red-100 text-red-800'],
    ];
@endphp

<div class="mx-auto max-w-3xl space-y-4">
    <h1 class="text-xl font-bold text-gray-900">Keuangan & Payout</h1>

    <div class="grid grid-cols-2 gap-4">
        <div class="rounded-2xl bg-white p-4 shadow">
            <p class="text-sm text-gray-500">Saldo Tertahan (Hold)</p>
            <p class="text-xl font-bold text-gray-900">{{ $rp($bakery?->hold_balance) }}</p>
            <p class="mt-1 text-xs text-gray-400">Cair setelah voucher ditukar di kasir.</p>
        </div>
        <div class="rounded-2xl bg-white p-4 shadow">
            <p class="text-sm text-gray-500">Saldo Tersedia</p>
            <p class="text-xl font-bold text-green-600">{{ $rp($bakery?->available_balance) }}</p>
            <p class="mt-1 text-xs text-gray-400">Bisa ditarik ke rekening.</p>
        </div>
    </div>

    @if ($notice)
        <div class="rounded-xl p-3 text-sm {{ $noticeType === 'error' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
            {{ $notice }}
        </div>
    @endif

    <form wire:submit="requestPayout" class="space-y-3 rounded-2xl bg-white p-4 shadow">
        <h2 class="font-semibold">Ajukan Penarikan</h2>

        @if ($bakery?->bank_account_number)
            <div class="rounded-xl bg-gray-50 p-3 text-sm">
                <p class="text-gray-500">Rekening tujuan</p>
                <p class="font-semibold">{{ $bakery->bank_name }} · {{ $bakery->bank_account_number }}</p>
                <p class="text-gray-600">a.n. {{ $bakery->bank_account_name }}</p>
            </div>
        @else
            <div class="rounded-xl bg-yellow-50 p-3 text-sm text-yellow-800">
                Rekening bank belum diisi.
                @if (Route::has('outlet.profile'))
                    <a href="{{ route('outlet.profile') }}" class="font-semibold underline">Lengkapi di Profil Toko</a>.
                @endif
            </div>
        @endif

        <div>
            <label for="amount" class="mb-1 block text-sm font-medium">Jumlah (Rp)</label>
            <input id="amount" type="number" wire:model="amount" min="{{ \App\Modules\Outlet\Http\Livewire\PayoutManager::MIN_AMOUNT }}" step="1000"
                   class="w-full rounded-xl border border-gray-300 px-3 py-2 focus:border-amber-500 focus:ring-amber-500">
            @error('amount') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <button type="submit" wire:loading.attr="disabled" wire:target="requestPayout"
                class="w-full rounded-xl bg-amber-600 px-4 py-3 font-semibold text-white hover:bg-amber-700 disabled:opacity-50">
            <span wire:loading.remove wire:target="requestPayout">Ajukan Payout</span>
            <span wire:loading wire:target="requestPayout">Memproses...</span>
        </button>
    </form>

    <div class="overflow-hidden rounded-2xl bg-white shadow">
        <h2 class="border-b border-gray-100 p-4 font-semibold">Riwayat Payout</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-500">
                    <tr>
                        <th class="px-4 py-2">Tanggal</th>
                        <th class="px-4 py-2">Jumlah</th>
                        <th class="px-4 py-2">Rekening</th>
                        <th class="px-4 py-2">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payouts as $payout)
                        @php $b = $badge[$payout->status] ?? [ucfirst($payout->status), 'bg-gray-100 text-gray-700']; @endphp
                        <tr wire:key="payout-{{ $payout->id }}" class="border-t border-gray-100">
                            <td class="whitespace-nowrap px-4 py-2">{{ $payout->requested_at?->timezone(config('app.timezone'))->format('d M Y H:i') }}</td>
                            <td class="whitespace-nowrap px-4 py-2 font-semibold">{{ $rp($payout->amount) }}</td>
                            <td class="px-4 py-2">{{ $payout->bank_name }} {{ $payout->account_number }}</td>
                            <td class="px-4 py-2">
                                <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $b[1] }}">{{ $b[0] }}</span>
                                @if ($payout->notes)
                                    <p class="mt-1 text-xs text-gray-500">{{ $payout->notes }}</p>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">Belum ada pengajuan payout.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $payouts->links() }}
</div>