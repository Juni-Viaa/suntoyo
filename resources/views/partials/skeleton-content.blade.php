@php
    $skAdmin = request()->routeIs('dashboard', 'admin.*', 'profile.*');
    $skGuest = request()->routeIs('login', 'register', 'password.*', 'verification.*');
@endphp

@if ($skGuest)
    <div class="sk-guest">
        <div class="sk sk-logo sk-guest-logo" style="height:52px;width:120px"></div>
        <div class="sk-guest-card">
            <div class="sk" style="height:24px;width:60%;margin:0 auto 8px"></div>
            <div class="sk sk-line" style="width:80%;margin:0 auto 12px"></div>
            <div class="sk-field"><div class="sk sk-field-label"></div><div class="sk"></div></div>
            <div class="sk-field"><div class="sk sk-field-label"></div><div class="sk"></div></div>
            <div class="sk sk-btn" style="height:44px"></div>
        </div>
    </div>
@elseif ($skAdmin)
    <div class="sk-admin">
        <aside class="sk-sidebar">
            <div class="sk sk-logo"></div>
            <div class="sk sk-menu"></div>
            <div class="sk sk-menu"></div>
            <div class="sk sk-logout"></div>
        </aside>
        <main class="sk-admin-main">
            <div class="sk-page-head">
                <div>
                    <div class="sk sk-title"></div>
                    <div class="sk sk-sub"></div>
                </div>
                <div class="sk sk-btn"></div>
            </div>

            @if (request()->routeIs('admin.items.create', 'admin.items.edit'))
                <div class="sk-form-card">
                    <div class="sk-form-grid">
                        @for ($i = 0; $i < 4; $i++)
                            <div class="sk-field"><div class="sk sk-field-label"></div><div class="sk"></div></div>
                        @endfor
                    </div>
                    <div class="sk-field"><div class="sk sk-field-label"></div><div class="sk sk-textarea"></div></div>
                    <div class="sk-field"><div class="sk sk-field-label"></div><div class="sk sk-textarea" style="height:150px!important"></div></div>
                    <div class="sk-form-grid">
                        <div class="sk-field"><div class="sk sk-field-label"></div><div class="sk" style="height:96px"></div></div>
                        <div class="sk-field"><div class="sk sk-field-label"></div><div class="sk"></div></div>
                    </div>
                    <div class="sk-form-actions"><div class="sk sk-btn" style="width:110px"></div><div class="sk"></div></div>
                </div>
            @elseif (request()->routeIs('admin.categories.create', 'admin.categories.edit'))
                <div class="sk-form-card">
                    <div class="sk-field"><div class="sk sk-field-label"></div><div class="sk"></div></div>
                    <div class="sk-form-actions"><div class="sk sk-btn" style="width:110px"></div><div class="sk"></div></div>
                </div>
            @elseif (request()->routeIs('admin.categories.index'))
                <div class="sk-table-wrap">
                    <div class="sk-table-toolbar"><div class="sk"></div><div class="sk"></div></div>
                    @for ($i = 0; $i < 7; $i++)
                        <div class="sk-table-row"><div class="sk"></div><div class="sk" style="width:40px"></div><div class="sk"></div></div>
                    @endfor
                </div>
            @else
                <div class="sk-toolbar">
                    <div class="sk"></div><div class="sk"></div><div class="sk"></div><div class="sk"></div>
                </div>
                <div class="sk sk-meta"></div>
                <div class="sk-admin-grid">
                    @for ($i = 0; $i < 8; $i++)
                        <div class="sk-admin-card">
                            <div class="sk sk-img"></div>
                            <div class="sk sk-line"></div>
                            <div class="sk sk-line"></div>
                            <div class="sk-admin-actions"><div class="sk"></div><div class="sk"></div><div class="sk"></div></div>
                        </div>
                    @endfor
                </div>
            @endif
        </main>
    </div>
@else
    <header class="sk-navbar">
        <div class="sk-container sk-navbar-inner">
            <div class="sk sk-logo"></div>
            <div class="sk-nav-links"><div class="sk"></div><div class="sk"></div><div class="sk"></div></div>
            <div class="sk sk-search"></div>
        </div>
    </header>
    <div class="sk-container">
        @if (request()->routeIs('catalog.show'))
            <div class="sk sk-pill" style="width:150px;margin-top:16px"></div>
            <div class="sk sk-glass sk-show-grid">
                <div class="sk sk-show-img"></div>
                <div>
                    <div class="sk sk-badge"></div>
                    <div class="sk sk-title-lg"></div>
                    <div class="sk sk-line" style="width:50%"></div>
                    <div class="sk sk-heading-sm"></div>
                    <div class="sk sk-line" style="width:95%"></div>
                    <div class="sk sk-line" style="width:80%"></div>
                    <div class="sk sk-heading-sm"></div>
                    @for ($i = 0; $i < 4; $i++)
                        <div class="sk sk-line" style="width:{{ [85, 70, 90, 60][$i] }}%"></div>
                    @endfor
                </div>
            </div>
        @else
            <section class="sk sk-glass sk-hero">
                <div>
                    <div class="sk sk-pill" style="width:140px;margin-bottom:18px"></div>
                    <div class="sk sk-title"></div>
                    <div class="sk sk-title" style="width:60%"></div>
                    <div class="sk sk-line" style="width:85%;margin-top:16px"></div>
                    <div class="sk sk-line" style="width:70%"></div>
                    <div class="sk sk-btn" style="width:150px;margin-top:20px"></div>
                </div>
                <div class="sk sk-hero-img"></div>
            </section>

            <section class="sk-section">
                <div class="sk-section-head"><div class="sk"></div><div class="sk"></div></div>
                <div class="sk-categories">
                    @for ($i = 0; $i < 8; $i++)
                        <div class="sk-category"><div class="sk"></div><div class="sk"></div></div>
                    @endfor
                </div>
            </section>

            <section class="sk-section">
                <div class="sk-section-head"><div class="sk"></div><div class="sk"></div></div>
                <div class="sk-grid6">
                    @for ($i = 0; $i < 6; $i++)
                        <div class="sk-product">
                            <div class="sk sk-product-img"></div>
                            <div class="sk sk-line"></div>
                            <div class="sk sk-line"></div>
                            <div class="sk sk-line"></div>
                            <div class="sk-product-bottom"><div class="sk"></div><div class="sk"></div></div>
                        </div>
                    @endfor
                </div>
            </section>
        @endif
    </div>
@endif
