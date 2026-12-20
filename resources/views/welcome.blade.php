<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f8f4ec">

    <title>Bakery Marketplace — Temukan Bakery Favoritmu</title>
    <meta name="description" content="Temukan berbagai pilihan roti, kue, dan pastry dari toko bakery pilihan. Jelajahi produk dan toko dalam satu marketplace.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --cream: #f8f4ec;
            --cream-dark: #eee5d8;
            --white: #fffefa;
            --brown: #493326;
            --brown-dark: #302016;
            --brown-soft: #76543c;
            --caramel: #b47b50;
            --muted: #86786d;
            --line: #e9dfd2;
            --green: #52785a;
            --shadow: 0 18px 55px rgba(65, 43, 28, .08);
        }

        * { box-sizing: border-box; }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 95px;
        }

        body {
            margin: 0;
            color: var(--brown);
            background: var(--cream);
            font-family: 'DM Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; text-decoration: none; }
        button, input { font: inherit; }

        .container {
            width: min(1160px, calc(100% - 48px));
            margin: auto;
        }

        .site-header {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(248, 244, 236, .94);
            border-bottom: 1px solid rgba(73, 51, 38, .09);
            backdrop-filter: blur(16px);
        }

        .navbar {
            min-height: 82px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            flex-shrink: 0;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: var(--brown);
            color: #fff5e8;
            font-size: 23px;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            font-weight: 700;
            letter-spacing: -.5px;
        }

        .brand-caption {
            margin-top: 1px;
            color: var(--muted);
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 31px;
        }

        .nav-links a {
            color: #756456;
            font-size: 13px;
            font-weight: 600;
            transition: color .2s;
        }

        .nav-links a:hover { color: var(--caramel); }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn {
            min-height: 43px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 19px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            transition: .2s ease;
            cursor: pointer;
        }

        .btn-outline {
            border: 1px solid #cfc1b1;
            color: var(--brown);
            background: transparent;
        }

        .btn-outline:hover { background: #eee5d8; }

        .btn-primary {
            border: 1px solid var(--brown);
            color: white;
            background: var(--brown);
        }

        .btn-primary:hover {
            background: var(--brown-dark);
            border-color: var(--brown-dark);
            transform: translateY(-1px);
        }

        .hero {
            padding: 58px 0 65px;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.03fr .97fr;
            align-items: center;
            gap: 58px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--caramel);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .eyebrow::before {
            content: '';
            width: 25px;
            height: 1px;
            background: var(--caramel);
        }

        .hero h1 {
            max-width: 590px;
            margin: 21px 0 18px;
            font-family: 'Playfair Display', serif;
            font-size: clamp(43px, 5.5vw, 69px);
            line-height: 1.1;
            font-weight: 600;
            letter-spacing: -1.6px;
        }

        .hero h1 em {
            color: var(--caramel);
            font-weight: 500;
        }

        .hero-description {
            max-width: 475px;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.9;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 28px;
        }

        .hero-actions .btn {
            min-height: 49px;
            padding: 0 23px;
        }

        .hero-stats {
            display: flex;
            gap: 36px;
            margin-top: 39px;
        }

        .stat strong {
            display: block;
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 600;
        }

        .stat span {
            display: block;
            margin-top: 3px;
            color: var(--muted);
            font-size: 11px;
        }

        .hero-visual {
            position: relative;
            min-height: 475px;
        }

        .hero-photo {
            position: absolute;
            inset: 0 20px 25px 35px;
            width: calc(100% - 55px);
            height: calc(100% - 25px);
            object-fit: cover;
            border-radius: 180px 180px 18px 18px;
        }

        .hero-photo-frame {
            position: absolute;
            inset: 17px 0 0 18px;
            border: 1px solid #cdb9a3;
            border-radius: 180px 180px 18px 18px;
            pointer-events: none;
        }

        .hero-note {
            position: absolute;
            right: 0;
            bottom: 0;
            max-width: 205px;
            padding: 18px 20px;
            border-radius: 13px;
            background: var(--white);
            box-shadow: var(--shadow);
        }

        .hero-note strong {
            display: block;
            font-family: 'Playfair Display', serif;
            font-size: 17px;
        }

        .hero-note span {
            display: block;
            margin-top: 5px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .search-band {
            padding: 25px 0;
            background: var(--brown);
        }

        .search-form {
            display: flex;
            align-items: center;
            max-width: 780px;
            min-height: 57px;
            margin: auto;
            padding: 6px 7px 6px 20px;
            border-radius: 10px;
            background: white;
        }

        .search-form svg {
            flex-shrink: 0;
            color: #9b8b7c;
        }

        .search-form input {
            width: 100%;
            min-width: 0;
            padding: 0 13px;
            border: 0;
            outline: 0;
            color: var(--brown);
            font-size: 13px;
        }

        .search-form button {
            min-height: 44px;
            flex-shrink: 0;
            padding: 0 22px;
            border: 0;
            border-radius: 7px;
            color: white;
            background: var(--caramel);
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .search-form button:hover { background: #98633e; }

        .section { padding: 76px 0; }

        .section-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 28px;
        }

        .section-kicker {
            color: var(--caramel);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .section-title {
            margin: 8px 0 0;
            font-family: 'Playfair Display', serif;
            font-size: clamp(29px, 3vw, 39px);
            font-weight: 600;
            letter-spacing: -.6px;
        }

        .section-subtitle {
            max-width: 490px;
            margin: 9px 0 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .text-link {
            flex-shrink: 0;
            color: var(--brown-soft);
            font-size: 12px;
            font-weight: 700;
        }

        .text-link:hover { color: var(--caramel); }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 19px;
        }

        .product-card {
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: var(--white);
            transition: transform .25s, box-shadow .25s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow);
        }

        .product-image {
            position: relative;
            display: grid;
            height: 205px;
            place-items: center;
            overflow: hidden;
            background: #eee5d8;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .45s;
        }

        .product-card:hover .product-image img { transform: scale(1.05); }

        .product-placeholder {
            display: grid;
            width: 100%;
            height: 100%;
            place-items: center;
            background: linear-gradient(145deg, #efe2d0, #e2cdb5);
            color: #8b6446;
            font-size: 48px;
        }

        .product-body { padding: 17px; }

        .product-store {
            color: var(--caramel);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .product-name {
            min-height: 45px;
            margin: 8px 0;
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            font-weight: 600;
            line-height: 1.35;
        }

        .product-price {
            color: var(--brown);
            font-size: 14px;
            font-weight: 700;
        }

        .product-availability {
            margin-top: 10px;
            color: var(--green);
            font-size: 10px;
            font-weight: 600;
        }

        .empty-state {
            grid-column: 1 / -1;
            padding: 44px 20px;
            border: 1px dashed #cdbda9;
            border-radius: 12px;
            color: var(--muted);
            text-align: center;
            font-size: 13px;
            line-height: 1.8;
        }

        .stores-section { background: #f0e9de; }

        .store-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .store-card {
            display: flex;
            align-items: start;
            gap: 15px;
            padding: 22px;
            border: 1px solid #e4d8c9;
            border-radius: 12px;
            background: var(--white);
            transition: transform .2s, box-shadow .2s;
        }

        .store-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow);
        }

        .store-icon {
            display: grid;
            width: 52px;
            height: 52px;
            flex-shrink: 0;
            place-items: center;
            border-radius: 14px;
            background: #eee3d5;
            font-size: 25px;
        }

        .store-card h3 {
            margin: 2px 0 6px;
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            font-weight: 600;
        }

        .store-card p {
            margin: 0;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .store-count {
            display: inline-block;
            margin-top: 9px;
            color: var(--caramel);
            font-size: 10px;
            font-weight: 700;
        }

        .about-grid {
            display: grid;
            grid-template-columns: .9fr 1.1fr;
            align-items: center;
            gap: 65px;
        }

        .about-visual {
            position: relative;
            min-height: 350px;
        }

        .about-visual img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 12px;
        }

        .about-copy h2 {
            margin: 13px 0 17px;
            font-family: 'Playfair Display', serif;
            font-size: clamp(30px, 3.7vw, 43px);
            line-height: 1.2;
        }

        .about-copy p {
            color: var(--muted);
            font-size: 13px;
            line-height: 2;
        }

        .feature-list {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 17px;
            margin-top: 26px;
        }

        .feature {
            display: flex;
            align-items: start;
            gap: 10px;
            font-size: 12px;
            font-weight: 700;
            line-height: 1.5;
        }

        .feature-icon {
            display: grid;
            width: 30px;
            height: 30px;
            flex-shrink: 0;
            place-items: center;
            border-radius: 9px;
            background: #eadcc9;
        }

        .steps-section { background: var(--brown); color: #fff8ef; }

        .steps-section .section-kicker { color: #d6ad87; }
        .steps-section .section-title { color: #fff8ef; }
        .steps-section .section-subtitle { color: #c9b9a9; }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
            margin-top: 40px;
        }

        .step { padding: 7px 0; }

        .step-number {
            color: #d6ad87;
            font-family: 'Playfair Display', serif;
            font-size: 35px;
        }

        .step h3 {
            margin: 13px 0 8px;
            font-family: 'Playfair Display', serif;
            font-size: 21px;
        }

        .step p {
            max-width: 300px;
            margin: 0;
            color: #c9b9a9;
            font-size: 12px;
            line-height: 1.9;
        }

        .faq-list {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 13px;
            margin-top: 30px;
        }

        .faq-item {
            padding: 19px 20px;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: var(--white);
        }

        .faq-item summary {
            position: relative;
            padding-right: 25px;
            color: var(--brown);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            list-style: none;
        }

        .faq-item summary::-webkit-details-marker { display: none; }

        .faq-item summary::after {
            content: '+';
            position: absolute;
            right: 0;
            top: -4px;
            color: var(--caramel);
            font-size: 21px;
            font-weight: 400;
        }

        .faq-item[open] summary::after { content: '−'; }

        .faq-item p {
            margin: 13px 0 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.9;
        }

        .cta-band { padding: 0 0 75px; }

        .cta-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            padding: 35px 42px;
            border-radius: 14px;
            background: #ead9c5;
        }

        .cta-inner h2 {
            margin: 0;
            font-family: 'Playfair Display', serif;
            font-size: 27px;
        }

        .cta-inner p {
            margin: 7px 0 0;
            color: var(--muted);
            font-size: 12px;
        }

        .site-footer {
            padding: 47px 0 22px;
            color: #eaddcf;
            background: var(--brown-dark);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.6fr 1fr 1fr 1fr;
            gap: 35px;
            padding-bottom: 37px;
        }

        .footer-brand .brand-name { color: white; }

        .footer-brand p {
            max-width: 290px;
            color: #c0ada0;
            font-size: 12px;
            line-height: 1.9;
        }

        .footer-column h4 {
            margin: 3px 0 16px;
            color: white;
            font-size: 12px;
        }

        .footer-column a {
            display: block;
            width: fit-content;
            margin: 11px 0;
            color: #c0ada0;
            font-size: 11px;
        }

        .footer-column a:hover { color: white; }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding-top: 19px;
            border-top: 1px solid rgba(255,255,255,.12);
            color: #a99587;
            font-size: 10px;
        }

        @media (max-width: 900px) {
            .nav-links { gap: 15px; }
            .hero-grid { gap: 30px; }
            .hero-visual { min-height: 390px; }
            .product-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .store-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .about-grid { gap: 35px; }
        }

        @media (max-width: 650px) {
            .container { width: min(100% - 30px, 500px); }
            .navbar { min-height: 72px; flex-wrap: wrap; gap: 10px; padding: 12px 0; }
            .brand-name { font-size: 18px; }
            .brand-icon { width: 38px; height: 38px; }
            .nav-links { order: 3; width: 100%; justify-content: space-between; gap: 8px; padding: 5px 0; }
            .nav-links a { font-size: 11px; }
            .nav-actions { gap: 7px; }
            .nav-actions .btn { min-height: 36px; padding: 0 11px; font-size: 11px; }
            .hero { padding: 42px 0 47px; }
            .hero-grid { grid-template-columns: 1fr; gap: 27px; }
            .hero h1 { font-size: 46px; }
            .hero-description { font-size: 13px; }
            .hero-stats { gap: 27px; margin-top: 28px; }
            .hero-visual { min-height: 340px; }
            .hero-photo { inset: 0 15px 17px 20px; width: calc(100% - 35px); height: calc(100% - 17px); }
            .hero-photo-frame { inset: 12px 0 0 10px; }
            .hero-note { right: 0; padding: 13px 15px; }
            .search-form { padding-left: 12px; }
            .search-form input { font-size: 11px; }
            .search-form button { padding: 0 12px; }
            .section { padding: 53px 0; }
            .section-heading { align-items: start; }
            .section-heading .text-link { margin-top: 14px; }
            .product-grid { gap: 11px; }
            .product-image { height: 155px; }
            .product-body { padding: 12px; }
            .product-name { min-height: 0; font-size: 16px; }
            .product-price { font-size: 12px; }
            .store-grid { grid-template-columns: 1fr; }
            .about-grid { grid-template-columns: 1fr; gap: 25px; }
            .about-visual, .about-visual img { min-height: 260px; height: 260px; }
            .feature-list { gap: 12px; }
            .steps-grid { grid-template-columns: 1fr; gap: 24px; margin-top: 27px; }
            .faq-list { grid-template-columns: 1fr; }
            .cta-inner { align-items: start; flex-direction: column; padding: 27px 23px; }
            .cta-inner h2 { font-size: 24px; }
            .footer-grid { grid-template-columns: 1fr 1fr; gap: 25px 18px; }
            .footer-brand { grid-column: 1 / -1; }
            .footer-bottom { flex-direction: column; }
        }
    </style>
</head>

<body>

<header class="site-header">
    <div class="container navbar">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand-icon">🥐</span>
            <span>
                <span class="brand-name">Bakery Marketplace</span>
                <span class="brand-caption" style="display:block">Discover your daily delight</span>
            </span>
        </a>

        <nav class="nav-links" aria-label="Navigasi utama">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="#produk">Katalog</a>
            <a href="#toko">Toko Bakery</a>
            <a href="#tentang">Tentang Kami</a>
            <a href="#faq">FAQ</a>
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

<main>
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <span class="eyebrow">Sajian hangat, pilihan istimewa</span>

                <h1>
                    Temukan rasa
                    <em>favoritmu</em>,
                    mulai dari sini.
                </h1>

                <p class="hero-description">
                    Jelajahi pilihan roti, kue, dan pastry dari toko bakery.
                    Temukan produk favorit dan kenali toko pilihanmu dalam satu tempat.
                </p>

                <div class="hero-actions">
                    <a href="#produk" class="btn btn-primary">Jelajahi Produk <span style="margin-left:9px">→</span></a>
                    <a href="#toko" class="btn btn-outline">Temukan Toko</a>
                </div>

                <div class="hero-stats">
                    <div class="stat">
                        <strong>{{ number_format($totalMenu, 0, ',', '.') }}+</strong>
                        <span>Menu tersedia</span>
                    </div>
                    <div class="stat">
                        <strong>{{ number_format($totalToko, 0, ',', '.') }}+</strong>
                        <span>Toko terhubung</span>
                    </div>
                    <div class="stat">
                        <strong>1</strong>
                        <span>Tempat menemukan favorit</span>
                    </div>
                </div>
            </div>

            <div class="hero-visual">
                <img
                    class="hero-photo"
                    src="https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=1100&q=85"
                    alt="Aneka roti artisan yang baru dipanggang"
                >
                <div class="hero-photo-frame"></div>
                <div class="hero-note">
                    <strong>Temukan yang kamu suka.</strong>
                    <span>Beragam pilihan bakery dalam satu pengalaman berbelanja.</span>
                </div>
            </div>
        </div>
    </section>

    <section class="search-band" aria-label="Pencarian produk">
        <div class="container">
            <form class="search-form" action="{{ route('menus.index') }}" method="GET">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m16 16 4 4"></path>
                </svg>
                <input
                    type="search"
                    name="search"
                    placeholder="Cari roti, kue, pastry, atau nama toko..."
                    aria-label="Cari produk atau toko"
                >
                <button type="submit">Cari Sekarang</button>
            </form>
        </div>
    </section>

    <section class="section" id="produk">
        <div class="container">
            <div class="section-heading">
                <div>
                    <span class="section-kicker">Pilihan untukmu</span>
                    <h2 class="section-title">Produk pilihan</h2>
                    <p class="section-subtitle">
                        Temukan menu yang tersedia dari toko bakery yang terhubung dengan marketplace.
                    </p>
                </div>
                <a href="{{ route('menus.index') }}" class="text-link">Lihat katalog →</a>
            </div>

            <div class="product-grid">
                @forelse($menus as $menu)
                    <article class="product-card">
                        <div class="product-image">
                            @if($menu->foto)
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::url($menu->foto) }}"
                                    alt="{{ $menu->nama_menu }}"
                                    loading="lazy"
                                >
                            @else
                                <div class="product-placeholder" aria-label="Foto produk belum tersedia">🥐</div>
                            @endif
                        </div>

                        <div class="product-body">
                            <div class="product-store">{{ $menu->nama_toko }}</div>
                            <h3 class="product-name">{{ $menu->nama_menu }}</h3>
                            <div class="product-price">
                                Rp {{ number_format((float) $menu->harga, 0, ',', '.') }}
                            </div>
                            <div class="product-availability">● Tersedia</div>
                        </div>
                    </article>
                @empty
                    <div class="empty-state">
                        <div style="font-size:30px;margin-bottom:10px">🥖</div>
                        <strong>Produk sedang disiapkan</strong><br>
                        Belum ada produk Outlet yang tersedia untuk ditampilkan.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section stores-section" id="toko">
        <div class="container">
            <div class="section-heading">
                <div>
                    <span class="section-kicker">Kenali para mitra</span>
                    <h2 class="section-title">Temukan toko bakery</h2>
                    <p class="section-subtitle">
                        Lihat toko yang telah terhubung dan memiliki produk yang tersedia.
                    </p>
                </div>
                <a href="{{ route('stores.index') }}" class="text-link">Lihat semua toko →</a>
            </div>

            <div class="store-grid">
                @forelse($stores as $store)
                    <a
                        class="store-card"
                        href="{{ route('stores.show', $store->id) }}"
                    >
                        <span class="store-icon">🏡</span>
                        <span>
                            <h3>{{ $store->nama_toko }}</h3>
                            <p>{{ $store->kategori ?: 'Bakery' }} · {{ $store->alamat ?: 'Alamat belum tersedia' }}</p>
                            <span class="store-count">{{ $store->jumlah_menu }} menu tersedia →</span>
                        </span>
                    </a>
                @empty
                    <div class="empty-state">
                        Belum ada toko yang memiliki produk aktif dan terhubung.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section" id="tentang">
        <div class="container about-grid">
            <div class="about-visual">
                <img
                    src="https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=1000&q=85"
                    alt="Roti dan pastry yang disiapkan di bakery"
                    loading="lazy"
                >
            </div>

            <div class="about-copy">
                <span class="section-kicker">Tentang platform kami</span>
                <h2>Satu tempat untuk menemukan berbagai bakery.</h2>
                <p>
                    Bakery Marketplace merupakan platform yang membantu pelanggan
                    menjelajahi produk dan toko bakery dalam satu tempat. Pengunjung
                    dapat melihat katalog, mengenal toko, dan menemukan pilihan
                    produk sebelum melakukan pemesanan.
                </p>
                <div class="feature-list">
                    <div class="feature">
                        <span class="feature-icon">⌕</span>
                        <span>Pencarian produk dan toko</span>
                    </div>
                    <div class="feature">
                        <span class="feature-icon">♡</span>
                        <span>Beragam pilihan bakery</span>
                    </div>
                    <div class="feature">
                        <span class="feature-icon">▤</span>
                        <span>Informasi produk dan harga</span>
                    </div>
                    <div class="feature">
                        <span class="feature-icon">⌂</span>
                        <span>Informasi lokasi toko</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section steps-section" id="cara-belanja">
        <div class="container">
            <span class="section-kicker">Mudah untuk dimulai</span>
            <h2 class="section-title">Bagaimana cara berbelanja?</h2>
            <p class="section-subtitle">
                Mulai dari menjelajahi pilihan hingga menyiapkan pengambilan pesanan.
            </p>

            <div class="steps-grid">
                <div class="step">
                    <div class="step-number">01</div>
                    <h3>Jelajahi pilihan</h3>
                    <p>Lihat katalog produk dan temukan toko bakery yang menarik perhatianmu.</p>
                </div>

                <div class="step">
                    <div class="step-number">02</div>
                    <h3>Buat akun dan pesan</h3>
                    <p>Masuk atau daftar, pilih produk, lalu lengkapi informasi pemesanan.</p>
                </div>

                <div class="step">
                    <div class="step-number">03</div>
                    <h3>Siapkan pengambilan</h3>
                    <p>Periksa detail pesanan dan jadwal pengambilan yang kamu pilih.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="faq">
        <div class="container">
            <div class="section-heading">
                <div>
                    <span class="section-kicker">Pusat bantuan</span>
                    <h2 class="section-title">Pertanyaan yang sering diajukan</h2>
                    <p class="section-subtitle">Informasi singkat untuk membantu pengalaman berbelanja.</p>
                </div>
            </div>

            <div class="faq-list">
                <details class="faq-item">
                    <summary>Apakah katalog bisa dilihat tanpa membuat akun?</summary>
                    <p>Ya. Pengunjung dapat menjelajahi homepage, katalog, dan informasi toko tanpa login. Akun dibutuhkan ketika menggunakan fitur pemesanan.</p>
                </details>

                <details class="faq-item">
                    <summary>Bagaimana cara memesan produk?</summary>
                    <p>Buat akun atau masuk terlebih dahulu, pilih produk yang tersedia, tambahkan ke keranjang, kemudian lengkapi informasi checkout.</p>
                </details>

                <details class="faq-item">
                    <summary>Apakah semua produk bisa langsung dipesan?</summary>
                    <p>Produk yang ditampilkan sebagai tersedia mengikuti status produk dan ketersediaan Outlet pada sistem.</p>
                </details>

                <details class="faq-item">
                    <summary>Bagaimana cara mengetahui informasi toko?</summary>
                    <p>Informasi toko tersedia pada katalog dan halaman daftar toko. Informasi lebih lengkap dapat dilihat pada detail toko setelah fitur tersebut tersedia.</p>
                </details>

                <details class="faq-item">
                    <summary>Bagaimana cara mendaftar akun?</summary>
                    <p>Pilih tombol Daftar di bagian kanan atas website, isi formulir pendaftaran, kemudian ikuti proses verifikasi email.</p>
                </details>

                <details class="faq-item">
                    <summary>Bagaimana jika mengalami kendala pesanan?</summary>
                    <p>Periksa kembali informasi pesanan dan status yang tersedia pada akun. Informasi kontak bantuan akan ditambahkan pada bagian dukungan marketplace.</p>
                </details>
            </div>
        </div>
    </section>

    <section class="cta-band">
        <div class="container">
            <div class="cta-inner">
                <div>
                    <h2>Sudah menemukan yang kamu suka?</h2>
                    <p>Jelajahi pilihan bakery dan mulai temukan menu favoritmu.</p>
                </div>
                <a href="#produk" class="btn btn-primary">Lihat Produk</a>
            </div>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand-icon">🥐</span>
                    <span>
                        <span class="brand-name">Bakery Marketplace</span>
                        <span class="brand-caption" style="display:block;color:#c0ada0">Discover your daily delight</span>
                    </span>
                </a>
                <p>
                    Temukan pilihan produk dan toko bakery dalam satu platform.
                    Jelajahi, pilih, dan nikmati pengalaman berbelanja yang lebih mudah.
                </p>
            </div>

            <div class="footer-column">
                <h4>Jelajahi</h4>
                <a href="{{ route('home') }}">Beranda</a>
                <a href="#produk">Produk pilihan</a>
                <a href="#toko">Toko bakery</a>
                <a href="#tentang">Tentang kami</a>
            </div>

            <div class="footer-column">
                <h4>Bantuan</h4>
                <a href="#cara-belanja">Cara berbelanja</a>
                <a href="#faq">Pertanyaan umum</a>
                <a href="{{ route('login') }}">Masuk akun</a>
                @if(Route::has('register'))
                    <a href="{{ route('register') }}">Daftar akun</a>
                @endif
            </div>

            <div class="footer-column">
                <h4>Akun</h4>
                @auth
                    <a href="{{ url('/dashboard') }}">Dashboard</a>
                @else
                    <a href="{{ route('login') }}">Login</a>
                    @if(Route::has('register'))
                        <a href="{{ route('register') }}">Register</a>
                    @endif
                @endauth
            </div>
        </div>

        <div class="footer-bottom">
            <span>© {{ date('Y') }} Bakery Marketplace. All rights reserved.</span>
            <span>Dibuat dengan perhatian untuk pecinta bakery.</span>
        </div>
    </div>
</footer>

</body>
</html>