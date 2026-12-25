<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold text-[#333333]">Tambah Item Baru</h1>
    </x-slot>

    <div class="glass-card p-6">
        @include('admin.items._form', [
            'action' => route('admin.items.store'),
            'submitLabel' => 'Simpan Item',
        ])
    </div>
</x-app-layout>
