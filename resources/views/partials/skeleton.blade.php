{{-- Skeleton loading bersama untuk seluruh halaman --}}
<style>
    #sk-overlay{position:fixed;inset:0;z-index:9999;overflow:auto;background:#fff url('{{ asset('images/background.png') }}') center top / cover no-repeat fixed}
    #sk-overlay[hidden]{display:none}
    #sk-overlay *{box-sizing:border-box}
    .sk{background:linear-gradient(100deg,rgba(227,6,19,.06) 20%,rgba(227,6,19,.14) 40%,rgba(227,6,19,.06) 60%);background-size:220% 100%;animation:sk-shimmer 1.35s ease-in-out infinite;border-radius:10px}
    @keyframes sk-shimmer{to{background-position-x:-220%}}
    @media(prefers-reduced-motion:reduce){.sk{animation:none}}
    .sk-container{width:min(1320px,94%);margin:auto}
    .sk-glass{background:rgba(255,255,255,.72);border:1px solid rgba(255,255,255,.9);backdrop-filter:blur(18px);box-shadow:0 8px 30px rgba(227,6,19,.09);border-radius:25px}
    .sk-line{height:12px;margin-bottom:9px}
    .sk-line:last-child{margin-bottom:0}
    .sk-pill{height:38px;border-radius:31px}
    .sk-btn{height:40px;border-radius:13px;background:linear-gradient(100deg,rgba(227,6,19,.12) 20%,rgba(227,6,19,.3) 40%,rgba(227,6,19,.12) 60%);background-size:220% 100%;animation:sk-shimmer 1.35s ease-in-out infinite}
    .sk-navbar{background:rgba(255,255,255,.76);border-bottom:1px solid rgba(255,255,255,.8);padding:14px 0}
    .sk-navbar-inner{display:flex;align-items:center;justify-content:space-between;gap:20px}
    .sk-logo{width:120px;height:42px;border-radius:10px}
    .sk-nav-links{display:flex;gap:10px}
    .sk-nav-links .sk{width:72px;height:36px;border-radius:25px}
    .sk-search{width:min(350px,40%);height:43px;border-radius:30px}
    .sk-hero{min-height:285px;margin-top:18px;padding:35px 55px;display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:center}
    .sk-hero .sk-line{height:18px}
    .sk-hero .sk-title{height:42px;width:85%;margin-bottom:18px}
    .sk-hero-img{height:220px;border-radius:18px}
    .sk-section{margin-top:28px}
    .sk-section-head{display:flex;justify-content:space-between;margin-bottom:14px}
    .sk-section-head .sk{height:20px}
    .sk-section-head .sk:first-child{width:170px}
    .sk-section-head .sk:last-child{width:90px}
    .sk-categories{display:grid;grid-template-columns:repeat(10,1fr);gap:12px}
    .sk-category{height:84px;border-radius:16px;background:rgba(255,255,255,.68);border:1px solid #fff;padding:18px 10px;display:flex;flex-direction:column;align-items:center;gap:12px}
    .sk-category .sk{width:28px;height:28px;border-radius:50%}
    .sk-category .sk:last-child{width:70%;height:9px}
    .sk-grid6{display:grid;grid-template-columns:repeat(6,1fr);gap:14px}
    .sk-product{padding:12px;border-radius:18px;background:rgba(255,255,255,.8);border:1px solid #fff;box-shadow:0 8px 30px rgba(227,6,19,.09)}
    .sk-product-img{height:135px;border-radius:13px;margin-bottom:12px}
    .sk-product .sk-line:nth-of-type(1){height:11px;width:85%}
    .sk-product .sk-line:nth-of-type(2){height:9px;width:60%}
    .sk-product .sk-line:nth-of-type(3){height:11px;width:45%}
    .sk-product-bottom{display:flex;justify-content:space-between;gap:6px;margin-top:14px}
    .sk-product-bottom .sk{height:24px}
    .sk-product-bottom .sk:first-child{width:45%}
    .sk-product-bottom .sk:last-child{width:35%}
    .sk-show-grid{margin-top:16px;padding:24px;display:grid;grid-template-columns:1fr 1fr;gap:32px}
    .sk-show-img{height:384px;border-radius:12px}
    .sk-badge{width:110px;height:22px;border-radius:6px;margin-bottom:16px}
    .sk-title-lg{height:36px;width:70%;margin-bottom:14px}
    .sk-heading-sm{height:14px;width:110px;margin:26px 0 14px}
    .sk-sidebar{width:232px;padding:21px 13px;border:1px solid rgba(255,255,255,.88);border-radius:27px;background:rgba(255,255,255,.47);backdrop-filter:blur(22px);display:flex;flex-direction:column;gap:14px}
    .sk-sidebar .sk-logo{width:100%;height:40px;margin-bottom:24px}
    .sk-sidebar .sk-menu{height:40px;border-radius:12px}
    .sk-sidebar .sk-logout{margin-top:auto;height:46px;border-radius:15px}
    .sk-admin{display:grid;grid-template-columns:232px minmax(0,1fr);gap:30px;max-width:1900px;margin:auto;padding:14px}
    .sk-admin-main{width:100%;max-width:1200px;margin:auto;padding:0 20px}
    .sk-page-head{display:flex;justify-content:space-between;align-items:flex-start;gap:22px;padding-block:22px}
    .sk-page-head .sk-title{height:28px;width:190px;margin-bottom:10px}
    .sk-page-head .sk-sub{height:12px;width:280px}
    .sk-page-head .sk-btn{width:150px;flex:none}
    .sk-toolbar{display:grid;grid-template-columns:minmax(198px,1fr) 153px 162px 99px;gap:11px;margin-bottom:12px}
    .sk-toolbar .sk{height:38px;border-radius:31px}
    .sk-meta{height:12px;width:120px;margin-bottom:16px}
    .sk-admin-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:20px}
    .sk-admin-card{padding:15px 17px 16px;border:1px solid rgba(255,255,255,.92);border-radius:28px;background:rgba(255,255,255,.62);box-shadow:0 14px 28px rgba(90,45,66,.10)}
    .sk-admin-card .sk-img{height:169px;border-radius:12px;margin-bottom:14px}
    .sk-admin-card .sk-line:nth-of-type(1){height:14px;width:80%}
    .sk-admin-card .sk-line:nth-of-type(2){height:10px;width:90%}
    .sk-admin-actions{display:grid;grid-template-columns:65px 54px 54px;gap:13px;margin-top:20px}
    .sk-admin-actions .sk{height:54px;border-radius:15px}
    .sk-admin-actions .sk:first-child{height:36px;border-radius:25px;align-self:center}
    .sk-form-card{padding:24px 26px;border-radius:27px;background:rgba(255,255,255,.62);border:1px solid rgba(255,255,255,.92);box-shadow:0 14px 28px rgba(90,45,66,.10);display:grid;gap:16px}
    .sk-form-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:14px 16px}
    .sk-field{display:grid;gap:7px}
    .sk-field .sk{height:40px;border-radius:13px}
    .sk-field-label{height:11px;width:80px;border-radius:4px}
    .sk-textarea{height:110px!important;border-radius:13px}
    .sk-form-actions{display:flex;gap:16px;align-items:center}
    .sk-form-actions .sk:last-child{width:70px;height:20px;background:rgba(227,6,19,.08)}
    .sk-table-wrap{border-radius:31px;background:rgba(255,255,255,.62);border:1px solid rgba(255,255,255,.92);overflow:hidden}
    .sk-table-toolbar{display:grid;grid-template-columns:1fr auto;gap:16px;padding:20px 25px;border-bottom:1px solid rgba(255,255,255,.7)}
    .sk-table-toolbar .sk{height:38px;border-radius:31px}
    .sk-table-toolbar .sk:last-child{width:140px}
    .sk-table-row{padding:14px 25px;display:grid;grid-template-columns:1fr 140px 120px;gap:16px;align-items:center;border-bottom:1px solid rgba(255,255,255,.6)}
    .sk-table-row .sk{height:14px}
    .sk-table-row .sk:last-child{width:90px;justify-self:end;height:34px}
    .sk-guest{width:100%;max-width:420px;display:flex;flex-direction:column;align-items:center;gap:20px;margin:auto;padding:24px 16px;min-height:100vh}
    .sk-guest-card{width:100%;padding:30px 32px;border:1px solid rgba(255,255,255,.92);border-radius:27px;background:rgba(255,255,255,.55);box-shadow:0 18px 48px rgba(122,46,73,.10);display:grid;gap:20px}
    @media(max-width:1100px){.sk-categories{grid-template-columns:repeat(5,1fr)}.sk-grid6{grid-template-columns:repeat(4,1fr)}.sk-nav-links{display:none}}
    @media(max-width:1250px){.sk-admin{grid-template-columns:200px minmax(0,1fr);gap:16px}.sk-admin-grid{grid-template-columns:repeat(3,minmax(0,1fr))}.sk-toolbar{grid-template-columns:minmax(144px,1fr) 120px 128px 80px}}
    @media(max-width:900px){.sk-admin{grid-template-columns:1fr;padding:8px}.sk-sidebar{flex-direction:row;align-items:center;height:auto;border-radius:20px}.sk-sidebar .sk-logo{width:90px;height:30px;margin:0}.sk-sidebar .sk-menu{width:90px}.sk-sidebar .sk-logout{margin:0;width:90px;height:36px}.sk-toolbar{grid-template-columns:1fr 1fr;height:29px}.sk-toolbar .sk:first-child{grid-column:1/-1}}
    @media(max-width:700px){.sk-hero{grid-template-columns:1fr;padding:25px}.sk-hero-img{height:180px}.sk-categories{grid-template-columns:repeat(5,1fr);gap:7px}.sk-grid6{grid-template-columns:repeat(2,1fr)}.sk-show-grid{grid-template-columns:1fr}.sk-show-img{height:240px}.sk-search{order:3;flex-basis:100%;max-width:100%}}
    @media(max-width:560px){.sk-admin-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:5px}.sk-admin-card{padding:5px;border-radius:12px}.sk-admin-card .sk-img{height:74px}.sk-page-head{flex-direction:column;align-items:center;text-align:center}.sk-form-grid{grid-template-columns:1fr}.sk-table-row{grid-template-columns:1fr 60px 50px;padding:12px 14px}}
