<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(): View
    {
        $query = Item::with('category')->latest();

        if (request()->filled('search')) {
            $query->where('name', 'like', '%'.request('search').'%');
        }

        if (request()->filled('category')) {
            $query->where('category_id', request('category'));
        }

        $perPage = in_array(request()->integer('per_page'), [10, 25, 50], true)
            ? request()->integer('per_page')
            : 10;

        $items = $query->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('admin.items.index', compact('items', 'categories'));
    }

    public function filter(): View
    {
        $query = Item::with('category')->latest();

        if (request()->filled('search')) {
            $query->where('name', 'like', '%'.request('search').'%');
        }

        if (request()->filled('category')) {
            $query->where('category_id', request('category'));
        }

        if (request()->filled('sort')) {
            match (request('sort')) {
                'az' => $query->orderBy('name'),
                'za' => $query->orderByDesc('name'),
                default => $query->latest(),
            };
        }

        $items = $query->paginate(10)->withQueryString();

        return view('admin.items.partials.products', compact('items'));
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
        $data['specification'] = $request->filled('specification')
            ? json_decode($request->input('specification'), true)
            : null;
        $data['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('items', 'public');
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
        $data['specification'] = $request->filled('specification')
            ? json_decode($request->input('specification'), true)
            : null;
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($item->image_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($item->image_path);
            }
            $data['image_path'] = $request->file('image')->store('items', 'public');
        }

        $item->update($data);

        return redirect()->route('dashboard')->with('success', 'Item berhasil diupdate.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        $item->delete();

        return redirect()->route('dashboard')->with('success', 'Item berhasil dihapus.');
    }

    public function toggleStatus(Item $item): JsonResponse|RedirectResponse
    {
        $item->update(['is_active' => ! $item->is_active]);

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'is_active' => $item->is_active,
                'item_id' => $item->id
            ]);
        }

        return redirect()->route('dashboard')->with('success', 'Status item berhasil diubah.');
    }
}
