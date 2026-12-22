<?php

namespace App\Http\Controllers\Api;

use App\Models\Item;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CatalogController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Item::with('category')->where('is_active', true);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $perPage = $request->get('per_page', 10);
        $items = $query->paginate($perPage);

        return response()->json($items);
    }

    public function show(Item $item): JsonResponse
    {
        if (!$item->is_active) {
            return response()->json(['message' => 'Item not found'], 404);
        }

        $item->load('category');
        return response()->json($item);
    }
}
