@extends('layouts.catalog')

@section('content')
    @php
        $icons = [
            'Elektronik' => 'fa-tv',
            'Komputer' => 'fa-desktop',
            'Gadget' => 'fa-mobile-screen',
            'Audio' => 'fa-headphones',
            'Fashion' => 'fa-shirt',
            'Kecantikan' => 'fa-spray-can-sparkles',
            'Rumah Tangga' => 'fa-house',
            'Peralatan Rumah' => 'fa-house',
            'Aksesoris' => 'fa-gem',
            'Olahraga' => 'fa-basketball',
            'Otomotif' => 'fa-car',
        ];
        $hasFilter = request()->filled('search') || request()->filled('category');
    @endphp

    <!-- HERO -->
    <section class="hero glass">
        <div class="hero-content">
            <div class="promo-label">
                <i class="fa-solid fa-gift"></i> Katalog Suntoyo
            </div>

            <h1>
                Temukan Item POS Lebih Mudah
                di <span>Suntoyo Indonesia</span>
            </h1>

            <p>
                Jelajahi berbagai produk pilihan lengkap dengan merek, tipe,
                dan spesifikasi untuk kebutuhan Anda.
            </p>

            <a href="#produk" class="btn btn-primary">
                Mulai Jelajahi <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="hero-image">
            <img src="https://images.unsplash.com/photo-1498049794561-7780e7231661?w=900"
                 alt="Produk elektronik dan gadget">
        </div>
    </section>

    <!-- BENEFITS -->
    <section class="benefits glass">
        <div class="benefit">
            <i class="fa-solid fa-boxes-stacked"></i>
            <div>
                <strong>Katalog Lengkap</strong>
                <small>Item aktif selalu diperbarui</small>
            </div>
        </div>

        <div class="benefit">
            <i class="fa-solid fa-magnifying-glass"></i>
            <div>
                <strong>Pencarian Cepat</strong>
                <small>Cari dan filter berdasarkan kategori</small>
            </div>
        </div>

        <div class="benefit">
            <i class="fa-solid fa-circle-info"></i>
            <div>
                <strong>Detail Jelas</strong>
                <small>Merek, tipe, dan spesifikasi</small>
            </div>
        </div>

        <div class="benefit">
            <i class="fa-solid fa-shield-halved"></i>
            <div>
                <strong>Akses Terbuka</strong>
                <small>Lihat katalog tanpa login</small>
            </div>
        </div>
    </section>

    <!-- CATEGORY -->
    <section class="section" id="kategori">
        <div class="section-heading">
            <h2>Kategori Populer</h2>
            @if ($hasFilter)
                <a href="{{ route('catalog.index') }}" class="see-all">Clear Filter →</a>
            @else
                <a href="#produk" class="see-all">Lihat Produk →</a>
            @endif
        </div>

        <div class="categories">
            <a href="{{ route('catalog.index', array_filter(['search' => request('search')])) }}"
               class="category {{ ! request()->filled('category') ? 'active' : '' }}">
                <i class="fa-solid fa-layer-group"></i>
                <span>Semua</span>
            </a>

            @foreach ($categories as $category)
                <a href="{{ route('catalog.index', array_filter(['search' => request('search'), 'category' => $category->id])) }}"
                   class="category {{ (string) request('category') === (string) $category->id ? 'active' : '' }}">
                    <i class="fa-solid {{ $icons[$category->name] ?? 'fa-tag' }}"></i>
                    <span>{{ $category->name }}</span>
                </a>
            @endforeach
        </div>
    </section>

    <!-- PROMO -->
    <section class="section" id="promo">
        <div class="flash-header">
            <h2><i class="fa-solid fa-bolt"></i> Katalog Pilihan Hari Ini</h2>

            <div class="timer">
                Pembaruan katalog dalam
                <span id="hours">06</span> :
                <span id="minutes">14</span> :
                <span id="seconds">27</span>
            </div>
        </div>

        <div class="flash-banner">
            <div>
                <h3>Suntoyo Indonesia</h3>
                <p>Temukan item POS terbaik dari berbagai kategori dalam satu katalog.</p>
            </div>

            <i class="fa-solid fa-tags"></i>

            <a href="#produk">Lihat Produk →</a>
        </div>
    </section>

    <!-- PRODUCT -->
    <section class="section" id="produk">
        <div class="section-heading">
            <h2>Produk Pilihan</h2>
            <span class="see-all">{{ $items->total() }} item ditemukan</span>
        </div>

        <div class="product-grid" id="productGrid">
            @forelse ($items as $item)
                <a href="{{ route('catalog.show', $item) }}" class="product-card">
                    <div class="product-image">
                        @if ($item->image_url)
                            <img src="{{ $item->image_url }}" alt="{{ $item->name }}" loading="lazy">
                        @else
                            <div class="product-image-placeholder">
                                {{ strtoupper(substr($item->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>

                    <div class="product-info">
                        <h3>{{ $item->name }}</h3>
                        <div class="rating"><i class="fa-solid fa-tag"></i> {{ $item->category->name }}</div>
                        <div class="price">{{ $item->brand }}</div>
                    </div>

                    <div class="product-bottom">
                        <span class="sold">{{ $item->type }}</span>
                        <span class="detail-btn">Detail <i class="fa-solid fa-arrow-right"></i></span>
                    </div>
                </a>
            @empty
                <div class="empty-state glass">
                    <i class="fa-solid fa-box-open fa-2x mb-3" style="color: var(--primary);"></i>
                    <p>Tidak ada produk yang tersedia.</p>
                    @if ($hasFilter)
                        <a href="{{ route('catalog.index') }}" class="see-all">Reset Filter →</a>
                    @endif
                </div>
            @endforelse
        </div>

        @if ($items->hasPages())
            <div class="pagination-wrap">{{ $items->links() }}</div>
        @endif
    </section>
@endsection

@push('scripts')
<script>
    let remaining = 6 * 3600 + 14 * 60 + 27;

    function updateCountdown() {
        if (remaining <= 0) remaining = 6 * 3600;

        document.getElementById('hours').textContent = String(Math.floor(remaining / 3600)).padStart(2, '0');
        document.getElementById('minutes').textContent = String(Math.floor((remaining % 3600) / 60)).padStart(2, '0');
        document.getElementById('seconds').textContent = String(remaining % 60).padStart(2, '0');

        remaining--;
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);
</script>
@endpush
