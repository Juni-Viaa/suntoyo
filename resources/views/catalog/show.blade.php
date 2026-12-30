@extends('layouts.catalog')

@section('content')
    <a href="{{ route('catalog.index') }}" class="text-sm text-[#E30613] hover:underline text-wrap">&larr; Kembali ke Katalog</a>

    <div class="glass-card p-4 md:p-6 mt-4 grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-8">
        @if ($item->image_url)
            <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-full h-48 md:h-96 object-contain md:object-cover rounded-lg">
        @else
            <div class="w-full h-48 md:h-96 bg-[#E30613]/10 flex items-center justify-center text-[#E30613]/40 text-5xl md:text-7xl font-bold rounded-lg">
                {{ strtoupper(substr($item->name, 0, 1)) }}
            </div>
        @endif

        <div>
            <span class="inline-block text-xs font-medium text-[#E30613] bg-[#E30613]/10 px-2 py-1 rounded mb-2 md:mb-3">
                {{ $item->category->name }}
            </span>
            <h1 class="text-xl md:text-3xl font-bold text-gray-900">{{ $item->name }}</h1>
            <p class="text-sm md:text-base text-gray-600 mt-1 md:mt-2">{{ $item->brand }} · {{ $item->type }}</p>

            @if ($item->description)
                <div class="mt-4 md:mt-6">
                    <h2 class="text-xs md:text-sm font-semibold uppercase tracking-wide text-gray-500 mb-1 md:mb-2">Deskripsi</h2>
                    <div class="text-sm md:text-base text-gray-700 leading-relaxed">{!! $item->description !!}</div>
                </div>
            @endif

            @if ($item->specification)
                <div class="mt-4 md:mt-6">
                    <h2 class="text-xs md:text-sm font-semibold uppercase tracking-wide text-gray-500 mb-1 md:mb-2">Spesifikasi</h2>
                    <div class="spec-table text-xs md:text-sm">{!! $item->specification !!}</div>
                </div>
            @endif
        </div>
    </div>
@endsection
