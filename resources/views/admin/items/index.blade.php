<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h1 class="text-xl font-bold text-[#333333]">Dashboard Item</h1>
            <a href="{{ route('admin.items.create') }}" class="btn-suntoyo px-4 py-2 text-sm">+ Tambah Item</a>
        </div>
    </x-slot>

    <div class="glass-card p-6">
        <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-end gap-3 mb-6">
            <div class="flex-1 min-w-[180px]">
                <label for="search" class="block text-xs font-medium text-gray-600 mb-1">Cari Nama</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Cari item..."
                    class="w-full rounded-md border-gray-300 focus:border-[#E30613] focus:ring-[#E30613] text-sm">
            </div>

            <div class="min-w-[160px]">
                <label for="category" class="block text-xs font-medium text-gray-600 mb-1">Kategori</label>
                <select id="category" name="category" class="w-full rounded-md border-gray-300 focus:border-[#E30613] focus:ring-[#E30613] text-sm">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="per_page" class="block text-xs font-medium text-gray-600 mb-1">Per Halaman</label>
                <select id="per_page" name="per_page" class="rounded-md border-gray-300 focus:border-[#E30613] focus:ring-[#E30613] text-sm">
                    @foreach ([10, 25, 50] as $size)
                        <option value="{{ $size }}" @selected(request('per_page', 10) == $size)>{{ $size }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn-suntoyo px-4 py-2 text-sm">Filter</button>
            @if (request()->filled('search') || request()->filled('category'))
                <a href="{{ route('dashboard') }}" class="px-3 py-2 text-sm text-gray-600 hover:text-[#E30613]">Clear Filter</a>
            @endif
        </form>

        <p class="text-sm text-gray-600 mb-4">Total: <strong>{{ $items->total() }}</strong> item</p>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-[#E30613] text-white">
                    <tr>
                        <th class="px-4 py-3 text-left">Gambar</th>
                        <th class="px-4 py-3 text-left">Nama</th>
                        <th class="px-4 py-3 text-left">Merek</th>
                        <th class="px-4 py-3 text-left">Tipe</th>
                        <th class="px-4 py-3 text-left">Kategori</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($items as $item)
                        <tr class="hover:bg-[#E30613]/5">
                            <td class="px-4 py-2">
                                @if ($item->image_url)
                                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-12 h-12 object-cover rounded">
                                @else
                                    <span class="text-gray-400 text-xs">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-2 font-medium">{{ $item->name }}</td>
                            <td class="px-4 py-2">{{ $item->brand }}</td>
                            <td class="px-4 py-2">{{ $item->type }}</td>
                            <td class="px-4 py-2">{{ $item->category->name }}</td>
                            <td class="px-4 py-2">
                                <form method="POST" action="{{ route('admin.items.toggle', $item) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-2.5 py-1 rounded text-xs font-semibold {{ $item->is_active ? 'bg-[#10B981]/15 text-[#065F46]' : 'bg-gray-200 text-gray-600' }}">
                                        {{ $item->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-2">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('admin.items.edit', $item) }}" class="text-[#E30613] hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('admin.items.destroy', $item) }}" onsubmit="return confirm('Yakin hapus item ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[#EF4444] hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">Belum ada item.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $items->links() }}</div>
    </div>
</x-app-layout>
