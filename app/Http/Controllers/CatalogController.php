<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        $query = Item::with('category')->where('is_active', true)->latest();

        if (isset($validated['search'])) {
            $query->where('name', 'like', '%'.$validated['search'].'%');
        }

        if (isset($validated['category'])) {
            $query->where('category_id', $validated['category']);
        }

        $items = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('catalog.index', compact('items', 'categories'));
    }

    public function show(Item $item): View
    {
        abort_unless($item->is_active, 404);

        $categories = Category::orderBy('name')->get();

        return view('catalog.show', compact('item', 'categories'));
    }
}
