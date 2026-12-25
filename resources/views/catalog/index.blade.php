@extends('layouts.catalog')

@section('content')
    <div class="glass-card p-6 mb-8">
        <h1 class="text-2xl font-bold text-[#E30613] mb-5">Katalog Produk</h1>

        <form method="GET" action="{{ route('catalog.index') }}" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[180px]">
                <label for="search" class="block text-xs font-medium text-gray-600 mb-1">Cari Nama</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Cari produk..."
                    class="w-full rounded-md border-gray-300 focus:border-[#E30613] focus:ring-[#E30613] text-sm">
            </div>

            <div class="min-w-[160px]">
                <label for="category" class="block text-xs font-medium text-gray-600 mb-1">Kategori</label>
                <select id="category" name="category" class="w-full rounded-md border-gray-300 focus:border-[#E30613] focus:ring-[#E30613] text-sm">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn-suntoyo px-5 py-2 text-sm">Cari</button>
            @if (request()->filled('search') || request()->filled('category'))
                <a href="{{ route('catalog.index') }}" class="px-3 py-2 text-sm text-gray-600 hover:text-[#E30613]">Clear Filter</a>
            @endif
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse ($items as $item)
            <a href="{{ route('catalog.show', $item) }}" class="glass-card overflow-hidden hover:shadow-lg transition group">
                @if ($item->image_url)
                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-[#E30613]/10 flex items-center justify-center text-[#E30613]/40 text-4xl font-bold">
                        {{ strtoupper(substr($item->name, 0, 1)) }}
                    </div>
                @endif
                <div class="p-4">
                    <span class="inline-block text-xs font-medium text-[#E30613] bg-[#E30613]/10 px-2 py-1 rounded mb-2">
                        {{ $item->category->name }}
                    </span>
                    <h2 class="font-semibold text-gray-900 group-hover:text-[#E30613]">{{ $item->name }}</h2>
                    <p class="text-sm text-gray-600 mt-1">{{ $item->brand }} · {{ $item->type }}</p>
                </div>
            </a>
        @empty
            <div class="col-span-full glass-card p-10 text-center text-gray-500">
                Tidak ada produk yang tersedia.
            </div>
        @endforelse
    </div>

    <div class="mt-8">{{ $items->links() }}</div>
@endsection