</style>

<div id="sk-overlay" hidden aria-busy="true" aria-label="Memuat halaman">
    <template id="sk-template">
        @include('partials.skeleton-content')
    </template>
</div>

<script>
(function () {
    const overlay = document.getElementById('sk-overlay');
    const template = document.getElementById('sk-template');
    if (!overlay || !template) return;

    const show = () => {
        if (!overlay.firstElementChild) {
            overlay.appendChild(template.content.cloneNode(true));
        }
        overlay.hidden = false;
        document.body.style.overflow = 'hidden';
    };
    const hide = () => {
        overlay.hidden = true;
        overlay.replaceChildren();
        document.body.style.overflow = '';
    };

    if (document.readyState !== 'complete') {
        show();
        window.addEventListener('load', hide, { once: true });
    }

    document.addEventListener('click', function (e) {
        const link = e.target.closest('a[href]');
        if (!link || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        if (link.target === '_blank' || link.hasAttribute('download')) return;
        const target = new URL(link.href, location.href);
        if (target.origin !== location.origin) return;
        if (target.pathname === location.pathname && target.search === location.search && target.hash) return;
        show();
    });

    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (form.tagName === 'FORM' && (!form.method || form.method.toLowerCase() === 'get')) {
            show();
        }
    });

    window.addEventListener('pageshow', hide);
})();
</script>
