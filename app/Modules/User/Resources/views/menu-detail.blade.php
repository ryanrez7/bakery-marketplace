<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $menu->nama_produk }} - Bakery Marketplace</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/sidebar-user.css') }}">
  <link rel="stylesheet" href="{{ asset('css/dashboard-user.css') }}">
  <link rel="stylesheet" href="{{ asset('css/searchbar.css') }}">
  <link rel="stylesheet" href="{{ asset('css/menu-detail.css') }}">
</head>

<body>
  @include('user::components.sidebar')

  <main class="main">

    @include('user::components.searchbar', ['actionRoute' => route('menus.index')])

    <section class="detail-card">
      <div class="detail-top">

        <!-- Kiri: Foto & Tombol Jumlah -->
        <div class="detail-media">
          <img
            src="{{ $menu->image ? asset('storage/' . $menu->image) : asset('images/soft-cookies.jpg') }}"
            alt="{{ $menu->nama_produk }}"
            class="detail-img"
          >

          <div class="detail-controls">
            <form action="{{ route('cart.store') }}" method="POST" id="add-to-cart-form">
              @csrf
              <input type="hidden" name="produk_id" value="{{ $menu->id }}">
              <input type="hidden" name="jumlah" id="qty-input" value="{{ $menu->stok > 0 ? 1 : 0 }}">
              <button
                type="submit"
                class="btn-cart"
                {{ $menu->stok <= 0 ? 'disabled' : '' }}
              >
                Tambahkan ke keranjang
              </button>
            </form>

            <button type="button" class="ctrl-btn" id="btn-minus" aria-label="Kurangi jumlah">&lsaquo;</button>
            <span class="ctrl-count" id="qty-display">1</span>
            <button type="button" class="ctrl-btn" id="btn-plus" aria-label="Tambah jumlah">&rsaquo;</button>
          </div>
        </div>

        <!-- Kanan: Nama, Harga, Sisa Stok -->
        <div class="detail-info">
          <h1 class="detail-title">{{ $menu->nama_produk }}</h1>

          <p class="detail-price">
            Rp. {{ number_format($menu->harga, 0, ',', '.') }}
          </p>

          <p class="detail-stock">
            Sisa stok : {{ $menu->stok }}
          </p>

          @if($menu->toko)
            <p class="detail-shop">
              {{ $menu->toko->nama_toko }}
            </p>
          @endif
        </div>

      </div>

      <hr class="detail-divider">

      <div class="detail-desc">
        {{ $menu->deskripsi ?? 'Deskripsi produk belum tersedia.' }}
      </div>
    </section>

  </main>

  <script>
    const maxStok = {{ (int) $menu->stok }};
    let qty = maxStok > 0 ? 1 : 0;

    const qtyDisplay = document.getElementById('qty-display');
    const qtyInput = document.getElementById('qty-input');
    const btnMinus = document.getElementById('btn-minus');
    const btnPlus = document.getElementById('btn-plus');

    function syncQty() {
      qtyDisplay.textContent = qty;
      if (qtyInput) qtyInput.value = qty;
    }

    syncQty();

    btnMinus.addEventListener('click', () => {
      if (qty > 1) {
        qty--;
        syncQty();
      }
    });

    btnPlus.addEventListener('click', () => {
      if (qty < maxStok) {
        qty++;
        syncQty();
      }
    });
  </script>

</body>
</html>