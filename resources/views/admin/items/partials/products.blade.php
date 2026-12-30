@forelse ($items as $item)
    <article class="product-card" id="item-{{ $item->id }}">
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
            <form method="POST" action="{{ route('admin.items.toggle', $item) }}" class="toggle-form" data-item-id="{{ $item->id }}">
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

@if ($items->hasPages())
    <div class="pagination-wrap" style="grid-column: 1 / -1;">{{ $items->links() }}</div>
@endif