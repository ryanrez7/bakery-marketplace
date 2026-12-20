


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#faf7f0">
    <title>{{ $toko->nama_toko }} - Bakery Marketplace</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
<style>
    .store-detail-page {
        background: #faf7f0;
        min-height: 100vh;
        color: #3f2b20;
        padding-bottom: 70px;
    }

    .store-container {
        max-width: 1180px;
        margin: auto;
        padding: 35px 24px;
    }

    .store-breadcrumb {
        color: #927b68;
        font-size: 14px;
        margin-bottom: 25px;
    }

    .store-breadcrumb a {
        color: #80543b;
        text-decoration: none;
    }

    .store-profile {
        background: #fff;
        border: 1px solid #eee4d7;
        border-radius: 22px;
        padding: 35px;
        display: flex;
        align-items: center;
        gap: 25px;
        box-shadow: 0 8px 25px rgba(70, 45, 25, .05);
        margin-bottom: 45px;
    }

    .store-avatar {
        width: 105px;
        height: 105px;
        flex: 0 0 105px;
        border-radius: 22px;
        background: #efe2d1;
        color: #80543b;
        display: grid;
        place-items: center;
        font-size: 42px;
    }

    .store-category {
        display: inline-block;
        background: #f3e9dc;
        color: #80543b;
        padding: 7px 13px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .store-profile h1 {
        font-size: clamp(26px, 4vw, 36px);
        font-weight: 800;
        margin: 0 0 10px;
        color: #3f2b20;
    }

    .store-info {
        color: #806d5d;
        font-size: 14px;
        line-height: 1.8;
    }

    .store-info p {
        margin: 3px 0;
    }

    .store-section-heading {
        display: flex;
        justify-content: space-between;
        align-items: end;
        gap: 15px;
        margin-bottom: 22px;
    }

    .store-section-heading h2 {
        font-size: 27px;
        font-weight: 800;
        margin: 0 0 6px;
    }

    .store-section-heading p {
        color: #927b68;
        margin: 0;
        font-size: 14px;
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
    }

    .menu-card {
        background: #fff;
        border: 1px solid #eee4d7;
        border-radius: 18px;
        overflow: hidden;
        transition: transform .2s, box-shadow .2s;
    }

    .menu-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(70, 45, 25, .09);
    }

    .menu-image {
        width: 100%;
        height: 205px;
        object-fit: cover;
        background: #efe5d8;
        display: block;
    }

    .menu-placeholder {
        height: 205px;
        background: #efe5d8;
        display: grid;
        place-items: center;
        color: #9a795e;
        font-size: 45px;
    }

    .menu-card-body {
        padding: 20px;
    }

    .menu-card h3 {
        font-size: 18px;
        font-weight: 750;
        margin: 0 0 8px;
    }

    .menu-description {
        color: #927b68;
        font-size: 13px;
        line-height: 1.6;
        min-height: 42px;
        margin-bottom: 15px;
    }

    .menu-card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .menu-price {
        font-size: 17px;
        font-weight: 800;
        color: #80543b;
    }

    .menu-button {
        display: inline-block;
        background: #80543b;
        color: #fff;
        text-decoration: none;
        padding: 9px 15px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
    }

    .menu-button:hover {
        background: #63402d;
        color: #fff;
    }

    .empty-menu {
        background: #fff;
        border: 1px dashed #d9c6b2;
        border-radius: 18px;
        text-align: center;
        padding: 55px 20px;
        color: #927b68;
    }

    .empty-menu strong {
        display: block;
        color: #3f2b20;
        font-size: 19px;
        margin-bottom: 8px;
    }

    @media (max-width: 850px) {
        .menu-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .store-container {
            padding: 25px 16px;
        }

        .store-profile {
            padding: 23px;
            align-items: flex-start;
            gap: 16px;
        }

        .store-avatar {
            width: 65px;
            height: 65px;
            flex-basis: 65px;
            font-size: 28px;
            border-radius: 15px;
        }

        .menu-grid {
            grid-template-columns: 1fr;
        }

        .menu-image,
        .menu-placeholder {
            height: 220px;
        }
    }
</style>

<div class="store-detail-page">
    <div class="store-container">
        <div class="store-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span> / </span>
            <a href="{{ route('stores.index') }}">Toko Bakery</a>
            <span> / </span>
            <span>{{ $toko->nama_toko }}</span>
        </div>

        <section class="store-profile">
            <div class="store-avatar">
                <i class="bi bi-shop"></i>
            </div>

            <div>
                <span class="store-category">
                    {{ $toko->kategori ?: 'Toko Bakery' }}
                </span>

                <h1>{{ $toko->nama_toko }}</h1>

                <div class="store-info">
                    <p>
                        <i class="bi bi-geo-alt"></i>
                        {{ $toko->alamat ?: 'Alamat belum tersedia' }}
                    </p>

                    <p>
                        <i class="bi bi-telephone"></i>
                        {{ $toko->no_telepon ?: 'Nomor telepon belum tersedia' }}
                    </p>

                    @if ($toko->pickup_notes)
                        <p>
                            <i class="bi bi-info-circle"></i>
                            {{ $toko->pickup_notes }}
                        </p>
                    @endif
                </div>
            </div>
        </section>

        <section>
            <div class="store-section-heading">
                <div>
                    <h2>Menu dari Toko Ini</h2>
                    <p>Pilih roti dan produk favoritmu.</p>
                </div>

                <span class="store-category">
                    {{ $menus->count() }} Menu tersedia
                </span>
            </div>

            @if ($menus->isNotEmpty())
                <div class="menu-grid">
                    @foreach ($menus as $menu)
                        <article class="menu-card">
                            @if ($menu->foto)
                                <img
                                    class="menu-image"
                                    src="{{ \Illuminate\Support\Facades\Storage::url($menu->foto) }}"
                                    alt="{{ $menu->nama_menu }}"
                                >
                            @else
                                <div class="menu-placeholder">
                                    <i class="bi bi-cake2"></i>
                                </div>
                            @endif

                            <div class="menu-card-body">
                                <h3>{{ $menu->nama_menu }}</h3>

                                <div class="menu-description">
                                    {{ $menu->deskripsi ?: 'Produk pilihan dari toko kami.' }}
                                </div>

                                <div class="menu-card-footer">
                                    <span class="menu-price">
                                        Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                    </span>

                                    <a
                                        href="{{ route('menus.show', $menu->id) }}"
                                        class="menu-button"
                                    >
                                        Lihat Menu
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="empty-menu">
                    <strong>Belum ada menu tersedia</strong>
                    Silakan kunjungi toko ini kembali nanti.
                </div>
            @endif
        </section>
    </div>
</div>
</body>
</html>
