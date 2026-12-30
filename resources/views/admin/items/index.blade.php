<x-app-layout>
    <header class="page-heading">
        <div>
            <h1>Kelola Produk</h1>
            <p>Kelola dan atur seluruh produk yang ditampilkan di toko Anda.</p>
        </div>
        <a href="{{ route('admin.items.create') }}" class="primary">＋&nbsp; Tambah Produk</a>
    </header>

    <form method="GET" action="{{ route('dashboard') }}" class="toolbar" aria-label="Pencarian dan filter produk" id="filterForm">
        @if (request()->filled('per_page'))
            <input type="hidden" name="per_page" value="{{ request('per_page') }}">
        @endif

        <label class="search">
            <svg viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="7.2"/><path d="m16.2 16.2 5 5"/></svg>
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari produk berdasarkan nama..." aria-label="Cari produk" id="searchInput">
            <button type="button" class="search-clear" aria-label="Hapus pencarian" onclick="document.getElementById('searchInput').value='';this.style.display='none'">×</button>
        </label>

        <a href="{{ route('admin.items.create') }}" class="add-btn" aria-label="Tambah Produk" title="Tambah Produk">
            <svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
        </a>

        <x-custom-select 
            name="category" 
            :options="$categories->pluck('name', 'id')->prepend('Semua Kategori', '')"
            :value="request('category', '')"
        />

        <x-custom-select 
            name="sort" 
            :options="['0' => 'Urutkan: Terbaru', 'az' => 'Nama: A–Z', 'za' => 'Nama: Z–A']"
            :value="request('sort', '')"
        />

        <div class="view-switch" role="group" aria-label="Tampilan produk">
            <button class="selected" id="gridBtn" type="button" aria-label="Tampilan grid" onclick="setView('grid')">
                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            </button>
            <button id="listBtn" type="button" aria-label="Tampilan daftar" onclick="setView('list')">
                <svg viewBox="0 0 24 24"><path d="M9 5h12M9 12h12M9 19h12M3 5h.01M3 12h.01M3 19h.01"/></svg>
            </button>
        </div>
    </form>

    <div class="toolbar-meta">
        <span>Total: <strong>{{ $items->total() }}</strong> item</span>
        @if (request()->filled('search') || request()->filled('category') || request()->filled('sort'))
            <a href="{{ route('dashboard') }}">Clear Filter</a>
        @endif
    </div>

    <div class="product-grid" id="productGrid">
        @include('admin.items.partials.products', ['items' => $items])
    </div>

    @push('scripts')
    <script>
        function setView(view) {
            const grid = document.getElementById('productGrid');
            if (grid) grid.classList.toggle('product-list', view === 'list');
            document.getElementById('gridBtn').classList.toggle('selected', view === 'grid');
            document.getElementById('listBtn').classList.toggle('selected', view === 'list');
            localStorage.setItem('adminView', view);
        }
        
        // Load saved view
        document.addEventListener('DOMContentLoaded', () => {
            const savedView = localStorage.getItem('adminView');
            if (savedView) setView(savedView);
        });
        
        // Search clear button toggle
        const searchInput = document.getElementById('searchInput');
        const clearBtn = document.querySelector('.search-clear');
        if (searchInput && clearBtn) {
            searchInput.addEventListener('input', () => {
                clearBtn.style.display = searchInput.value ? 'flex' : 'none';
            });
            if (searchInput.value) clearBtn.style.display = 'flex';
        }

        // AJAX filter
        const filterForm = document.getElementById('filterForm');
        const productGrid = document.getElementById('productGrid');
        let filterTimeout;

        function loadProducts(url) {
            const grid = document.getElementById('productGrid');
            grid.innerHTML = '<div style="text-align:center;padding:40px">Memuat...</div>';
            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(res => res.text())
                .then(html => { 
                    grid.innerHTML = html; 
                    setView(localStorage.getItem('adminView') || 'grid');
                    attachPagination(); 
                })
                .catch(() => { grid.innerHTML = '<div style="text-align:center;padding:40px;color:red">Error memuat produk</div>'; });
        }

        function attachPagination() {
            document.querySelectorAll('#productGrid .pagination-wrap a').forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    loadProducts(link.href);
                });
            });
        }

        filterForm?.addEventListener('change', () => {
            clearTimeout(filterTimeout);
            filterTimeout = setTimeout(() => {
                const formData = new FormData(filterForm);
                const params = new URLSearchParams(formData).toString();
                loadProducts('{{ route("admin.items.filter") }}?' + params);
            }, 500);
        });

        document.querySelector('.toolbar-meta a[href*="dashboard"]')?.addEventListener('click', (e) => {
            e.preventDefault();
            filterForm.reset();
            loadProducts('{{ route("admin.items.filter") }}');
        });

        // Toggle status via AJAX
        document.addEventListener('submit', function(e) {
            const form = e.target;
            if (!form.classList.contains('toggle-form')) return;
            e.preventDefault();
            
            const btn = form.querySelector('.toggle');
            const formData = new FormData(form);
            formData.set('_method', 'PATCH');
            
            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    btn.classList.toggle('on', data.is_active);
                    btn.setAttribute('aria-checked', data.is_active ? 'true' : 'false');
                    notyf.success(data.is_active ? 'Produk diaktifkan' : 'Produk dinonaktifkan');
                }
            })
            .catch(err => console.error('Toggle error:', err));
        }, true);

        attachPagination();
    </script>
    @endpush
</x-app-layout>
