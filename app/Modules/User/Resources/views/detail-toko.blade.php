<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $toko->nama_toko }} - Bakery Marketplace</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/sidebar-user.css') }}">
    <link rel="stylesheet" href="{{ asset('css/detail-toko.css') }}">
</head>

<body>

@include('user::components.sidebar')

<main class="main">

    <section class="store-detail">

        <!-- Profil Toko -->
        <div class="store-profile">

            <div class="store-avatar">
                <img
                    src="{{ asset('images/stores/store-' . $toko->id . '.jpg') }}"
                    alt="{{ $toko->nama_toko }}"
                >
            </div>

            <div class="store-information">
                <h1>{{ $toko->nama_toko }}</h1>

                <p class="store-address">
                    {{ $toko->alamat }}
                    @if($toko->kecamatan)
                        , {{ $toko->kecamatan }}
                    @endif
                </p>

                <div class="store-total">
                    <span>{{ $toko->menus_count }}</span>
                    <p>Menu tersedia</p>
                </div>
            </div>

        </div>

        <!-- Daftar Menu -->
        <section class="store-menu-section">

            <div class="store-menu-header">
                <h2>Menu Toko</h2>
                <p>{{ $toko->menus_count }} menu tersedia</p>
            </div>

            <div class="store-menu-list">

                @forelse($toko->menus as $menu)

                    <article class="store-menu-card">

                        <img
                            src="{{ $menu->gambar ? asset('images/menus/' . $menu->gambar) : asset('images/menus/default.jpg') }}"
                            alt="{{ $menu->nama_produk }}"
                            class="store-menu-img"
                        >

                        <div class="store-menu-info">

                            <h3>{{ $menu->nama_produk }}</h3>

                            <p class="store-menu-description">
                                {{ $menu->deskripsi ?: 'Belum ada deskripsi menu.' }}
                            </p>

                            <p class="store-menu-price">
                                Rp {{ number_format($menu->harga, 0, ',', '.') }}
                            </p>

                            <p class="store-menu-stock">
                                Stok tersedia: {{ $menu->stok }}
                            </p>

                        </div>

                    </article>

                @empty

                    <p class="store-empty">
                        Belum ada menu yang tersedia di toko ini.
                    </p>

                @endforelse

            </div>

        </section>

    </section>

</main>

</body>
</html>
