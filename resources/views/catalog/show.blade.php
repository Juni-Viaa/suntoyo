@extends('layouts.catalog')

@section('content')
    <a href="{{ route('catalog.index') }}" class="text-sm text-[#E30613] hover:underline">&larr; Kembali ke Katalog</a>

    <div class="glass-card p-6 mt-4 grid grid-cols-1 md:grid-cols-2 gap-8">
        @if ($item->image_url)
            <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-full h-96 object-cover rounded-lg">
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
                    <p class="text-gray-700 leading-relaxed">{{ $item->description }}</p>
                </div>
            @endif

            @if ($item->specification)
                <div class="mt-6">
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-500 mb-2">Spesifikasi</h2>
                    <dl class="grid grid-cols-2 gap-2 text-sm">
                        @foreach ($item->specification as $key => $value)
                            <dt class="font-medium text-gray-700 capitalize">{{ str_replace('_', ' ', $key) }}</dt>
                            <dd class="text-gray-600">{{ is_array($value) ? json_encode($value) : $value }}</dd>
                        @endforeach
                    </dl>
                </div>
            @endif
        </div>
    </div>
@endsection
