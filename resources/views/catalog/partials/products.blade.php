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
            <h3 title="{{ $item->name }}">{{ $item->name }}</h3>
            <div class="rating"><i class="fa-solid fa-tag"></i> {{ $item->category->name }}</div>
            <div class="brand-info">{{ $item->brand }} · {{ $item->type }}</div>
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
    </div>
@endforelse