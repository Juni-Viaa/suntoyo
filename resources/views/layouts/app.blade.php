<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Suntoyo') }} — Admin Dashboard</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <script src="https://cdn.tiny.cloud/1/ihq1lmzs0fle99t5oa92322p45od1vaiwsec9sb53x6cinn8/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/notyf@3.10.0/notyf.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3.10.0/notyf.min.css">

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
        .nav a{display:flex;align-items:center;gap:11px;padding:10px 13px;text-decoration:none;color:#17171d;border-radius:12px;font-size:13px;font-weight:490;transition:.2s}
        .nav svg{width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
        .nav a.active{color:white;background:linear-gradient(110deg,#f13a50,var(--red));box-shadow:0 8px 18px rgba(220,18,44,.2)}
        .nav a:not(.active):hover{background:rgba(255,255,255,.55)}
        .logout-form{margin-top:auto}
        .logout{width:100%;border:1px solid rgba(255,255,255,.9);background:rgba(255,255,255,.58);color:var(--red);border-radius:15px;padding:13px 21px;display:flex;align-items:center;gap:10px;font-size:14px;font-weight:750;cursor:pointer;box-shadow:0 8px 22px rgba(160,63,92,.09);transition:.2s}
        .logout:hover{background:#fff;transform:translateY(-2px)}
        .logout svg{width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:2.3;stroke-linecap:round;stroke-linejoin:round}
        main{min-width:0;padding:0;display:flex;flex-direction:column;align-items:center;width:100%}.main-wrapper{width:100%;max-width:1200px;padding:0 20px}
        .page-heading{display:flex;align-items:flex-start;justify-content:space-between;gap:22px;padding-block:22px}
        .page-heading h1{font-size:25px;line-height:1.1;letter-spacing:-1.2px;margin:0 0 6px;font-weight:850}
        .page-heading p{margin:0;color:#34343d;font-size:12px}
        .primary{border:0;border-radius:16px;padding:11px 20px;background:linear-gradient(110deg,#f13b50,var(--red-dark));color:white;font-size:13px;font-weight:750;box-shadow:0 11px 22px rgba(210,17,43,.16);cursor:pointer;white-space:nowrap;display:inline-block;text-decoration:none}
        .primary:hover{filter:brightness(1.04);transform:translateY(-1px)}
        .toolbar{display:grid;grid-template-columns:minmax(198px,1fr) 153px 162px 99px;gap:11px;margin-bottom:12px}
        .search,.select,.view-switch{height:38px;border:1px solid rgba(255,255,255,.92);background:rgba(255,255,255,.62);backdrop-filter:blur(18px);border-radius:31px;box-shadow:0 9px 22px rgba(111,55,77,.07);display:flex;align-items:center}
        .search{padding:0 16px;gap:11px;position:relative}
        .search svg{width:20px;height:20px;stroke:var(--red);fill:none;stroke-width:2.6;flex:none}
        .search input{border:0;outline:0;background:transparent;width:100%;font:inherit;font-size:12px;color:var(--ink);padding-right:25px}
        .search-clear{position:absolute;right:9px;top:50%;transform:translateY(-50%);width:21px;height:21px;border:0;background:transparent;cursor:pointer;color:var(--muted);display:none;align-items:center;justify-content:center;border-radius:50%;transition:.2s;font-size:14px;line-height:1}
        .search-clear:hover{background:rgba(0,0,0,.08);color:var(--ink)}
        .select{padding:0 14px;position:relative}
        .select select{appearance:none;border:0;outline:0;background:transparent;width:100%;font:inherit;font-size:12px;color:var(--ink);cursor:pointer}
        .select:after{content:"";position:absolute;right:14px;width:7px;height:7px;border-right:2px solid;border-bottom:2px solid;transform:rotate(45deg);pointer-events:none;top:14px}
        .view-switch{padding:2px;gap:2px;border-radius:15px;display:flex;align-items:center;justify-content:center}
        .view-switch button{border:0;background:transparent;border-radius:11px;flex:1;height:33px;cursor:pointer;color:#25252c;display:flex;align-items:center;justify-content:center}
        .view-switch button.selected{background:linear-gradient(120deg,#f13a50,var(--red));color:#fff}
        .view-switch svg{width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;vertical-align:middle}
        .toolbar-meta{display:flex;align-items:center;justify-content:space-between;gap:11px;margin-bottom:16px;font-size:11px;color:var(--muted)}
        .toolbar-meta a{color:var(--red);font-weight:700}
        .product-grid{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:20px}
        .product-card{min-width:0;padding:15px 17px 16px;border:1px solid rgba(255,255,255,.92);border-radius:28px;background:rgba(255,255,255,.62);box-shadow:0 14px 28px rgba(90,45,66,.10),inset 0 1px 0 #fff;backdrop-filter:blur(18px);transition:transform .2s,box-shadow .2s}
        .product-card:hover{transform:translateY(-3px);box-shadow:0 18px 34px rgba(90,45,66,.14)}
        .product-image{height:120px;display:flex;align-items:center;justify-content:center;overflow:hidden}
        .product-image img{max-width:100%;max-height:100%;object-fit:contain;mix-blend-mode:multiply}
        .product-image-placeholder{width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:rgba(227,6,19,.22);font-size:40px;font-weight:800}
        .product-info{padding:1px 4px 18px}
        .product-info h3{font-size:14px;line-height:1.3;margin:0 0 3px;font-weight:780;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .product-info p{font-size:11px;color:#555762;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .actions{display:grid;grid-template-columns:1fr 1fr 1fr;gap:13px;align-items:center;padding:0 4px}
        .actions form{display:flex;align-items:center}
        .toggle{width:100%;height:28px;border:0;border-radius:25px;background:#b9b9c2;padding:2px;cursor:pointer;justify-self:start;transition:.2s;max-width:50px}
        .toggle span{display:block;width:20px;height:20px;border-radius:50%;background:#fff;box-shadow:0 1px 3px #0002;transition:.2s}
        .toggle.on{background:linear-gradient(110deg,#f13a50,var(--red))}
        .toggle.on span{transform:translateX(calc(100% - 2px))}
        .action-btn{height:100%;width:100%;border:0;border-radius:12px;background:rgba(225,225,230,.55);display:grid;place-items:center;cursor:pointer;transition:.2s;text-decoration:none;color:var(--ink);aspect-ratio:1;max-height:40px;max-width:40px}
        .action-btn:hover{background:#fff}
        .action-btn svg{width:50%;height:50%;fill:none;stroke:currentColor;stroke-width:2.1;stroke-linecap:round;stroke-linejoin:round}
        .action-btn.delete{color:var(--red);background:rgba(255,218,225,.78)}
        .action-btn.delete:hover{background:#ffd0d9}
        .product-list{grid-template-columns:1fr}
        .product-list .product-card{display:grid;grid-template-columns:169px minmax(203px,1fr) 248px;align-items:center;gap:20px}
        .product-list .product-image{height:113px}
        .product-list .product-info{padding:0}
        .product-list .actions{grid-template-columns:repeat(3,1fr)}
        .empty{display:none;grid-column:1/-1;text-align:center;color:var(--muted);padding:68px 22px}
        .empty-icon{font-size:72px;margin-bottom:18px;opacity:.3}
        .empty-text{font-size:20px;font-weight:600;margin-bottom:9px;color:var(--ink)}
        .empty-desc{font-size:16px;margin-bottom:27px}
        .empty-cta{display:inline-block;padding:14px 27px;background:linear-gradient(110deg,#f13b50,var(--red-dark));color:white;text-decoration:none;border-radius:16px;font-weight:600;transition:.2s}
        .empty-cta:hover{transform:translateY(-2px);filter:brightness(1.05)}
        .success-toast{margin-bottom:22px;padding:14px 20px;border-radius:16px;background:rgba(16,185,129,.12);border:1px solid rgba(16,185,129,.3);color:#065F46;font-size:16px;font-weight:600;backdrop-filter:blur(12px)}
        .pagination-wrap{margin-top:29px;display:flex;justify-content:flex-end;width:100%}
        .pagination-wrap .pagination{display:flex;gap:6px;flex-wrap:wrap;justify-content:flex-end}
        .pagination-wrap .page-link{padding:9px 15px;border-radius:10px;background:rgba(255,255,255,.8);border:1px solid #f3dce0;font-size:13px;color:var(--ink);text-decoration:none}
        .pagination-wrap .active .page-link{background:var(--red);border-color:var(--red);color:#fff}
        .mobile-header{display:none;align-items:center;justify-content:space-between;gap:11px;padding:10px 0;grid-column:1/-1}
        .mobile-header-left{display:flex;align-items:center;gap:11px}
        .hamburger{border:1px solid var(--line);background:rgba(255,255,255,.62);backdrop-filter:blur(18px);border-radius:12px;width:40px;height:40px;display:grid;place-items:center;cursor:pointer;flex:none;transition:.2s}
        .hamburger:hover{background:#fff}
        .hamburger svg{width:20px;height:20px;stroke:var(--ink);fill:none;stroke-width:2.3;stroke-linecap:round}
        .mobile-logo{display:flex;align-items:center}
        .mobile-logo img{height:32px;width:auto;object-fit:contain}
        .sidebar-backdrop{display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:40;opacity:0;transition:opacity .25s}
        @media(max-width:1250px){.layout{grid-template-columns:200px minmax(0,1fr);gap:16px}.product-grid{grid-template-columns:repeat(4,minmax(0,1fr))}.toolbar{grid-template-columns:minmax(144px,1fr) 120px 128px 80px}}
        @media(max-width:900px){
            body{background-attachment:scroll}
            .layout{grid-template-columns:1fr;padding:8px;gap:0}
            .mobile-header{display:flex}
            .sidebar{position:fixed;top:0;left:0;bottom:0;width:250px;max-width:82vw;height:100%;min-height:0;padding:21px 15px;border-radius:0 27px 27px 0;z-index:50;transform:translateX(-105%);transition:transform .3s ease;overflow-y:auto}
            .sidebar.open{transform:translateX(0)}
            .sidebar-backdrop.show{display:block;opacity:1}
            .brand{justify-content:flex-start;padding:0 6px 20px}
            .brand img{height:30px}
            .menu-label{font-size:11px;padding:0 9px 10px}
            .nav{grid-template-columns:1fr;gap:6px}
            .nav a{padding:12px 13px;font-size:13px}
            .logout-form{margin-top:20px; margin-bottom:auto}
            .logout{padding:12px 18px;font-size:13px}
            main{padding:0}
            .page-heading{margin-bottom:15px;padding-block:12px}
            .page-heading h1{font-size:18px}.page-heading p{font-size:9px}
            .toolbar{grid-template-columns:1fr 1fr;height:29px}.search{grid-column:1/-1;font-size:9px}
            .mobile-header-right{display:flex;align-items:center;gap:3px}
            .mobile-header-right i.fa-solid{font-size:12px;cursor:pointer}
            .search-input{width:100%;padding-right:25px;font-size:12px;background:rgba(255,255,255,.62);border:1px solid rgba(255,255,255,.92);border-radius:31px;box-shadow:0 9px 22px rgba(111,55,77,.07);color:var(--ink);cursor:pointer}
            .product-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
        }
        @media(max-width:560px){.page-heading{display:flex;flex-direction:column;align-items:center;text-align:center}.page-heading h1{font-size:17px}.page-heading p{font-size:9px}.primary{margin-top:9px;padding:7px 13px;font-size:10px}.toolbar{grid-template-columns:1fr 1fr;gap:5px;height:27px}.select{min-width:0;font-size:9px}.product-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:5px}.product-card{padding:5px;border-radius:12px}.product-image{height:70px}.product-image-placeholder{font-size:24px}.product-info h3{font-size:9px}.product-info p{font-size:8px}.actions{gap:3px;padding:0}.toggle{width:100%;max-width:32px;height:19px}.toggle span{width:13px;height:13px}.toggle.on span{transform:translateX(calc(100% - 2px))}.action-btn{height:100%;width:100%;max-height:27px;max-width:27px}.action-btn svg{width:50%;height:50%}.product-list .product-card{grid-template-columns:59px 1fr}.product-list .actions{grid-column:1/-1}.view-switch{grid-column:1/-1;height:26px}.nav a{font-size:9px}}
        @media(max-width:400px){.product-grid{grid-template-columns:1fr!important}}
    </style>
</head>
<body>
<div class="layout">
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <header class="mobile-header">
        <div class="mobile-header-left">
            <button type="button" class="hamburger" id="hamburgerBtn" aria-label="Buka menu" aria-expanded="false" aria-controls="sidebar">
                <svg viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
            <a href="{{ route('dashboard') }}" class="mobile-logo">
                <img src="{{ asset('images/logo.png') }}" alt="Suntoyo Indonesia">
            </a>
        </div>
        <div class="mobile-header-right">
            <a href="{{ route('admin.items.create') }}" class="add-btn-mobile" aria-label="Tambah Produk">
                <i class="fa-solid fa-plus"></i>
            </a>
            <input type="search" id="searchInputMobile" placeholder="Cari produk..." class="search-input-mobile">
        </div>
    </header>

    <aside class="sidebar" id="sidebar">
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
                <div class="py-3">{{ $header }}</div>
            @endisset



            {{ $slot }}
        </div>
    </main>
</div>
@stack('scripts')
<script>
(function() {
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const hamburger = document.getElementById('hamburgerBtn');

    function toggle(open) {
        const isOpen = open ?? !sidebar.classList.contains('open');
        sidebar.classList.toggle('open', isOpen);
        backdrop.classList.toggle('show', isOpen);
        hamburger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    }

    hamburger.addEventListener('click', () => toggle());
    backdrop.addEventListener('click', () => toggle(false));
    sidebar.querySelectorAll('a').forEach(a => a.addEventListener('click', () => toggle(false)));
    document.addEventListener('keydown', e => { if (e.key === 'Escape') toggle(false); });
})();

const notyf = new Notyf({
    duration: 3000,
    position: { x: 'right', y: 'bottom' },
    types: [
        { type: 'success', background: '#10B981', icon: false },
        { type: 'error', background: '#EF4444', icon: false }
    ]
});
@if(session('success'))
notyf.success('{{ session('success') }}');
@endif
@if(session('error'))
notyf.error('{{ session('error') }}');
@endif
</script>
</body>
</html>
