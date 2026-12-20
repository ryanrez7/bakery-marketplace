@extends('admin::layouts.admin')

@section('content')
@php
    $rp = fn ($angka) => 'Rp ' . number_format((int) $angka, 0, ',', '.');

    $statusLabel = [
        'pending' => ['Menunggu', 'bg-amber-50 text-amber-700 ring-amber-200'],
        'paid' => ['Sudah Dibayar', 'bg-green-50 text-green-700 ring-green-200'],
        'rejected' => ['Ditolak', 'bg-red-50 text-red-700 ring-red-200'],
    ];
@endphp

<div class="space-y-7">

    {{-- HEADER --}}
    <div class="relative overflow-hidden rounded-3xl bg-[#473522] px-6 py-8 text-white shadow-sm md:px-8">
        <div class="absolute -right-12 -top-20 h-64 w-64 rounded-full bg-white/5"></div>
        <div class="absolute -bottom-28 right-36 h-64 w-64 rounded-full bg-[#c69b70]/10"></div>

        <div class="relative z-10 flex flex-col justify-between gap-5 md:flex-row md:items-center">
            <div>
                <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-medium text-[#ead9c2]">
                    <span class="h-2 w-2 rounded-full bg-[#d6ad7c]"></span>
                    ADMINISTRASI MITRA
                </div>

                <h1 class="text-2xl font-bold tracking-tight md:text-3xl">
                    Payout Mitra
                </h1>

                <p class="mt-2 max-w-xl text-sm leading-relaxed text-[#e5d8c8]">
                    Kelola dan pantau seluruh pengajuan penarikan saldo dari mitra bakery.
                </p>
            </div>

            <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-white/10 px-4 py-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#d6ad7c]/20 text-[#f1d5ae]">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M12 6v12m-4-4 4 4 4-4M5 4h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-[#e5d8c8]">Total pengajuan</p>
                    <p class="text-xl font-bold">{{ number_format($ringkasan['jumlah']) }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="flex items-start gap-3 rounded-2xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 13 4 4L19 7"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->has('payout'))
        <div class="flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 3.9 1.8 18.5A2 2 0 0 0 3.5 21h17a2 2 0 0 0 1.7-2.5L13.7 3.9a2 2 0 0 0-3.4 0Z"/>
            </svg>
            <span>{{ $errors->first('payout') }}</span>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="group rounded-2xl border border-[#eee5d8] bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-md">
            <div class="flex items-center justify-between">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#f5f0e7] text-[#8b5e3c]">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7h12M8 12h12M8 17h12M4 7h.01M4 12h.01M4 17h.01"/>
                    </svg>
                </div>
                <span class="rounded-full bg-[#f5f0e7] px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-[#8b5e3c]">Semua</span>
            </div>
            <p class="mt-5 text-sm font-medium text-gray-500">Total Pengajuan</p>
            <p class="mt-1 text-2xl font-bold tracking-tight text-[#473522]">
                {{ number_format($ringkasan['jumlah']) }}
            </p>
            <p class="mt-1 text-xs text-gray-400">Seluruh pengajuan payout</p>
        </div>

        <div class="group rounded-2xl border border-[#eee5d8] bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-md">
            <div class="flex items-center justify-between">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#f5f0e7] text-[#8b5e3c]">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-2.2 0-4 1.1-4 2.5S9.8 13 12 13s4 1.1 4 2.5S14.2 18 12 18m0-10V6m0 2v10m0 0v2m9-8a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                </div>
                <span class="rounded-full bg-[#f5f0e7] px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-[#8b5e3c]">Nominal</span>
            </div>
            <p class="mt-5 text-sm font-medium text-gray-500">Total Nominal Pengajuan</p>
            <p class="mt-1 text-xl font-bold tracking-tight text-[#8b5e3c]">
                {{ $rp($ringkasan['total']) }}
            </p>
            <p class="mt-1 text-xs text-gray-400">Akumulasi seluruh pengajuan</p>
        </div>

        <div class="group rounded-2xl border border-[#eee5d8] bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-md">
            <div class="flex items-center justify-between">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                </div>
                <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-amber-700">Pending</span>
            </div>
            <p class="mt-5 text-sm font-medium text-gray-500">Menunggu Proses</p>
            <p class="mt-1 text-2xl font-bold tracking-tight text-amber-600">
                {{ number_format($ringkasan['pending']) }}
            </p>
            <p class="mt-1 text-xs text-gray-400">Perlu ditinjau oleh admin</p>
        </div>

        <div class="group rounded-2xl border border-[#eee5d8] bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-md">
            <div class="flex items-center justify-between">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-green-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m5 12 4 4L19 6"/>
                    </svg>
                </div>
                <span class="rounded-full bg-green-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-green-700">Selesai</span>
            </div>
            <p class="mt-5 text-sm font-medium text-gray-500">Sudah Dibayar</p>
            <p class="mt-1 text-2xl font-bold tracking-tight text-green-700">
                {{ number_format($ringkasan['paid']) }}
            </p>
            <p class="mt-1 text-xs text-gray-400">
                Ditolak: {{ number_format($ringkasan['rejected']) }} pengajuan
            </p>
        </div>

    </div>

    {{-- RIWAYAT PAYOUT --}}
    <div class="overflow-hidden rounded-2xl border border-[#eee5d8] bg-white shadow-sm">

        <div class="flex flex-col gap-3 border-b border-[#eee5d8] px-5 py-5 md:flex-row md:items-center md:justify-between md:px-6">
            <div>
                <div class="flex items-center gap-2">
                    <div class="h-6 w-1 rounded-full bg-[#8b5e3c]"></div>
                    <h2 class="text-lg font-bold text-[#473522]">Riwayat Pengajuan Payout</h2>
                </div>
                <p class="mt-1 pl-3 text-xs text-gray-500">
                    Periksa informasi mitra dan rekening sebelum memproses pengajuan.
                </p>
            </div>

            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-[#f5f0e7] px-3 py-2 text-xs font-semibold text-[#8b5e3c]">
                <span class="h-2 w-2 rounded-full bg-[#8b5e3c]"></span>
                Data pengajuan mitra
            </span>
        </div>

        {{-- PENCARIAN DAN FILTER --}}
        <form method="GET" action="{{ route('admin.payouts') }}"
              class="flex flex-col gap-3 border-b border-[#f0e8dd] bg-[#fdfbf8] p-5 md:flex-row md:items-center md:px-6">

            <div class="relative flex-1">
                <svg class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7" stroke-width="1.8"/>
                    <path stroke-linecap="round" stroke-width="1.8" d="m16 16 4 4"/>
                </svg>
                <input
                    type="text"
                    name="cari"
                    value="{{ request('cari') }}"
                    placeholder="Cari nama toko atau rekening..."
                    class="w-full rounded-xl border border-[#e8ddcf] bg-white py-3 pl-11 pr-4 text-sm text-[#473522] outline-none transition placeholder:text-gray-400 focus:border-[#8b5e3c] focus:ring-2 focus:ring-[#8b5e3c]/10"
                >
            </div>

            <select
                name="status"
                class="rounded-xl border border-[#e8ddcf] bg-white px-4 py-3 text-sm text-[#473522] outline-none transition focus:border-[#8b5e3c] focus:ring-2 focus:ring-[#8b5e3c]/10"
            >
                <option value="">Semua Status</option>
                <option value="pending" @selected(request('status') === 'pending')>Menunggu</option>
                <option value="paid" @selected(request('status') === 'paid')>Sudah Dibayar</option>
                <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
            </select>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#473522] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#60482f]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7" stroke-width="2"/>
                    <path stroke-linecap="round" stroke-width="2" d="m16 16 4 4"/>
                </svg>
                Cari Data
            </button>

            <a href="{{ route('admin.payouts') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#e8ddcf] bg-white px-5 py-3 text-sm font-semibold text-[#60482f] transition hover:bg-[#f5f0e7]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 4v6h6M20 20v-6h-6M5.6 15a7 7 0 0 0 11.9 2M18.4 9A7 7 0 0 0 6.5 7"/>
                </svg>
                Reset
            </a>
        </form>

        {{-- TABEL --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] text-left text-sm">

                <thead class="bg-[#f5f0e7] text-xs uppercase tracking-wider text-[#76583b]">
                    <tr>
                        <th class="px-6 py-4 font-bold">Tanggal</th>
                        <th class="px-6 py-4 font-bold">Mitra</th>
                        <th class="px-6 py-4 font-bold">Nominal</th>
                        <th class="px-6 py-4 font-bold">Rekening Tujuan</th>
                        <th class="px-6 py-4 font-bold">Status</th>
                        <th class="px-6 py-4 text-center font-bold">Tindakan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#f1eade]">

                    @forelse ($payouts as $payout)
                        @php
                            $badge = $statusLabel[$payout->status]
                                ?? [ucfirst($payout->status), 'bg-gray-100 text-gray-700 ring-gray-200'];
                        @endphp

                        <tr class="transition hover:bg-[#fdfbf8]">

                            <td class="whitespace-nowrap px-6 py-5">
                                <p class="font-semibold text-[#473522]">
                                    {{ $payout->requested_at
                                        ? \Carbon\Carbon::parse($payout->requested_at)->format('d M Y') : '-' }}
                                </p>
                                <p class="mt-1 text-xs text-gray-400">
                                    {{ $payout->requested_at
                                        ? \Carbon\Carbon::parse($payout->requested_at)->format('H:i') : '' }}
                                </p>
                            </td>

                            <td class="px-6 py-5">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#f5f0e7] font-bold text-[#8b5e3c]">
                                        {{ strtoupper(substr($payout->bakery_name ?? 'M', 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-[#473522]">
                                            {{ $payout->bakery_name ?? 'Mitra tidak ditemukan' }}
                                        </p>
                                        <p class="mt-1 text-xs text-gray-400">
                                            {{ $payout->bakery_phone ?? '-' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="whitespace-nowrap px-6 py-5">
                                <p class="font-bold text-[#8b5e3c]">
                                    {{ $rp($payout->amount) }}
                                </p>
                                <p class="mt-1 text-xs text-gray-400">Nominal pengajuan</p>
                            </td>

                            <td class="px-6 py-5">
                                <p class="font-semibold text-[#473522]">
                                    {{ $payout->bank_name }}
                                </p>
                                <p class="mt-1 text-xs text-gray-500">
                                    {{ $payout->account_number }}
                                </p>
                                <p class="mt-1 text-xs text-gray-400">
                                    a.n. {{ $payout->account_name }}
                                </p>
                            </td>

                            <td class="px-6 py-5">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold ring-1 ring-inset {{ $badge[1] }}">
                                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                    {{ $badge[0] }}
                                </span>

                                @if ($payout->processed_at)
                                    <p class="mt-2 text-xs text-gray-400">
                                        {{ \Carbon\Carbon::parse($payout->processed_at)->format('d M Y H:i') }}
                                    </p>
                                @endif

                                @if ($payout->notes)
                                    <p class="mt-2 max-w-[180px] text-xs leading-relaxed text-gray-500">
                                        {{ $payout->notes }}
                                    </p>
                                @endif
                            </td>

                            <td class="px-6 py-5">
                                @if ($payout->status === 'pending')
                                    <div class="flex justify-center gap-2">

                                        <form method="POST"
                                              action="{{ route('admin.payouts.paid', $payout->id) }}"
                                              onsubmit="return confirm('Tandai payout ini sebagai sudah dibayar?')">
                                            @csrf
                                            <button type="submit"
                                                    class="rounded-lg bg-green-700 px-3.5 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-green-800 hover:shadow">
                                                Bayar
                                            </button>
                                        </form>

                                        <form method="POST"
                                              action="{{ route('admin.payouts.reject', $payout->id) }}"
                                              onsubmit="return confirm('Tolak pengajuan ini dan kembalikan saldo ke mitra?')">
                                            @csrf
                                            <button type="submit"
                                                    class="rounded-lg border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs font-semibold text-red-700 transition hover:bg-red-100">
                                                Tolak
                                            </button>
                                        </form>

                                    </div>
                                @else
                                    <p class="text-center text-xs font-medium text-gray-400">
                                        Sudah diproses
                                    </p>
                                @endif
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#f5f0e7] text-[#8b5e3c]">
                                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 7h16M4 7l2 13h12l2-13M9 11v4m6-4v4M9 7V5a3 3 0 0 1 6 0v2"/>
                                    </svg>
                                </div>
                                <p class="mt-4 font-semibold text-[#473522]">
                                    Belum ada pengajuan payout
                                </p>
                                <p class="mt-1 text-sm text-gray-400">
                                    Pengajuan penarikan dari mitra akan muncul di halaman ini.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="border-t border-[#eee5d8] bg-[#fdfbf8] px-5 py-4 md:px-6">
            {{ $payouts->links() }}
        </div>

    </div>
</div>
@endsection
