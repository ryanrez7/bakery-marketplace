<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesanan - Bakery Marketplace</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap" rel="stylesheet">

  <!-- css -->
  <link rel="stylesheet" href="{{ asset('css/sidebar-user.css') }}">
  <link rel="stylesheet" href="{{ asset('css/pesanan-user.css') }}">
</head>
<body>

@include('user::components.sidebar')

  <main class="main">
    <section class="order-box">
      <header class="order-header">
        <h1>Pesanan</h1>
      </header>

      <div class="order-body">
        @php $status = request('status'); @endphp

        <nav class="order-tabs">
          <a href="{{ url()->current() }}" class="tab {{ !$status ? 'active' : '' }}">Semua</a>
          <a href="{{ url()->current() }}?status=paid" class="tab {{ $status === 'paid' ? 'active' : '' }}">Belum Ditukar</a>
          <a href="{{ url()->current() }}?status=pending" class="tab {{ $status === 'pending' ? 'active' : '' }}">Menunggu Pembayaran</a>
        </nav>

        @forelse($orders as $item)
          <article class="order-item">
            <img src="{{ asset('images/menus/' . $item->gambar) }}" alt="{{ $item->nama_produk }}" class="order-img">
            <div class="order-info">
              <h2>{{ $item->nama_produk }} - {{ $item->nama_toko }}</h2>
              <p class="order-price">Rp. {{ number_format($item->harga_satuan, 0, ',', '.') }}</p>
              <p>x {{ $item->jumlah }}</p>
              <p>{{ $item->alamat }}</p>
            </div>
          </article>
        @empty
          <p class="order-empty">Belum ada pesanan.</p>
        @endforelse
      </div>
    </section>
  </main>

</body>
</html>