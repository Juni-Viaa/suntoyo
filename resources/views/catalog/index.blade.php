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

    <!-- CATEGORY -->
    <section class="section" id="kategori">
        <div class="section-heading">
            <h2>Kategori</h2>
            <a href="{{ route('catalog.index') }}" class="see-all" id="clearFilter">Lihat Produk →</a>
        </div>

        <div class="categories" id="categoryList">
            <a href="{{ route('catalog.index') }}"
               class="category {{ ! request()->filled('category') ? 'active' : '' }}"
               data-category="">
                <i class="fa-solid fa-layer-group"></i>
                <span>Semua</span>
            </a>

            @foreach ($categories as $category)
                <a href="{{ route('catalog.index', ['category' => $category->id]) }}"
                   class="category {{ (string) request('category') === (string) $category->id ? 'active' : '' }}"
                   data-category="{{ $category->id }}">
                    <i class="fa-solid {{ $icons[$category->name] ?? 'fa-tag' }}"></i>
                    <span>{{ $category->name }}</span>
                </a>
            @endforeach
        </div>
    </section>

    <!-- PRODUCT -->
    <section class="section" id="produk">
        <div class="section-heading" style="display: flex; align-items: center; justify-content: space-between;">
            <h2>Produk</h2>
            <a href="{{ route('admin.items.create') }}" class="add-btn-mobile" aria-label="Tambah Produk">
                <i class="fa-solid fa-plus"></i>
            </a>
        </div>

        <div class="product-grid" id="productGrid">
            @include('catalog.partials.products')
        </div>

        <div class="pagination-wrap" id="paginationWrap">
            @if ($items->hasPages())
                {{ $items->links() }}
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<script>
(function() {
    const categoryList = document.getElementById('categoryList');
    const productGrid = document.getElementById('productGrid');
    const paginationWrap = document.getElementById('paginationWrap');
    const productCount = document.getElementById('productCount');
    const clearFilter = document.getElementById('clearFilter');

    let currentCategory = '{{ request('category', '') }}';
    let currentPage = 1;

    // Initialize current category state in UI
    const init = () => {
        if (currentCategory) {
            const activeLink = categoryList.querySelector(`[data-category="${currentCategory}"]`);
            if (activeLink) {
                categoryList.querySelectorAll('.category').forEach(c => c.classList.remove('active'));
                activeLink.classList.add('active');
            }
        }
    };

    categoryList.addEventListener('click', function(e) {
        const link = e.target.closest('[data-category]');
        if (!link) return;

        e.preventDefault();
        currentCategory = link.dataset.category;
        currentPage = 1;

        updateCategories(link);
        fetchProducts();
    });

    if (clearFilter) {
        clearFilter.addEventListener('click', function(e) {
            e.preventDefault();
            currentCategory = '';
            currentPage = 1;
            
            // Reset UI
            categoryList.querySelectorAll('.category').forEach(c => c.classList.remove('active'));
            const allBtn = categoryList.querySelector('[data-category=""]');
            if (allBtn) allBtn.classList.add('active');

            fetchProducts();
        });
    }

    function updateCategories(activeLink) {
        categoryList.querySelectorAll('.category').forEach(c => c.classList.remove('active'));
        activeLink.classList.add('active');
    }

    function fetchProducts() {
        const params = new URLSearchParams();
        if (currentCategory) params.set('category', currentCategory);
        params.set('page', currentPage);

        fetch('{{ route('catalog.filter') }}?' + params.toString())
            .then(r => r.json())
            .then(data => {
                productGrid.innerHTML = data.html;
                paginationWrap.innerHTML = data.pagination;
                productCount.textContent = data.total + ' item ditemukan';
                updatePaginationLinks();
            });
    }

    function updatePaginationLinks() {
        paginationWrap.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const url = new URL(this.href);
                currentPage = url.searchParams.get('page') || 1;
                fetchProducts();
            });
        });
    }

    init();
    updatePaginationLinks();
})();
</script>
@endpush
