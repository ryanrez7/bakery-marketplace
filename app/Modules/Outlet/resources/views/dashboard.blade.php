@extends('outlet::layouts.app')

@section('content')
    @php
        $bakery = \App\Modules\Outlet\Models\Bakery::find(auth()->user()->bakery_id);
    @endphp

    <div class="mx-auto max-w-3xl space-y-4">
        <h1 class="text-xl font-bold">{{ $bakery?->name ?? 'Dashboard Outlet' }}</h1>

        <div class="grid grid-cols-2 gap-4">
            <div class="rounded-2xl bg-white p-4 shadow">
                <p class="text-sm text-gray-500">Saldo Tertahan</p>
                <p class="text-lg font-bold">Rp {{ number_format($bakery?->hold_balance ?? 0, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-2xl bg-white p-4 shadow">
                <p class="text-sm text-gray-500">Saldo Tersedia</p>
                <p class="text-lg font-bold">Rp {{ number_format($bakery?->available_balance ?? 0, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
@endsection