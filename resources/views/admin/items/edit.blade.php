<x-app-layout>
    <x-slot name="header">
        <div class="page-heading">
            <div>
                <h1>Edit Item: {{ $item->name }}</h1>
                <p>Perbarui detail produk yang ditampilkan di katalog.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="logout" style="width:auto;padding:9px 16px;font-size:12px;text-decoration:none">← Kembali</a>
        </div>
    </x-slot>

    <div class="glass-form">
        @include('admin.items._form', [
            'action' => route('admin.items.update', $item),
            'submitLabel' => 'Update Item',
        ])
    </div>
</x-app-layout>
