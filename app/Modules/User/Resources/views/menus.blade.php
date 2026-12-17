
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pilihan Menu - Bakery Marketplace</title>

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

    @include('user::components.searchbar', ['actionRoute' => route('menus.index')])

    <section class="section">
      
      <div class="section-head">
          <h1 class="section-title">Pilihan Menu</h1>

          <form action="{{ route('menus.index') }}" method="GET" class="sort-form">

              @if(request('search'))
                  <input type="hidden" name="search" value="{{ request('search') }}">
              @endif

              <select name="sort" onchange="this.form.submit()" class="sort-select">
                  <option value="terbaru" {{ $sort == 'terbaru' ? 'selected' : '' }}>
                      Terbaru
                  </option>

                  <option value="terlama" {{ $sort == 'terlama' ? 'selected' : '' }}>
                      Terlama
                  </option>

                  <option value="terlaris" {{ $sort == 'terlaris' ? 'selected' : '' }}>
                      Terlaris
                  </option>

                  <option value="termahal" {{ $sort == 'termahal' ? 'selected' : '' }}>
                      Harga Tertinggi
                  </option>

                  <option value="termurah" {{ $sort == 'termurah' ? 'selected' : '' }}>
                      Harga Terendah
                  </option>
              </select>

          </form>
      </div>

      <div class="list">

        @forelse($menus as $menu)

          <a href="{{ route('menus.show', $menu->id) }}" class="item">

            <img
              src="{{ asset('images/menus/menu-' . (($menus->currentPage() - 1) * $menus->perPage() + $loop->iteration) . '.jpg') }}"
              alt="{{ $menu->nama_produk }}"
              class="item-img"
            >

            <div class="item-info">

              <h2 class="item-name">
                {{ $menu->nama_produk }} - {{ $menu->toko->nama_toko ?? 'Toko' }}
              </h2>

              <p class="item-price">
                Rp. {{ number_format($menu->harga, 0, ',', '.') }}
              </p>

              <p class="item-address">
                {{ $menu->toko->alamat ?? 'Alamat toko' }}
              </p>

            </div>
          </a>

        @empty

          <p style="padding: 20px; text-align: center;">
            Belum ada menu yang tersedia.
          </p>

        @endforelse

      </div>
    </section>

    <!-- Paginasi -->
    <nav class="pagination" aria-label="Halaman">

      <a
        href="{{ $menus->previousPageUrl() ?? '#' }}"
        class="page-btn"
        aria-label="Sebelumnya"
      >
        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="15 5 8 12 15 19"></polyline>
        </svg>
      </a>

      <ul class="page-numbers">

        @foreach($menus->getUrlRange(1, $menus->lastPage()) as $page => $url)

          <li>
            <a
              href="{{ $url }}"
              class="{{ $menus->currentPage() == $page ? 'active' : '' }}"
              @if($menus->currentPage() == $page) aria-current="page" @endif
            >
              {{ $page }}
            </a>
          </li>

        @endforeach

      </ul>

      <a
        href="{{ $menus->nextPageUrl() ?? '#' }}"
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
