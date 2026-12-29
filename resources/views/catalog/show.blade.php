@extends('layouts.catalog')

@section('content')
    <a href="{{ route('catalog.index') }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-[var(--glass)] backdrop-blur-sm border border-[var(--border)] rounded-lg text-sm font-medium text-[#E30613] hover:bg-white hover:border-white transition-all duration-200">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali ke Katalog
    </a>

    <div class="glass-card p-6 mt-4 grid grid-cols-1 md:grid-cols-2 gap-8">
        @if ($item->image_url)
            <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-full h-96 object-contain rounded-lg">
        @else
            <div class="w-full h-96 bg-[#E30613]/10 flex items-center justify-center text-[#E30613]/40 text-7xl font-bold rounded-lg">
                {{ strtoupper(substr($item->name, 0, 1)) }}
            </div>
        @endif

        <div>
            <span class="inline-block text-xs font-medium text-[#E30613] bg-[#E30613]/10 px-2 py-1 rounded mb-3">
                {{ $item->category->name }}
            </span>
            <h1 class="text-3xl font-bold text-gray-900">{{ $item->name }}</h1>
            <p class="text-gray-600 mt-2">{{ $item->brand }} · {{ $item->type }}</p>

            @if ($item->description)
                <div class="mt-6">
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-500 mb-2">Deskripsi</h2>
                    <div class="prose prose-sm text-gray-700">{!! $item->description !!}</div>
                </div>
            @endif

            @if ($item->specification)
                <div class="mt-6">
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-500 mb-2">Spesifikasi</h2>
                    <div class="prose prose-sm text-gray-700">{!! $item->specification !!}</div>
                </div>
            @endif
        </div>
    </div>
@endsection
