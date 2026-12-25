<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold text-[#333333]">Edit Item: {{ $item->name }}</h1>
    </x-slot>

    <div class="glass-card p-6">
        @include('admin.items._form', [
            'action' => route('admin.items.update', $item),
            'submitLabel' => 'Update Item',
        ])
    </div>
</x-app-layout>
