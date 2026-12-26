<x-app-layout>
    <x-slot name="header">
        <div class="page-heading">
            <div>
                <h1>Tambah Kategori</h1>
                <p>Tambahkan kategori produk baru ke katalog Suntoyo.</p>
            </div>
            <a href="{{ route('admin.categories.index') }}" class="logout" style="width:auto;padding:9px 16px;font-size:12px;text-decoration:none">← Kembali</a>
        </div>
    </x-slot>

    <div class="category-form-wrapper">
        @include('admin.categories._form', [
            'action' => route('admin.categories.store'),
            'submitLabel' => 'Simpan Kategori',
        ])
    </div>
</x-app-layout>
