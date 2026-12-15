<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Portal Mitra' }} | Bakery Marketplace</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-amber-50 text-gray-900">
    <header class="bg-white shadow-sm">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3">
            <span class="font-bold text-amber-700">Portal Mitra Bakery</span>
            <span class="text-sm text-gray-500">{{ auth()->user()->name }}</span>
        </div>
        <nav class="mx-auto flex max-w-5xl gap-4 overflow-x-auto px-4 pb-3 text-sm font-medium">
            <a href="{{ route('outlet.dashboard') }}" class="whitespace-nowrap text-gray-600 hover:text-amber-700">Dashboard</a>
            @if (Route::has('outlet.scan'))
                <a href="{{ route('outlet.scan') }}" class="whitespace-nowrap text-gray-600 hover:text-amber-700">Pemindai</a>
            @endif
            @if (Route::has('outlet.products'))
                <a href="{{ route('outlet.products') }}" class="whitespace-nowrap text-gray-600 hover:text-amber-700">Katalog</a>
            @endif
            @if (Route::has('outlet.payouts'))
                <a href="{{ route('outlet.payouts') }}" class="whitespace-nowrap text-gray-600 hover:text-amber-700">Keuangan</a>
            @endif
            @if (Route::has('outlet.profile'))
                <a href="{{ route('outlet.profile') }}" class="whitespace-nowrap text-gray-600 hover:text-amber-700">Profil Toko</a>
            @endif
        </nav>
    </header>

    <main class="px-4 py-6">
        @isset($slot)
            {{ $slot }}
        @else
            @yield('content')
        @endisset
    </main>
</body>
</html>