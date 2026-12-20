<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f8f4ec">
    <title>{{ $menu->nama_menu }} - Bakery Marketplace</title>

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
        button,input { font:inherit; }

        .container {
            width:min(1080px,calc(100% - 40px));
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
            min-height:76px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:20px;
        }

        .brand {
            display:flex;
            align-items:center;
            gap:10px;
        }

        .brand-icon {
            width:41px;
            height:41px;
            display:grid;
            place-items:center;
            border-radius:13px;
            background:var(--brown);
            color:white;
            font-size:21px;
        }

        .brand-name {
            font-family:'Playfair Display',serif;
            font-size:20px;
            font-weight:700;
        }

        .brand-caption {
            display:block;
            color:var(--muted);
            font-size:9px;
            letter-spacing:1.7px;
            text-transform:uppercase;
        }

        .nav-links {
            display:flex;
            align-items:center;
            gap:25px;
        }

        .nav-links a {
            color:#756456;
            font-size:12px;
            font-weight:600;
        }

        .nav-links a:hover { color:var(--caramel); }

        .nav-actions {
            display:flex;
            gap:8px;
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

        .breadcrumb {
            display:flex;
            flex-wrap:wrap;
            gap:9px;
            padding:27px 0;
            color:var(--muted);
            font-size:11px;
        }

        .breadcrumb a:hover { color:var(--caramel); }

        .detail-card {
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:50px;
            padding:28px;
            border:1px solid var(--line);
            border-radius:16px;
            background:var(--white);
            box-shadow:0 14px 40px rgba(65,43,28,.05);
        }

        .product-photo {
            position:relative;
            min-height:390px;
            overflow:hidden;
            border-radius:12px;
            background:#eee3d5;
        }

        .product-photo img {
            position:absolute;
            inset:0;
            width:100%;
            height:100%;
            object-fit:cover;
        }

        .photo-placeholder {
            position:absolute;
            inset:0;
            display:grid;
            place-items:center;
            background:linear-gradient(145deg,#efe2d0,#dfc6a9);
            font-size:85px;
        }

        .product-info {
            display:flex;
            flex-direction:column;
            justify-content:center;
            padding:15px 5px;
        }

        .eyebrow {
            color:var(--caramel);
            font-size:10px;
            font-weight:700;
            letter-spacing:2px;
            text-transform:uppercase;
        }

        h1 {
            margin:13px 0;
            font-family:'Playfair Display',serif;
            font-size:clamp(32px,4vw,43px);
            font-weight:600;
            line-height:1.2;
        }

        .price {
            margin:7px 0 15px;
            color:var(--brown);
            font-size:25px;
            font-weight:700;
        }

        .availability {
            display:inline-flex;
            align-items:center;
            gap:8px;
            width:fit-content;
            padding:7px 11px;
            border-radius:20px;
            color:var(--green);
            background:#edf4eb;
            font-size:11px;
            font-weight:700;
        }

        .description {
            margin-top:24px;
            color:var(--muted);
            font-size:13px;
            line-height:1.9;
            white-space:pre-line;
        }

        .store-info {
            display:flex;
            align-items:start;
            gap:13px;
            margin-top:27px;
            padding:17px;
            border:1px solid var(--line);
            border-radius:11px;
            background:#faf7f1;
        }

        .store-icon {
            width:43px;
            height:43px;
            flex-shrink:0;
            display:grid;
            place-items:center;
            border-radius:11px;
            background:#ebdfcf;
            font-size:22px;
        }

        .store-info strong {
            display:block;
            font-family:'Playfair Display',serif;
            font-size:16px;
        }

        .store-info p {
            margin:5px 0 0;
            color:var(--muted);
            font-size:11px;
            line-height:1.7;
        }

        .purchase {
            margin-top:26px;
            padding-top:23px;
            border-top:1px solid var(--line);
        }

        .quantity-label {
            display:block;
            margin-bottom:9px;
            font-size:12px;
            font-weight:700;
        }

        .purchase-row {
            display:flex;
            align-items:center;
            gap:13px;
        }

        .quantity-input {
            width:95px;
            height:48px;
            padding:0 12px;
            border:1px solid #dfd2c1;
            border-radius:8px;
            outline:none;
            background:white;
            color:var(--brown);
        }

        .quantity-input:focus {
            border-color:var(--caramel);
            box-shadow:0 0 0 3px rgba(180,123,80,.12);
        }

        .add-cart {
            flex:1;
            min-height:48px;
            padding:0 17px;
            border:0;
            border-radius:8px;
            background:var(--brown);
            color:white;
            font-size:12px;
            font-weight:700;
            cursor:pointer;
            transition:.2s;
        }

        .add-cart:hover { background:var(--brown-dark); }

        .purchase-note {
            margin-top:11px;
            color:var(--muted);
            font-size:10px;
            line-height:1.7;
        }

        .feedback {
            margin-bottom:17px;
            padding:12px 15px;
            border-radius:9px;
            font-size:12px;
        }

        .feedback.success {
            color:#315d38;
            background:#e8f3e7;
        }

        .feedback.error {
            color:#9d3636;
            background:#fae9e7;
        }

        .bottom-section {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:20px;
            margin:33px 0 65px;
            padding:22px;
            border-radius:12px;
            background:#eee5d8;
        }

        .bottom-section p {
            margin:5px 0 0;
            color:var(--muted);
            font-size:11px;
            line-height:1.7;
        }

        .footer {
            padding:24px 0;
            color:#d8c9ba;
            background:var(--brown-dark);
            font-size:11px;
        }

        .footer-inner {
            display:flex;
            justify-content:space-between;
            gap:15px;
        }

        @media(max-width:760px) {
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
            .detail-card {
                grid-template-columns:1fr;
                gap:22px;
                padding:16px;
            }
            .product-photo { min-height:320px; }
            .product-info { padding:7px 3px; }
            .bottom-section { align-items:start; flex-direction:column; }
        }

        @media(max-width:420px) {
            .product-photo { min-height:255px; }
            .purchase-row { align-items:stretch; flex-direction:column; }
            .quantity-input { width:100%; }
            .add-cart { width:100%; }
            .footer-inner { flex-direction:column; }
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

<main class="container">
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Beranda</a>
        <span>/</span>
        <a href="{{ route('menus.index') }}">Katalog</a>
        <span>/</span>
        <span>{{ $menu->nama_menu }}</span>
    </nav>

    @if(session('success'))
        <div class="feedback success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="feedback error">{{ session('error') }}</div>
    @endif

    <section class="detail-card">
        <div class="product-photo">
            @if($menu->foto)
                <img
                    src="{{ \Illuminate\Support\Facades\Storage::url($menu->foto) }}"
                    alt="{{ $menu->nama_menu }}"
                >
            @else
                <div class="photo-placeholder" aria-label="Foto produk belum tersedia">🥐</div>
            @endif
        </div>

        <div class="product-info">
            <span class="eyebrow">Pilihan bakery</span>

            <h1>{{ $menu->nama_menu }}</h1>

            <div class="price">
                Rp {{ number_format((float) $menu->harga, 0, ',', '.') }}
            </div>

            <span class="availability">
                <span>●</span> Produk tersedia
            </span>

            <p class="description">
                {{ $menu->deskripsi ?: 'Informasi deskripsi produk belum tersedia.' }}
            </p>

            <div class="store-info">
                <span class="store-icon">🏡</span>
                <div>
                    <strong>{{ $menu->nama_toko }}</strong>
                    <p>{{ $menu->kategori ?: 'Bakery' }} · {{ $menu->alamat ?: 'Alamat toko belum tersedia.' }}</p>
                </div>
            </div>

            <div class="purchase">
                <form action="{{ route('cart.store') }}" method="POST">
                    @csrf

                    <input type="hidden" name="produk_id" value="{{ $menu->id }}">

                    <label for="jumlah" class="quantity-label">Jumlah produk</label>

                    <div class="purchase-row">
                        <input
                            id="jumlah"
                            class="quantity-input"
                            type="number"
                            name="jumlah"
                            value="{{ old('jumlah', 1) }}"
                            min="1"
                            step="1"
                            required
                        >

                        <button type="submit" class="add-cart">
                            Tambahkan ke Keranjang
                        </button>
                    </div>
                </form>

                <p class="purchase-note">
                    Kamu dapat melihat katalog tanpa login. Untuk melanjutkan proses checkout,
                    masuk ke akun pelanggan terlebih dahulu.
                </p>
            </div>
        </div>
    </section>

    <section class="bottom-section">
        <div>
            <strong>Ingin melihat pilihan lainnya?</strong>
            <p>Jelajahi berbagai produk bakery yang tersedia di marketplace.</p>
        </div>

        <a href="{{ route('menus.index') }}" class="btn btn-primary">
            Kembali ke Katalog →
        </a>
    </section>
</main>

<footer class="footer">
    <div class="container footer-inner">
        <span>© {{ date('Y') }} Bakery Marketplace</span>
        <span>Discover your daily delight.</span>
    </div>
</footer>

</body>
</html>