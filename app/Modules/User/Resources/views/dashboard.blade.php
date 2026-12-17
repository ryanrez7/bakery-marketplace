<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beranda - Bakery Marketplace</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap" rel="stylesheet">
  
  <!-- css -->
  <link rel="stylesheet" href="{{ asset('css/sidebar-user.css') }}">
  <link rel="stylesheet" href="{{ asset('css/searchbar.css') }}">
  <link rel="stylesheet" href="{{ asset('css/dashboard-user.css') }}">
</head>
<body>

@include('user::components.sidebar')
  <main class="main">

  @include('user::components.searchbar', ['actionRoute' => route('dashboard')])

    <section class="section">
      <div class="section-head">
        <h2 class="section-title">Pilihan Menu</h2>
        <a href="{{ route('menus.index') }}" class="see-all">
          Lihat Semua
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10"></circle>
            <polyline points="10 8 14 12 10 16"></polyline>
          </svg>
        </a>
      </div>

      <div class="grid">
        @forelse($menus as $index => $menu)
    <a href="{{ route('menus.show', $menu->id) }}" class="card">

        <img
            src="{{ asset('images/menus/' . $menu->image) }}"
            alt="{{ $menu->name }}"
            class="card-img"
        >

        <h3 class="card-name">{{ $menu->name }}</h3>
        <p class="card-price">Rp. {{ number_format($menu->price, 0, ',', '.') }}</p>
        <p class="card-shop">{{ $menu->store_name ?? 'Toko' }}</p>

    </a>
        @empty
          <div style="grid-column: 1 / -1; text-align: center; padding: 20px; color: #777; font-style: italic;">
            Belum ada menu atau produk dari outlet saat ini.
          </div>
        @endforelse
      </div>
    </section>

    <!-- Toko -->
    <section class="section">
      <div class="section-head">
        <h2 class="section-title">Toko</h2>
        <a href="{{ route('stores.index') }}" class="see-all">
          Lihat Semua
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10"></circle>
            <polyline points="10 8 14 12 10 16"></polyline>
          </svg>
        </a>
      </div>

      <div class="grid">
        @forelse($stores as $index => $store)
          <a href="{{ route('stores.show', $store->id) }}" class="card">
            <img
              src="{{ asset('images/stores/store-' . $store->id . '.jpg') }}"
              alt="{{ $store->name }}"
              class="card-img"
            >
            <h3 class="card-name">{{ $store->name }}</h3>
          </a>
        @empty
          <div style="grid-column: 1 / -1; text-align: center; padding: 20px; color: #777; font-style: italic;">
            Belum ada mitra toko yang terdaftar.
          </div>
        @endforelse
      </div>
    </section>

  </main>

</body>
</html>