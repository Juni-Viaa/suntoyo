<x-app-layout>
    <x-slot name="header">
        <div class="page-heading">
            <div>
                <h1>Manajemen Kategori</h1>
                <p>Kelola dan atur kategori produk yang ditampilkan di toko Anda.</p>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="primary">＋&nbsp; Tambah Kategori</a>
        </div>
    </x-slot>

    <div class="glass-table-wrapper">
        <div class="toolbar">
            <label class="search">
                <svg viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="7.2"/><path d="m16.2 16.2 5 5"/></svg>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari kategori..." aria-label="Cari kategori" id="categorySearch">
                <button type="button" class="search-clear" aria-label="Hapus pencarian" onclick="document.getElementById('categorySearch').value='';this.style.display='none'">×</button>
            </label>
            
            <div class="pagination-info">{{ $categories->count() }} kategori ditemukan</div>
        </div>

        <table class="glass-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Item</th>
                    <th class="actions-header">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td class="category-name">{{ $category->name }}</td>
                        <td class="category-description">{{ $category->description ?? '-' }}</td>
                        <td class="category-count">{{ $category->items_count }}</td>
                        <td class="category-actions">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="action-btn edit-btn" aria-label="Edit kategori">
                                <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4z"/></svg>
                            </a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn delete-btn" aria-label="Hapus kategori" onclick="return confirm('Yakin hapus kategori ini?')">
                                    <svg viewBox="0 0 24 24"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="4">
                            <div class="empty">
                                <div class="empty-icon">📁</div>
                                <div class="empty-text">Belum ada kategori</div>
                                <div class="empty-desc">Tambahkan kategori pertama untuk mengatur produk Anda.</div>
                                <a href="{{ route('admin.categories.create') }}" class="empty-cta">+ Tambah Kategori</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if(false)
            <div class="pagination-wrap">
                {{ $categories->links() }}
            </div>
        @endif
    </div>

    <style>
    .glass-table-wrapper {
        border: 1px solid rgba(255,255,255,.92);
        background: rgba(255,255,255,.62);
        backdrop-filter: blur(18px);
        border-radius: 31px;
        box-shadow: 0 12px 28px rgba(90,45,66,.10);
        overflow: hidden;
        margin-top: 0;
    }

    .glass-table-wrapper .toolbar {
        display: grid;
        grid-template-columns: minmax(200px, 1fr) auto;
        gap: 16px;
        padding: 20px 25px;
        border-bottom: 1px solid rgba(255,255,255,.7);
        background: rgba(255,255,255,.4);
    }

    .glass-table {
        width: 100%;
        border-collapse: collapse;
    }

    .glass-table thead {
        background: rgba(255,255,255,.8);
        border-bottom: 1px solid rgba(255,255,255,.7);
    }

    .glass-table th {
        text-align: left;
        padding: 12px 16px;
        font-size: 11px;
        font-weight: 750;
        color: var(--ink);
        white-space: nowrap;
        border-right: 1px solid rgba(255,255,255,.7);
    }

    .glass-table th:last-child {
        border-right: none;
    }

    .glass-table th.actions-header {
        text-align: center;
        width: 100px;
    }

    .glass-table tbody tr {
        border-bottom: 1px solid rgba(255,255,255,.7);
        transition: background .2s;
    }

    .glass-table tbody tr:hover {
        background: rgba(255,255,255,.8);
    }

    .glass-table tbody tr:last-child {
        border-bottom: none;
    }

    .glass-table td {
        padding: 10px 16px;
        font-size: 11px;
        color: var(--ink);
        border-right: 1px solid rgba(255,255,255,.7);
    }

    .glass-table td:last-child {
        border-right: none;
    }

    .category-name {
        font-weight: 700;
        color: var(--ink);
        min-width: 150px;
    }

    .category-description {
        color: #555762;
        max-width: 250px;
        min-width: 150px;
    }

    .category-count {
        text-align: center;
        font-weight: 700;
        min-width: 80px;
        color: var(--red);
    }

    .category-actions {
        text-align: center;
        width: 100px;
    }

    .category-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .category-actions .action-btn {
        height: 32px;
        width: 32px;
        border: none;
        border-radius: 9px;
        background: rgba(225,225,230,.55);
        display: inline-grid;
        place-items: center;
        cursor: pointer;
        transition: .2s;
        text-decoration: none;
        color: var(--ink);
        flex-shrink: 0;
    }

    .category-actions .edit-btn:hover {
        background: rgba(227,6,19,.08);
        color: var(--red);
    }

    .category-actions .delete-btn {
        color: #dc2626;
        background: rgba(254,226,226,.7);
    }

    .category-actions .delete-btn:hover {
        background: #fecaca;
    }

    .category-actions svg {
        width: 16px;
        height: 16px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .delete-form {
        display: inline;
        margin: 0;
    }

    .pagination-info {
        font-size: 11px;
        color: var(--muted);
        display: flex;
        align-items: center;
        font-weight: 600;
    }

    .empty-row td {
        padding: 40px;
        text-align: center;
    }

    .empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
    }

    .empty-icon {
        font-size: 48px;
        opacity: 0.3;
    }

    .empty-text {
        font-size: 16px;
        font-weight: 700;
        color: var(--ink);
    }

    .empty-desc {
        font-size: 13px;
        color: var(--muted);
        max-width: 300px;
    }

    .empty-cta {
        display: inline-block;
        padding: 10px 20px;
        background: linear-gradient(110deg,#f13b50,var(--red-dark));
        color: white;
        text-decoration: none;
        border-radius: 14px;
        font-weight: 600;
        font-size: 12px;
        transition: .2s;
    }

    .empty-cta:hover {
        transform: translateY(-2px);
        filter: brightness(1.05);
    }

    @media(max-width:900px){
        .glass-table-wrapper {
            border-radius: 25px;
        }
        
        .glass-table-wrapper .toolbar {
            grid-template-columns: 1fr;
            padding: 15px;
        }
        
        .glass-table th,
        .glass-table td {
            padding: 12px 15px;
        }
        
        .category-actions .action-btn {
            height: 32px;
            width: 32px;
        }
    }
    </style>
</x-app-layout>