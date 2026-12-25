<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold text-[#333333]">Edit Kategori: {{ $category->name }}</h1>
    </x-slot>

    <div class="glass-card p-6 max-w-2xl">
        @include('admin.categories._form', [
            'action' => route('admin.categories.update', $category),
            'submitLabel' => 'Update Kategori',
        ])
    </div>
</x-app-layout>
