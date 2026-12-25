@if ($errors->any())
    <div class="mb-5 rounded-lg bg-[#EF4444]/10 border border-[#EF4444]/30 px-4 py-3 text-sm text-[#991B1B]">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-4">
    @csrf
    @isset($item)
        @method('PUT')
    @endisset

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="name" class="block text-sm font-medium mb-1">Nama <span class="text-[#E30613]">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $item->name ?? '') }}" maxlength="100" required
                class="w-full rounded-md border-gray-300 focus:border-[#E30613] focus:ring-[#E30613]">
        </div>

        <div>
            <label for="category_id" class="block text-sm font-medium mb-1">Kategori <span class="text-[#E30613]">*</span></label>
            <select id="category_id" name="category_id" required
                class="w-full rounded-md border-gray-300 focus:border-[#E30613] focus:ring-[#E30613]">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $item->category_id ?? '') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="brand" class="block text-sm font-medium mb-1">Merek <span class="text-[#E30613]">*</span></label>
            <input type="text" id="brand" name="brand" value="{{ old('brand', $item->brand ?? '') }}" maxlength="50" required
                class="w-full rounded-md border-gray-300 focus:border-[#E30613] focus:ring-[#E30613]">
        </div>

        <div>
            <label for="type" class="block text-sm font-medium mb-1">Tipe / Model <span class="text-[#E30613]">*</span></label>
            <input type="text" id="type" name="type" value="{{ old('type', $item->type ?? '') }}" maxlength="50" required
                class="w-full rounded-md border-gray-300 focus:border-[#E30613] focus:ring-[#E30613]">
        </div>
    </div>

    <div>
        <label for="description" class="block text-sm font-medium mb-1">Deskripsi</label>
        <textarea id="description" name="description" rows="3" maxlength="500"
            class="w-full rounded-md border-gray-300 focus:border-[#E30613] focus:ring-[#E30613]">{{ old('description', $item->description ?? '') }}</textarea>
    </div>

    <div>
        <label for="specification" class="block text-sm font-medium mb-1">Spesifikasi (JSON)</label>
        <textarea id="specification" name="specification" rows="3" placeholder='{"cpu":"Intel i7","ram":"16GB"}'
            class="w-full rounded-md border-gray-300 focus:border-[#E30613] focus:ring-[#E30613] font-mono text-sm">{{ old('specification', isset($item) && $item->specification ? json_encode($item->specification) : '') }}</textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
        <div>
            <label for="image" class="block text-sm font-medium mb-1">Gambar (jpg, png, max 2MB)</label>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png" class="w-full text-sm">
            @isset($item)
                @if ($item->image_url)
                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="mt-3 w-28 h-28 object-cover rounded" id="image-preview">
                @else
                    <img src="" alt="Preview" class="mt-3 w-28 h-28 object-cover rounded hidden" id="image-preview">
                @endif
            @else
                <img src="" alt="Preview" class="mt-3 w-28 h-28 object-cover rounded hidden" id="image-preview">
            @endisset
        </div>

        <div class="pt-1">
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active ?? true)) class="rounded border-gray-300 text-[#E30613] focus:ring-[#E30613]">
                Aktif (tampil di katalog)
            </label>
        </div>
    </div>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit" class="btn-suntoyo px-5 py-2.5 text-sm">{{ $submitLabel }}</button>
        <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 hover:text-[#E30613]">Batal</a>
    </div>
</form>

@push('scripts')
<script>
    document.getElementById('image').addEventListener('change', function (e) {
        const preview = document.getElementById('image-preview');
        if (e.target.files && e.target.files[0]) {
            preview.src = URL.createObjectURL(e.target.files[0]);
            preview.classList.remove('hidden');
        }
    });
</script>
@endpush
