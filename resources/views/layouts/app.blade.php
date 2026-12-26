<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Suntoyo') }} — Admin Dashboard</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root{--red:#E30613;--red-dark:#C10811;--ink:#17171d;--muted:#666875;--line:rgba(255,255,255,.88)}
        .layout *{box-sizing:border-box}
        body{margin:0;min-height:100vh;font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--ink);background:#fff url('{{ asset('images/background.png') }}') center top / cover no-repeat fixed;overflow-x:hidden}
        .layout{display:grid;grid-template-columns:232px minmax(0,1fr);gap:30px;max-width:1900px;margin:auto;padding:14px;min-height:100vh}
        .sidebar{position:sticky;top:14px;height:calc(100vh - 28px);min-height:620px;padding:21px 13px 16px;border:1px solid var(--line);border-radius:27px;background:rgba(255,255,255,.47);box-shadow:0 18px 48px rgba(122,46,73,.10),inset 0 1px 0 #fff;backdrop-filter:blur(22px);display:flex;flex-direction:column}
        .brand{display:flex;align-items:center;justify-content:center;padding:0 10px 34px}
        .brand img{display:block;height:40px;width:auto;object-fit:contain}
        .menu-label{font-size:11px;font-weight:750;color:#555761;padding:0 11px 14px}
        .nav{display:grid;gap:6px}
        .nav a{display:flex;align-items:center;gap:12px;padding:11px 14px;text-decoration:none;color:#17171d;border-radius:13px;font-size:14px;font-weight:550;transition:.2s}
        .nav svg{width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .nav a.active{color:white;background:linear-gradient(110deg,#f13a50,var(--red));box-shadow:0 8px 18px rgba(220,18,44,.2)}
        .nav a:not(.active):hover{background:rgba(255,255,255,.55)}
        .logout-form{margin-top:auto}
        .logout{width:100%;border:1px solid rgba(255,255,255,.9);background:rgba(255,255,255,.58);color:var(--red);border-radius:15px;padding:13px 21px;display:flex;align-items:center;gap:10px;font-size:14px;font-weight:750;cursor:pointer;box-shadow:0 8px 22px rgba(160,63,92,.09);transition:.2s}
        .logout:hover{background:#fff;transform:translateY(-2px)}
        .logout svg{width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:2.3;stroke-linecap:round;stroke-linejoin:round}
        main{min-width:0;padding:0;display:flex;flex-direction:column;align-items:center;width:100%}.main-wrapper{width:100%;max-width:1200px;padding:0 20px}
        .page-heading{display:flex;align-items:flex-start;justify-content:space-between;gap:20px;padding-bottom:40px}
        .page-heading h1{font-size:22px;line-height:1.1;letter-spacing:-1.2px;margin:0 0 5px;font-weight:850}
        .page-heading p{margin:0;color:#34343d;font-size:11px}
        .primary{border:0;border-radius:14px;padding:10px 18px;background:linear-gradient(110deg,#f13b50,var(--red-dark));color:white;font-size:12px;font-weight:750;box-shadow:0 10px 20px rgba(210,17,43,.16);cursor:pointer;white-space:nowrap;display:inline-block;text-decoration:none}
        .primary:hover{filter:brightness(1.04);transform:translateY(-1px)}
        .toolbar{display:grid;grid-template-columns:minmax(176px,1fr) 136px 144px 88px;gap:10px;margin-bottom:11px}
        .search,.select,.view-switch{height:34px;border:1px solid rgba(255,255,255,.92);background:rgba(255,255,255,.62);backdrop-filter:blur(18px);border-radius:28px;box-shadow:0 8px 20px rgba(111,55,77,.07);display:flex;align-items:center}
        .search{padding:0 14px;gap:10px;position:relative}
        .search svg{width:18px;height:18px;stroke:var(--red);fill:none;stroke-width:2.6;flex:none}
        .search input{border:0;outline:0;background:transparent;width:100%;font:inherit;font-size:11px;color:var(--ink);padding-right:22px}
        .search-clear{position:absolute;right:8px;top:50%;transform:translateY(-50%);width:19px;height:19px;border:0;background:transparent;cursor:pointer;color:var(--muted);display:none;align-items:center;justify-content:center;border-radius:50%;transition:.2s;font-size:13px;line-height:1}
        .search-clear:hover{background:rgba(0,0,0,.08);color:var(--ink)}
        .select{padding:0 12px;position:relative}
        .select select{appearance:none;border:0;outline:0;background:transparent;width:100%;font:inherit;font-size:11px;color:var(--ink);cursor:pointer}
        .select:after{content:"";position:absolute;right:12px;width:6px;height:6px;border-right:2px solid;border-bottom:2px solid;transform:rotate(45deg);pointer-events:none;top:12px}
        .view-switch{padding:2px;gap:2px;border-radius:13px}
        .view-switch button{border:0;background:transparent;border-radius:10px;flex:1;height:29px;cursor:pointer;color:#25252c}
        .view-switch button.selected{background:linear-gradient(120deg,#f13a50,var(--red));color:#fff}
        .view-switch svg{width:16px;height:16px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;vertical-align:middle}
        .toolbar-meta{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:14px;font-size:10px;color:var(--muted)}
        .toolbar-meta a{color:var(--red);font-weight:700}
        .product-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px}
        .product-card{min-width:0;padding:13px 15px 14px;border:1px solid rgba(255,255,255,.92);border-radius:25px;background:rgba(255,255,255,.62);box-shadow:0 12px 25px rgba(90,45,66,.10),inset 0 1px 0 #fff;backdrop-filter:blur(18px);transition:transform .2s,box-shadow .2s}
        .product-card:hover{transform:translateY(-3px);box-shadow:0 16px 30px rgba(90,45,66,.14)}
        .product-image{height:150px;display:flex;align-items:center;justify-content:center;overflow:hidden}
        .product-image img{width:100%;height:100%;object-fit:contain;mix-blend-mode:multiply}
        .product-image-placeholder{width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:rgba(227,6,19,.22);font-size:44px;font-weight:800}
        .product-info{padding:1px 4px 16px}
        .product-info h3{font-size:12px;line-height:1.3;margin:0 0 3px;font-weight:780;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .product-info p{font-size:10px;color:#555762;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .actions{display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;align-items:center;padding:0 4px}
        .actions form{display:flex;align-items:center}
        .toggle{width:58px;height:32px;border:0;border-radius:22px;background:#b9b9c2;padding:4px;cursor:pointer;justify-self:start;transition:.2s}
        .toggle span{display:block;width:24px;height:24px;border-radius:50%;background:#fff;box-shadow:0 1px 3px #0002;transition:.2s}
        .toggle.on{background:linear-gradient(110deg,#f13a50,var(--red))}
        .toggle.on span{transform:translateX(26px)}
        .action-btn{height:48px;width:48px;border:0;border-radius:13px;background:rgba(225,225,230,.55);display:grid;place-items:center;cursor:pointer;transition:.2s;text-decoration:none;color:var(--ink)}
        .action-btn:hover{background:#fff}
        .action-btn svg{width:25px;height:25px;fill:none;stroke:currentColor;stroke-width:2.1;stroke-linecap:round;stroke-linejoin:round}
        .action-btn.delete{color:var(--red);background:rgba(255,218,225,.78)}
        .action-btn.delete:hover{background:#ffd0d9}
        .product-list{grid-template-columns:1fr}
        .product-list .product-card{display:grid;grid-template-columns:150px minmax(180px,1fr) 220px;align-items:center;gap:18px}
        .product-list .product-image{height:100px}
        .product-list .product-info{padding:0}
        .product-list .actions{grid-template-columns:repeat(3,1fr)}
        .empty{display:none;grid-column:1/-1;text-align:center;color:var(--muted);padding:60px 20px}
        .empty-icon{font-size:64px;margin-bottom:16px;opacity:.3}
        .empty-text{font-size:18px;font-weight:600;margin-bottom:8px;color:var(--ink)}
        .empty-desc{font-size:14px;margin-bottom:24px}
        .empty-cta{display:inline-block;padding:12px 24px;background:linear-gradient(110deg,#f13b50,var(--red-dark));color:white;text-decoration:none;border-radius:14px;font-weight:600;transition:.2s}
        .empty-cta:hover{transform:translateY(-2px);filter:brightness(1.05)}
        .success-toast{margin-bottom:20px;padding:12px 18px;border-radius:14px;background:rgba(16,185,129,.12);border:1px solid rgba(16,185,129,.3);color:#065F46;font-size:14px;font-weight:600;backdrop-filter:blur(12px)}
        .pagination-wrap{margin-top:26px}
        .pagination-wrap .page-link{padding:8px 13px;border-radius:9px;background:rgba(255,255,255,.8);border:1px solid #f3dce0;font-size:12px;color:var(--ink);text-decoration:none}
        .pagination-wrap .active .page-link{background:var(--red);border-color:var(--red);color:#fff}
        @media(max-width:1250px){.layout{grid-template-columns:200px minmax(0,1fr);gap:16px}.product-grid{grid-template-columns:repeat(3,minmax(0,1fr))}.toolbar{grid-template-columns:minmax(144px,1fr) 120px 128px 80px}}
        @media(max-width:900px){body{background-attachment:scroll}.layout{grid-template-columns:1fr;padding:8px}.sidebar{position:relative;top:auto;height:auto;min-height:0;padding:14px 11px;border-radius:21px}.brand{padding:0 8px 16px}.brand img{height:35px}.menu-label{font-size:10px;padding:0 10px 11px}.nav{grid-template-columns:repeat(2,minmax(0,1fr));gap:5px}.nav a{padding:10px 11px;font-size:13px}.logout-form{margin-top:11px}.logout{padding:11px 16px;font-size:13px}main{padding:0}.page-heading{margin-bottom:16px}.page-heading h1{font-size:19px}.page-heading p{font-size:10px}.toolbar{grid-template-columns:1fr 1fr;height:32px}.search{grid-column:1/-1;font-size:10px}.product-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
        @media(max-width:560px){.page-heading{display:flex;flex-direction:column;align-items:center;text-align:center}.page-heading h1{font-size:18px}.page-heading p{font-size:10px}.primary{margin-top:10px;padding:8px 14px;font-size:11px}.toolbar{grid-template-columns:1fr 1fr;gap:6px;height:30px}.select{min-width:0;font-size:10px}.product-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:6px}.product-card{padding:6px;border-radius:13px}.product-image{height:80px}.product-info h3{font-size:10px}.product-info p{font-size:9px}.actions{gap:4px;padding:0}.toggle{width:35px;height:21px}.toggle span{width:14px;height:14px}.toggle.on span{transform:translateX(14px)}.action-btn{height:30px;width:30px}.action-btn svg{width:14px;height:14px}.product-list .product-card{grid-template-columns:64px 1fr}.product-list .actions{grid-column:1/-1}.view-switch{grid-column:1/-1;height:29px}.nav a{font-size:10px}}
        @media(max-width:400px){.product-grid{grid-template-columns:1fr!important}}
    </style>
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <a href="{{ route('dashboard') }}" class="brand">
            <img src="{{ asset('images/logo.png') }}" alt="Suntoyo Indonesia">
        </a>
        <div class="menu-label">MENU</div>
        <nav class="nav" aria-label="Menu utama">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard', 'admin.items.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><path d="m12 2 9 5-9 5-9-5 9-5Z"/><path d="M3 7v10l9 5 9-5V7M12 12v10"/></svg>
                Kelola Produk
            </a>
            <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                Kelola Kategori
            </a>
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="logout-form">
            @csrf
            <button class="logout" type="submit">
                <svg viewBox="0 0 24 24"><path d="M10 17l5-5-5-5m5 5H3"/><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
                Logout
            </button>
        </form>
    </aside>

    <main>
        <div class="main-wrapper">
            @isset($header)
                <div class="mb-6">{{ $header }}</div>
            @endisset

            @if (session('success'))
                <div class="success-toast" role="status">{{ session('success') }}</div>
            @endif

            {{ $slot }}
        </div>
    </main>
</div>
@stack('scripts')
</body>
</html>
