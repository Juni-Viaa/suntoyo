<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(): View
    {
        $query = Item::with('category')->where('is_active', true)->latest();

        if (request()->filled('search')) {
            $query->where('name', 'like', '%'.request('search').'%');
        }

        if (request()->filled('category')) {
            $query->where('category_id', request('category'));
        }

        $items = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('catalog.index', compact('items', 'categories'));
    }

    public function show(Item $item): View
    {
        abort_unless($item->is_active, 404);

        return view('catalog.show', compact('item'));
    }
}
