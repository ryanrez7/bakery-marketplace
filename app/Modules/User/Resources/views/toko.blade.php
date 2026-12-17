<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Toko - Bakery Marketplace</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/sidebar-user.css') }}">
  <link rel="stylesheet" href="{{ asset('css/dashboard-user.css') }}">
  <link rel="stylesheet" href="{{ asset('css/searchbar.css') }}">
  <link rel="stylesheet" href="{{ asset('css/menus.css') }}">
</head>

<body>
  @include('user::components.sidebar')

  <main class="main">

    @include('user::components.searchbar', ['actionRoute' => route('stores.index')])

    <section class="section">
      <div class="section-head">
        <h1 class="section-title">Daftar Toko</h1>
      </div>

      <div class="list">

        @forelse($tokos as $index => $toko)

          <a href="{{ route('stores.show', $toko->id) }}" class="item">

            <img
              src="{{ asset('images/stores/store-' . (($tokos->currentPage() - 1) * $tokos->perPage() + $loop->iteration) . '.jpg') }}"
              alt="{{ $toko->nama_toko }}"
              class="item-img"
            >

            <div class="item-info">
                <h2 class="item-name">
                {{ $toko->nama_toko }}
              </h2>

              <p class="item-stock">
                Tersedia {{ $toko->menus_count }} menu
              </p>

              <p class="item-address">
                {{ $toko->alamat }}{{ $toko->kecamatan ? ', ' . $toko->kecamatan : '' }}
              </p>

            </div>
          </a>

        @empty

          <p style="padding: 20px; text-align: center;">
            Belum ada toko yang tersedia.
          </p>

        @endforelse

      </div>
    </section>

    <!-- Paginasi -->
    <nav class="pagination" aria-label="Halaman">

      <a
        href="{{ $tokos->previousPageUrl() ?? '#' }}"
        class="page-btn"
        aria-label="Sebelumnya"
      >
        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="15 5 8 12 15 19"></polyline>
        </svg>
      </a>

      <ul class="page-numbers">

        @foreach($tokos->getUrlRange(1, $tokos->lastPage()) as $page => $url)

          <li>
            <a
              href="{{ $url }}"
              class="{{ $tokos->currentPage() == $page ? 'active' : '' }}"
              @if($tokos->currentPage() == $page) aria-current="page" @endif
            >
              {{ $page }}
            </a>
          </li>

        @endforeach

      </ul>

      <a
        href="{{ $tokos->nextPageUrl() ?? '#' }}"
        class="page-btn"
        aria-label="Berikutnya"
      >
        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="9 5 16 12 9 19"></polyline>
        </svg>
      </a>

    </nav>

  </main>

</body>
</html>