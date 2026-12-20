<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f8f4ec">
    <title>Katalog Produk - Bakery Marketplace</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --cream:#f8f4ec;
            --white:#fffefa;
            --brown:#493326;
            --brown-dark:#302016;
            --caramel:#b47b50;
            --muted:#86786d;
            --line:#e9dfd2;
            --green:#52785a;
        }

        * { box-sizing:border-box; }
        body {
            margin:0;
            color:var(--brown);
            background:var(--cream);
            font-family:'DM Sans',sans-serif;
        }
        a { color:inherit; text-decoration:none; }
        button,input,select { font:inherit; }

        .container {
            width:min(1160px,calc(100% - 48px));
            margin:auto;
        }

        .header {
            position:sticky;
            top:0;
            z-index:20;
            background:rgba(248,244,236,.96);
            border-bottom:1px solid var(--line);
            backdrop-filter:blur(14px);
        }
        .navbar {
            min-height:78px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:22px;
        }
        .brand {
            display:flex;
            align-items:center;
            gap:10px;
        }
        .brand-icon {
            width:42px;
            height:42px;
            display:grid;
            place-items:center;
            border-radius:13px;
            background:var(--brown);
            color:white;
            font-size:22px;
        }
        .brand-name {
            font-family:'Playfair Display',serif;
            font-size:20px;
            font-weight:700;
        }
        .brand-caption {
            display:block;
            margin-top:1px;
            color:var(--muted);
            font-size:9px;
            letter-spacing:1.8px;
            text-transform:uppercase;
        }
        .nav-links {
            display:flex;
            gap:27px;
        }
        .nav-links a {
            color:#756456;
            font-size:12px;
            font-weight:600;
        }
        .nav-links a:hover { color:var(--caramel); }

        .nav-actions {
            display:flex;
            gap:9px;
            align-items:center;
        }
        .btn {
            min-height:41px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            padding:0 17px;
            border-radius:8px;
            font-size:12px;
            font-weight:700;
            cursor:pointer;
            transition:.2s;
        }
        .btn-outline {
            border:1px solid #cfc1b1;
            background:transparent;
        }
        .btn-primary {
            border:1px solid var(--brown);
            background:var(--brown);
            color:white;
        }
        .btn-primary:hover { background:var(--brown-dark); }

        .page-intro {
            padding:48px 0 35px;
            background:#f0e9de;
        }
        .eyebrow {
            color:var(--caramel);
            font-size:10px;
            font-weight:700;
            letter-spacing:2px;
            text-transform:uppercase;
        }
        h1 {
            margin:9px 0;
            font-family:'Playfair Display',serif;
            font-size:clamp(34px,4vw,47px);
            font-weight:600;
        }
        .intro-text {
            max-width:620px;
            color:var(--muted);
            font-size:13px;
            line-height:1.8;
        }

        .catalog { padding:35px 0 75px; }
        .toolbar {
            display:grid;
            grid-template-columns:minmax(200px,1fr) 210px 190px;
            gap:12px;
            margin-bottom:27px;
        }
        .field {
            width:100%;
            min-height:48px;
            padding:0 15px;
            border:1px solid #e0d4c6;
            border-radius:9px;
            outline:none;
            background:var(--white);
            color:var(--brown);
            font-size:12px;
        }
        .field:focus {
            border-color:var(--caramel);
            box-shadow:0 0 0 3px rgba(180,123,80,.12);
        }
        .search-wrap {
            display:flex;
            gap:8px;
        }
        .search-wrap .field { flex:1; min-width:0; }
        .search-wrap button {
            min-height:48px;
            padding:0 19px;
            border:0;
            border-radius:9px;
            background:var(--brown);
            color:white;
            font-size:12px;
            font-weight:700;
            cursor:pointer;
        }

        .result-row {
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:15px;
            margin-bottom:18px;
        }
        .result-count {
            color:var(--muted);
            font-size:12px;
        }
        .result-count strong { color:var(--brown); }

        .product-grid {
            display:grid;
            grid-template-columns:repeat(4,minmax(0,1fr));
            gap:19px;
        }
        .product-card {
            overflow:hidden;
            border:1px solid var(--line);
            border-radius:12px;
            background:var(--white);
            transition:transform .2s,box-shadow .2s;
        }
        .product-card:hover {
            transform:translateY(-4px);
            box-shadow:0 16px 38px rgba(65,43,28,.09);
        }
        .product-image {
            height:205px;
            overflow:hidden;
            background:#eee3d5;
        }
        .product-image img {
            width:100%;
            height:100%;
            object-fit:cover;
            transition:transform .35s;
        }
        .product-card:hover .product-image img { transform:scale(1.05); }
        .placeholder {
            height:100%;
            display:grid;
            place-items:center;
            background:linear-gradient(140deg,#efe2d0,#dfc6a9);
            font-size:48px;
        }
        .product-info { padding:16px; }
        .store-name {
            color:var(--caramel);
            font-size:10px;
            font-weight:700;
            letter-spacing:.5px;
            text-transform:uppercase;
        }
        .product-name {
            min-height:47px;
            margin:8px 0;
            font-family:'Playfair Display',serif;
            font-size:18px;
            font-weight:600;
            line-height:1.35;
        }
        .product-description {
            min-height:34px;
            margin:0 0 12px;
            color:var(--muted);
            font-size:11px;
            line-height:1.6;
        }
        .product-bottom {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:8px;
        }
        .price {
            font-size:13px;
            font-weight:700;
        }
        .available {
            color:var(--green);
            font-size:10px;
            font-weight:700;
        }
        .detail-link {
            display:block;
            margin-top:14px;
            padding-top:12px;
            border-top:1px solid var(--line);
            color:var(--brown-soft,var(--brown));
            font-size:11px;
            font-weight:700;
        }

        .empty-state {
            grid-column:1/-1;
            padding:55px 20px;
            border:1px dashed #cdbda9;
            border-radius:12px;
            color:var(--muted);
            text-align:center;
            font-size:13px;
            line-height:1.8;
        }

        .pagination {
            display:flex;
            justify-content:center;
            margin-top:35px;
        }
        .pagination nav { display:flex; justify-content:center; }
        .pagination svg { width:17px; height:17px; }

        .footer {
            padding:25px 0;
            background:var(--brown-dark);
            color:#d8c9ba;
            font-size:11px;
        }
        .footer-inner {
            display:flex;
            justify-content:space-between;
            gap:15px;
        }

        @media(max-width:950px) {
            .nav-links { gap:14px; }
            .product-grid { grid-template-columns:repeat(3,minmax(0,1fr)); }
        }
        @media(max-width:700px) {
            .container { width:calc(100% - 30px); }
            .navbar { flex-wrap:wrap; padding:12px 0; }
            .nav-links {
                order:3;
                width:100%;
                justify-content:space-between;
                gap:8px;
            }
            .nav-links a { font-size:10px; }
            .nav-actions .btn { min-height:35px; padding:0 10px; font-size:10px; }
            .toolbar { grid-template-columns:1fr 1fr; }
            .search-wrap { grid-column:1/-1; }
            .product-grid { grid-template-columns:repeat(2,minmax(0,1fr)); gap:11px; }
            .product-image { height:155px; }
            .product-info { padding:12px; }
            .product-name { min-height:0; font-size:16px; }
            .product-description { min-height:0; }
            .product-bottom { align-items:flex-start; flex-direction:column; }
        }
        @media(max-width:390px) {
            .brand-name { font-size:17px; }
            .brand-icon { width:36px; height:36px; }
            .toolbar { grid-template-columns:1fr; }
            .search-wrap { grid-column:auto; }
        }
    </style>
</head>

<body>
<header class="header">
    <div class="container navbar">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand-icon">🥐</span>
            <span>
                <span class="brand-name">Bakery Marketplace</span>
                <span class="brand-caption">Discover your daily delight</span>
            </span>
        </a>

        <nav class="nav-links" aria-label="Navigasi utama">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('menus.index') }}">Katalog</a>
            <a href="{{ route('stores.index') }}">Toko Bakery</a>
            <a href="{{ route('home') }}#tentang">Tentang</a>
            <a href="{{ route('home') }}#faq">FAQ</a>
        </nav>

        <div class="nav-actions">
            @auth
                <a href="{{ url('/dashboard') }}" class="btn btn-primary">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline">Masuk</a>
                @if(Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
                @endif
            @endauth
        </div>
    </div>
</header>

<section class="page-intro">
    <div class="container">
        <span class="eyebrow">Temukan favoritmu</span>
        <h1>Katalog Produk</h1>
        <p class="intro-text">
            Jelajahi pilihan roti, kue, dan pastry dari toko bakery yang tersedia.
            Gunakan pencarian dan filter untuk menemukan menu yang kamu inginkan.
        </p>
    </div>
</section>

<main class="catalog">
    <div class="container">
        <form action="{{ route('menus.index') }}" method="GET" class="toolbar">
            <div class="search-wrap">
                <input
                    class="field"
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama produk atau toko..."
                    aria-label="Cari produk atau toko"
                >
                <button type="submit">Cari</button>
            </div>

            <select class="field" name="kategori" aria-label="Filter kategori">
                <option value="">Semua kategori</option>
                @foreach($categories as $itemCategory)
                    <option value="{{ $itemCategory }}" @selected($category === $itemCategory)>
                        {{ $itemCategory }}
                    </option>
                @endforeach
            </select>

            <select class="field" name="sort" aria-label="Urutkan produk" onchange="this.form.submit()">
                <option value="terbaru" @selected($sort === 'terbaru')>Produk terbaru</option>
                <option value="terlama" @selected($sort === 'terlama')>Produk terlama</option>
                <option value="terlaris" @selected($sort === 'terlaris')>Paling banyak terjual</option>
                <option value="termurah" @selected($sort === 'termurah')>Harga terendah</option>
                <option value="termahal" @selected($sort === 'termahal')>Harga tertinggi</option>
            </select>
        </form>

        <div class="result-row">
            <div class="result-count">
                Menampilkan <strong>{{ $menus->total() }}</strong> produk tersedia
            </div>
            @if($search || $category)
                <a href="{{ route('menus.index') }}" class="result-count">Reset filter ×</a>
            @endif
        </div>

        <div class="product-grid">
            @forelse($menus as $menu)
                <a href="{{ route('menus.show', $menu->id) }}" class="product-card">
                    <div class="product-image">
                        @if($menu->foto)
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::url($menu->foto) }}"
                                alt="{{ $menu->nama_menu }}"
                                loading="lazy"
                            >
                        @else
                            <div class="placeholder" aria-label="Foto belum tersedia">🥐</div>
                        @endif
                    </div>

                    <div class="product-info">
                        <div class="store-name">{{ $menu->nama_toko }}</div>
                        <h2 class="product-name">{{ $menu->nama_menu }}</h2>

                        <p class="product-description">
                            {{ \Illuminate\Support\Str::limit($menu->deskripsi ?: 'Pilihan menu dari toko bakery.', 65) }}
                        </p>

                        <div class="product-bottom">
                            <span class="price">Rp {{ number_format((float) $menu->harga, 0, ',', '.') }}</span>
                            <span class="available">● Tersedia</span>
                        </div>

                        <div class="detail-link">Lihat detail produk →</div>
                    </div>
                </a>
            @empty
                <div class="empty-state">
                    <div style="font-size:35px;margin-bottom:10px">🥖</div>
                    <strong>Produk belum ditemukan</strong><br>
                    Coba ubah kata pencarian atau pilih kategori lainnya.
                </div>
            @endforelse
        </div>

        @if($menus->hasPages())
            <div class="pagination">
                {{ $menus->links() }}
            </div>
        @endif
    </div>
</main>

<footer class="footer">
    <div class="container footer-inner">
        <span>© {{ date('Y') }} Bakery Marketplace</span>
        <span>Discover your daily delight.</span>
    </div>
</footer>
</body>
</html>