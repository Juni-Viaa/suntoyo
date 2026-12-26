<x-app-layout>
    <x-slot name="header">
        <div class="page-heading">
            <div>
                <h1>Tambah Item Baru</h1>
                <p>Tambahkan produk baru ke katalog Suntoyo.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="logout" style="width:auto;padding:9px 16px;font-size:12px;text-decoration:none">← Kembali</a>
        </div>
    </x-slot>

    <div class="glass-form">
        @include('admin.items._form', [
            'action' => route('admin.items.store'),
            'submitLabel' => 'Simpan Item',
        ])
    </div>
</x-app-layout>
