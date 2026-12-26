<x-app-layout>
    <header class="page-heading">
        <div>
            <h1>Kelola Produk</h1>
            <p>Kelola dan atur seluruh produk yang ditampilkan di toko Anda.</p>
        </div>
        <a href="{{ route('admin.items.create') }}" class="primary">＋&nbsp; Tambah Produk</a>
    </header>

    <form method="GET" action="{{ route('dashboard') }}" class="toolbar" aria-label="Pencarian dan filter produk">
        @if (request()->filled('per_page'))
            <input type="hidden" name="per_page" value="{{ request('per_page') }}">
        @endif

        <label class="search">
            <svg viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="7.2"/><path d="m16.2 16.2 5 5"/></svg>
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari produk berdasarkan nama..." aria-label="Cari produk" id="searchInput">
            <button type="button" class="search-clear" aria-label="Hapus pencarian" onclick="document.getElementById('searchInput').value='';this.style.display='none'">×</button>
        </label>

        <x-custom-select 
            name="category" 
            :options="array_merge(['0' => 'Semua Kategori'], $categories->pluck('name', 'id')->toArray())"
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

    <section class="product-grid" id="productGrid">
        @forelse ($items as $item)
            <article class="product-card">
                <div class="product-image">
                    @if ($item->image_url)
                        <img src="{{ $item->image_url }}" alt="{{ $item->name }}">
                    @else
                        <div class="product-image-placeholder">{{ strtoupper(substr($item->name, 0, 1)) }}</div>
                    @endif
                </div>

                <div class="product-info">
                    <h3 title="{{ $item->name }}">{{ $item->name }}</h3>
                    <p title="{{ $item->category->name }} · {{ $item->brand }} · {{ $item->type }}">
                        {{ $item->category->name }} · {{ $item->brand }} · {{ $item->type }}
                    </p>
                </div>

                <div class="actions">
                    <form method="POST" action="{{ route('admin.items.toggle', $item) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="toggle {{ $item->is_active ? 'on' : '' }}" role="switch"
                            aria-checked="{{ $item->is_active ? 'true' : 'false' }}" aria-label="Aktif/nonaktif produk">
                            <span></span>
                        </button>
                    </form>

                    <a href="{{ route('admin.items.edit', $item) }}" class="action-btn edit" aria-label="Edit produk" title="Edit produk">
                        <svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/></svg>
                    </a>

                    <form method="POST" action="{{ route('admin.items.destroy', $item) }}" onsubmit="return confirm('Yakin hapus item ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="action-btn delete" aria-label="Hapus produk" title="Hapus produk">
                            <svg viewBox="0 0 24 24"><path d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"/></svg>
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <div class="empty" style="display:block">
                <div class="empty-icon">📦</div>
                <div class="empty-text">Belum ada produk</div>
                <div class="empty-desc">Mulai tambahkan produk pertama Anda ke katalog</div>
                <a href="{{ route('admin.items.create') }}" class="empty-cta">＋ Tambah Produk</a>
            </div>
        @endforelse
    </section>

    @if ($items->hasPages())
        <div class="pagination-wrap">{{ $items->links() }}</div>
    @endif

    @push('scripts')
    <script>
        function setView(view) {
            document.getElementById('productGrid').classList.toggle('product-list', view === 'list');
            document.getElementById('gridBtn').classList.toggle('selected', view === 'grid');
            document.getElementById('listBtn').classList.toggle('selected', view === 'list');
        }
        
        // Search clear button toggle
        const searchInput = document.getElementById('searchInput');
        const clearBtn = document.querySelector('.search-clear');
        if (searchInput && clearBtn) {
            searchInput.addEventListener('input', () => {
                clearBtn.style.display = searchInput.value ? 'flex' : 'none';
            });
            // Show on page load if has value
            if (searchInput.value) clearBtn.style.display = 'flex';
        }
    </script>
    @endpush
</x-app-layout>
