<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(): View
    {
        $validated = request()->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:10'],
            'sort' => ['nullable', 'in:0,az,za'],
            'per_page' => ['nullable', 'integer', 'in:10,25,50'],
        ]);

        $query = Item::with('category');

        if (isset($validated['search'])) {
            $query->where('name', 'like', '%'.$validated['search'].'%');
        }

        if (isset($validated['category']) && $validated['category'] !== '0') {
            $query->where('category_id', $validated['category']);
        }

        match ($validated['sort'] ?? null) {
            'az' => $query->orderBy('name'),
            'za' => $query->orderByDesc('name'),
            default => $query->latest(),
        };

        $items = $query->paginate($validated['per_page'] ?? 10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('admin.items.index', compact('items', 'categories'));
    }

    public function create(): View
    {
        return view('admin.items.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(StoreItemRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'is_active']);
        $data['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $allowedMimes = ['image/jpeg', 'image/png', 'image/jpg'];
            
            if (!in_array($file->getMimeType(), $allowedMimes)) {
                return redirect()->back()->with('error', 'Tipe file tidak diizinkan. Hanya JPG, JPEG, PNG yang diperbolehkan.');
            }
            
            $data['image_path'] = $file->store('items', 'public');
        }

        Item::create($data);

        return redirect()->route('dashboard')->with('success', 'Item berhasil dibuat.');
    }

    public function edit(Item $item): View
    {
        return view('admin.items.edit', [
            'item' => $item,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateItemRequest $request, Item $item): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'is_active']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($item->image_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($item->image_path);
            }
            
            $file = $request->file('image');
            $allowedMimes = ['image/jpeg', 'image/png', 'image/jpg'];
            
            if (!in_array($file->getMimeType(), $allowedMimes)) {
                return redirect()->back()->with('error', 'Tipe file tidak diizinkan. Hanya JPG, JPEG, PNG yang diperbolehkan.');
            }
            
            $data['image_path'] = $file->store('items', 'public');
        }

        $item->update($data);

        return redirect()->route('dashboard')->with('success', 'Item berhasil diupdate.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        $item->delete();

        return redirect()->route('dashboard')->with('success', 'Item berhasil dihapus.');
    }

    public function toggleStatus(Item $item): RedirectResponse
    {
        $item->update(['is_active' => ! $item->is_active]);

        return redirect()->route('dashboard')->with('success', 'Status item berhasil diubah.');
    }
}
