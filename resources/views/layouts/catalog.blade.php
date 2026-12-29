<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Katalog produk Suntoyo Indonesia — temukan berbagai item POS dengan mudah.">

    <title>{{ config('app.name', 'Suntoyo') }} Indonesia — Katalog Produk</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary: #E30613;
            --primary-dark: #C10811;
            --primary-light: #fff0f1;
            --text: #191919;
            --muted: #777;
            --glass: rgba(255,255,255,.72);
            --border: rgba(255,255,255,.9);
            --shadow: 0 8px 30px rgba(227,6,19,.09);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: #fff url('{{ asset('images/background.png') }}') center top / cover no-repeat fixed;
            color: var(--text);
            min-height: 100vh;
        }

        a { text-decoration: none; color: inherit; }
        button { font-family: inherit; cursor: pointer; border: none; }

        .container { width: min(1320px, 94%); margin: auto; }

        /* NAVBAR */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255,255,255,.76);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255,255,255,.8);
        }

        .nav-content {
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 23px;
            font-weight: 800;
            white-space: nowrap;
        }

        .logo img {
            display: block;
            height: 50px;
            width: auto;
            object-fit: contain;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-links a {
            padding: 11px 17px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 25px;
            transition: .2s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: white;
            background: linear-gradient(135deg, #ff4757, var(--primary));
        }

        /* DROPDOWN */
        .dropdown {
            position: relative;
        }

        .dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 11px 17px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 25px;
            transition: .2s;
            background: transparent;
            color: #333;
        }

        .dropdown-toggle:hover {
            color: white;
            background: linear-gradient(135deg, #ff4757, var(--primary));
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            margin-top: 8px;
            min-width: 200px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,.12);
            padding: 8px;
            display: none;
            z-index: 50;
        }

        .dropdown-menu a {
            display: block;
            padding: 10px 14px;
            font-size: 13px;
            color: var(--text);
            border-radius: 8px;
            transition: .2s;
        }

        .dropdown-menu a:hover {
            background: var(--primary-light);
            color: var(--primary);
        }

        .dropdown.active .dropdown-menu {
            display: block;
        }

        .search-box {
            flex: 1;
            max-width: 350px;
            height: 43px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 15px;
            background: rgba(255,255,255,.8);
            border: 1px solid #f3dce0;
            border-radius: 30px;
            box-shadow: inset 0 2px 8px rgba(0,0,0,.03);
        }

        .search-box button {
            background: transparent;
            color: var(--primary);
            display: flex;
            align-items: center;
            padding: 0;
        }

        .search-box input {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            font-family: inherit;
            font-size: 12px;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn {
            padding: 12px 21px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .btn-outline {
            color: var(--primary);
            background: white;
            border: 1px solid var(--primary);
        }

        .btn-primary {
            color: white;
            background: linear-gradient(135deg, #ff3547, var(--primary-dark));
            box-shadow: 0 5px 15px rgba(227,6,19,.2);
        }

        .btn:hover { transform: translateY(-2px); }

        /* GLASS */
        .glass {
            background: var(--glass);
            border: 1px solid var(--border);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            box-shadow: var(--shadow);
        }

        /* HERO */
        .hero {
            margin-top: 18px;
            min-height: 285px;
            border-radius: 25px;
            overflow: hidden;
            position: relative;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            padding: 35px 55px;
            background:
                radial-gradient(circle at 80% 20%, rgba(255,155,170,.45) 0, transparent 30%),
                linear-gradient(115deg, rgba(255,245,246,.7), rgba(255,220,226,.55));
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 450px;
            height: 450px;
            border-radius: 50%;
            background: rgba(255,255,255,.3);
            right: -100px;
            bottom: -280px;
        }

        .hero-content { position: relative; z-index: 2; }

        .promo-label {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 20px;
            background: white;
            color: var(--primary);
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .hero h1 {
            font-size: clamp(28px, 3vw, 40px);
            line-height: 1.2;
            max-width: 500px;
            font-weight: 800;
        }

        .hero h1 span { color: var(--primary); }

        .hero p {
            margin-top: 13px;
            color: #686868;
            font-size: 13px;
            line-height: 1.7;
            max-width: 420px;
        }

        .hero .btn { margin-top: 20px; }

        .hero-image {
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 2;
        }

        .hero-image img {
            width: 100%;
            max-width: 480px;
            height: 240px;
            object-fit: contain;
            filter: drop-shadow(0 15px 15px rgba(180,30,55,.15));
        }

        /* BENEFITS */
        .benefits {
            display: grid;
            grid-template-columns: repeat(4,1fr);
            margin-top: 15px;
            padding: 18px;
            border-radius: 18px;
        }

        .benefit {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 13px;
            border-right: 1px solid #f2e4e6;
        }

        .benefit:last-child { border: none; }
        .benefit i { font-size: 25px; color: var(--primary); }
        .benefit strong { display: block; font-size: 12px; }
        .benefit small { color: var(--muted); font-size: 10px; display: block; margin-top: 4px; }

        /* SECTION */
        .section { margin-top: 28px; }

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
        }

        .section-heading h2 { font-size: 19px; font-weight: 800; }
        .see-all { font-size: 12px; color: var(--primary); font-weight: 700; }

        /* CATEGORY */
        .categories {
            display: grid;
            grid-template-columns: repeat(10,1fr);
            gap: 12px;
        }

        .category {
            text-align: center;
            padding: 18px 8px;
            border-radius: 16px;
            transition: .25s;
            background: rgba(255,255,255,.68);
            border: 1px solid white;
            box-shadow: var(--shadow);
        }

        .category:hover,
        .category.active {
            transform: translateY(-4px);
            background: #fff0f2;
            border-color: #ffc5ce;
        }

        .category i { color: var(--primary); font-size: 24px; margin-bottom: 12px; }
        .category span { display: block; font-size: 10px; font-weight: 600; }

        /* FLASH SALE */
        .flash-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .timer {
            display: flex;
            gap: 5px;
            align-items: center;
            font-size: 11px;
            font-weight: 700;
        }

        .timer span {
            background: var(--primary);
            color: white;
            padding: 6px 9px;
            border-radius: 6px;
        }

        .flash-banner {
            border-radius: 18px;
            padding: 25px 30px;
            color: white;
            background: linear-gradient(135deg,#ff4757,#C10811);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            min-height: 140px;
        }

        .flash-banner h3 { font-size: 23px; font-weight: 800; }
        .flash-banner p { font-size: 14px; margin-top: 5px; }
        .flash-banner > i { font-size: 55px; opacity: .35; }

        .flash-banner a {
            background: white;
            color: var(--primary);
            width: fit-content;
            border-radius: 20px;
            padding: 9px 13px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* PRODUCT */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(6,1fr);
            gap: 14px;
        }

        .product-card {
            position: relative;
            padding: 12px;
            border-radius: 18px;
            background: rgba(255,255,255,.8);
            border: 1px solid white;
            box-shadow: var(--shadow);
            transition: .25s;
            overflow: hidden;
            display: block;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(227,6,19,.15);
        }

        .product-image {
            height: 135px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(145deg,#fff,#fff3f5);
            border-radius: 13px;
            overflow: hidden;
        }

        .product-image img {
            width: 90%;
            height: 90%;
            object-fit: contain;
            transition: .3s;
        }

        .product-image-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(227,6,19,.25);
            font-size: 44px;
            font-weight: 800;
        }

        .product-card:hover .product-image img { transform: scale(1.06); }

        .product-info { padding: 10px 2px 2px; }

        .product-info h3 {
            font-size: 11px;
            font-weight: 700;
            min-height: 28px;
        }

        .rating {
            font-size: 10px;
            color: #777;
            margin-top: 6px;
        }

        .rating i { color: var(--primary); }

        .price {
            color: var(--primary);
            font-size: 13px;
            font-weight: 800;
            margin-top: 9px;
        }

        .product-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 6px;
            margin-top: 10px;
        }

        .sold {
            font-size: 9px;
            color: var(--muted);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .detail-btn {
            background: var(--primary);
            color: white;
            padding: 8px 10px;
            border-radius: 9px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .empty-state {
            grid-column: 1 / -1;
            border-radius: 18px;
            padding: 45px 20px;
            text-align: center;
            color: var(--muted);
            font-size: 13px;
        }

        .pagination-wrap { margin-top: 28px; }
        .pagination-wrap .pagination { display: flex; gap: 6px; flex-wrap: wrap; }
        .pagination-wrap .page-link {
            padding: 8px 13px;
            border-radius: 9px;
            background: rgba(255,255,255,.8);
            border: 1px solid #f3dce0;
            font-size: 12px;
            color: var(--text);
        }
        .pagination-wrap .active .page-link {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        /* FOOTER */
        .footer {
            margin-top: 50px;
            padding: 40px 0;
            background: rgba(255,255,255,.8);
            border-top: 1px solid white;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 35px;
        }

        .footer h3 { font-size: 13px; margin-bottom: 15px; }
        .footer p, .footer a {
            font-size: 11px;
            color: var(--muted);
            line-height: 2.2;
            display: block;
        }
        .footer .logo { margin-bottom: 12px; }
        .footer .logo img { height: 54px; }
        .footer .logo + p { max-width: 280px; }

        /* RESPONSIVE */
        @media(max-width:1100px) {
            .categories { grid-template-columns: repeat(5,1fr); }
            .product-grid { grid-template-columns: repeat(4,1fr); }
            .nav-links { display: none; }
        }

        @media(max-width:700px) {
            .nav-content { flex-wrap: wrap; padding: 13px 0; }
            .logo img { height: 40px; }
            body { background-attachment: scroll; }
            .footer .logo img { height: 46px; }
            .search-box { order: 3; max-width: 100%; flex-basis: 100%; }
            .nav-actions .btn { padding: 9px 12px; }

            .hero {
                grid-template-columns: 1fr;
                padding: 25px;
                text-align: center;
            }
            .hero-content { display: flex; flex-direction: column; align-items: center; }
            .hero-image img { height: 180px; }

            .benefits { grid-template-columns: repeat(2,1fr); gap: 20px; }
            .benefit { justify-content: flex-start; border: none; }

            .categories { grid-template-columns: repeat(5,1fr); gap: 7px; }
            .category { padding: 13px 3px; }
            .category span { font-size: 9px; }

            .flash-banner { flex-wrap: wrap; padding: 20px; }
            .flash-banner > i { display: none; }

            .product-grid { grid-template-columns: repeat(2,1fr); gap: 10px; }
            .product-image { height: 125px; }
            .section-heading h2 { font-size: 16px; }
            .footer-grid { grid-template-columns: repeat(2,1fr); }
        }
    </style>
</head>
<body>
@include('partials.skeleton')

<!-- NAVBAR -->
<header class="navbar">
    <div class="container nav-content">
        <a href="{{ route('catalog.index') }}" class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="Suntoyo Indonesia">
        </a>

        <nav class="nav-links">
            <a href="{{ route('catalog.index') }}" class="{{ request()->routeIs('catalog.index') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('catalog.index') }}#produk">Produk</a>
            <div class="dropdown">
                <button class="dropdown-toggle">
                    Kategori <i class="fa-solid fa-chevron-down"></i>
                </button>
                <div class="dropdown-menu">
                    <a href="{{ route('catalog.index') }}">Semua Kategori</a>
                    @foreach ($categories as $category)
                        <a href="{{ route('catalog.index', ['category' => $category->id]) }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </nav>

        <form method="GET" action="{{ route('catalog.index') }}" class="search-box" role="search">
            @if (request()->filled('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            <button type="submit" aria-label="Cari produk"><i class="fa-solid fa-magnifying-glass"></i></button>
            <input type="search" id="searchInput" name="search" value="{{ request('search') }}"
                placeholder="Cari produk berdasarkan nama...">
        </form>
    </div>
</header>

<main class="container">
    @yield('content')
</main>

<!-- FOOTER -->
<footer class="footer" id="footer">
    <div class="container footer-grid">
        <div>
            <a href="{{ route('catalog.index') }}" class="logo">
                <img src="{{ asset('images/logo.png') }}" alt="Suntoyo Indonesia">
            </a>
            <p>
                Platform katalog item Point Of Sales untuk menemukan
                berbagai produk berkualitas dengan pengalaman yang
                mudah, aman, dan nyaman.
            </p>
        </div>

        <div>
            <h3>Kontak</h3>
            <p>Jl. Teuku Umar, Komplek Asean No. 6, Pelita, Batam, Kepulauan Riau</p>
            <p>No HP: 0811 771 786</p>
            <p>Email: suntoyoid@yahoo.com</p>
        </div>
    </div>
</footer>

<script>
    // Toggle dropdown kategori saat ditekan
    document.addEventListener('click', function(e) {
        const dropdown = e.target.closest('.dropdown');
        if (!dropdown) return;

        const isOpen = dropdown.classList.contains('active');
        const allDropdowns = document.querySelectorAll('.dropdown');

        // Tutup dropdown lain
        allDropdowns.forEach(d => d.classList.remove('active'));

        // Buka/toggle dropdown yang diklik
        if (!isOpen) {
            dropdown.classList.add('active');
        }
    });

    // Tutup dropdown saat klik di luar area dropdown
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.dropdown')) {
            document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('active'));
        }
    });
</script>

@stack('scripts')
</body>
</html>
