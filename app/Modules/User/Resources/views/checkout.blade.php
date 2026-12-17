
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout - Bakery Marketplace</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/sidebar-user.css') }}">
  <link rel="stylesheet" href="{{ asset('css/dashboard-user.css') }}">
  <link rel="stylesheet" href="{{ asset('css/searchbar.css') }}">
  <link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
</head>

<body>

  @include('user::components.sidebar')

  <main class="main">

    <!-- @include('user::components.searchbar', ['actionRoute' => route('menus.index')]) -->

    <section class="checkout-page">

      <a href="{{ route('cart.index') }}" class="back-link">
        &lsaquo; Kembali ke Keranjang
      </a>

      <h1 class="checkout-title">Checkout Pesanan</h1>

      @if ($errors->any())
        <div class="checkout-alert">
          @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
          @endforeach
        </div>
      @endif

      <!-- Ringkasan Pesanan -->
      <div class="checkout-card">
        <h2 class="card-title">Ringkasan Pesanan</h2>

        @php
          $namaToko = collect($items)->first()['nama_toko'] ?? 'Toko';
        @endphp

        <p class="store-name">{{ $namaToko }}</p>

        <div class="product-list">
          @foreach ($items as $item)
            <div class="checkout-product">

              <div class="product-info">
                <p class="product-name">
                  {{ $item['nama_produk'] }}
                </p>

                <p class="product-detail">
                  {{ $item['jumlah'] }} ×
                  Rp{{ number_format($item['harga'], 0, ',', '.') }}
                </p>
              </div>

              <p class="product-subtotal">
                Rp{{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}
              </p>

            </div>
          @endforeach
        </div>

        <div class="checkout-total">
          <span>Total Pembayaran</span>
          <span>
            Rp{{ number_format($total, 0, ',', '.') }}
          </span>
        </div>
      </div>

      <!-- Form Konfirmasi -->
      <form id="checkout-confirm-form" method="POST"
            action="{{ route('checkout.store') }}">
        @csrf

        <!-- Data Penerima -->
        <div class="checkout-card">
          <h2 class="card-title">Data Penerima</h2>

          <div class="form-group">
            <label for="nama_penerima">Nama Penerima</label>
            <input
              type="text"
              id="nama_penerima"
              name="nama_penerima"
              value="{{ old('nama_penerima', $namaPenerima) }}"
              placeholder="Masukkan nama penerima"
              required
            >
          </div>

          <div class="form-group">
            <label for="no_hp_penerima">Nomor WhatsApp</label>
            <input
              type="tel"
              id="no_hp_penerima"
              name="no_hp_penerima"
              value="{{ old('no_hp_penerima', $noHpPenerima) }}"
              placeholder="Contoh: 081234567890"
              required
            >
          </div>
        </div>

        <!-- Jadwal Pengambilan -->
        <div class="checkout-card">
          <h2 class="card-title">Jadwal Pengambilan</h2>

          <div class="form-group">
            <label for="tgl_ambil">Tanggal Pengambilan</label>
            <input
              type="date"
              id="tgl_ambil"
              name="tgl_ambil"
              min="{{ date('Y-m-d') }}"
              value="{{ old('tgl_ambil') }}"
              required
            >
          </div>

          <div class="form-group">
            <label for="jam_ambil">Jam Pengambilan</label>
            <input
              type="time"
              id="jam_ambil"
              name="jam_ambil"
              value="{{ old('jam_ambil') }}"
              required
            >
          </div>
        </div>

        <button type="submit" class="btn-confirm">
          Konfirmasi Pesanan
        </button>

      </form>

    </section>

  </main>

</body>
</html>
