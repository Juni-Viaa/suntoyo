@if ($errors->any())
    <div class="mb-5 rounded-lg bg-[#EF4444]/10 border border-[#EF4444]/30 px-4 py-3 text-sm text-[#991B1B]">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ $action }}" class="space-y-4">
    @csrf
    @isset($category)
        @method('PUT')
    @endisset

    <div>
        <label for="name" class="block text-sm font-medium mb-1">Nama Kategori <span class="text-[#E30613]">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $category->name ?? '') }}" maxlength="100" required
            class="w-full rounded-md border-gray-300 focus:border-[#E30613] focus:ring-[#E30613]">
    </div>

    <div>
        <label for="description" class="block text-sm font-medium mb-1">Deskripsi</label>
        <textarea id="description" name="description" rows="3" maxlength="500"
            class="w-full rounded-md border-gray-300 focus:border-[#E30613] focus:ring-[#E30613]">{{ old('description', $category->description ?? '') }}</textarea>
    </div>

    <div class="flex items-center gap-3">
        <button type="submit" class="btn-suntoyo px-5 py-2.5 text-sm">{{ $submitLabel }}</button>
        <a href="{{ route('admin.categories.index') }}" class="text-sm text-gray-600 hover:text-[#E30613]">Batal</a>
    </div>
</form>
