<?php

namespace App\Http\Controllers\Api;

use App\Models\Item;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class ItemController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Item::with('category');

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

    public function store(StoreItemRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $filename = $this->storeImage($request->file('image'));
            $data['image_path'] = $filename;
        }

        $item = Item::create($data);
        $item->load('category');

        return response()->json($item, 201);
    }

    public function show(Item $item): JsonResponse
    {
        $item->load('category');
        return response()->json($item);
    }

    public function update(UpdateItemRequest $request, Item $item): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($item->image_path) {
                $this->deleteImage($item->image_path);
            }
            $filename = $this->storeImage($request->file('image'));
            $data['image_path'] = $filename;
        }

        $item->update($data);
        $item->load('category');

        return response()->json($item);
    }

    public function destroy(Item $item): JsonResponse
    {
        $item->delete();
        return response()->json(null, 204);
    }

    public function toggleStatus(Item $item): JsonResponse
    {
        $item->update(['is_active' => !$item->is_active]);
        return response()->json($item);
    }

    private function storeImage($file): string
    {
        $dir = 'items';
        $filename = $file->getClientOriginalName();
        $ext = $file->getClientOriginalExtension();
        $name = Str::slug(pathinfo($filename, PATHINFO_FILENAME));
        $filename = $name . '-' . time() . '.' . $ext;

        $file->storeAs('public/' . $dir, $filename);
        return $filename;
    }

    private function deleteImage($filename): void
    {
        $path = 'public/items/' . $filename;
        if (\Storage::exists($path)) {
            \Storage::delete($path);
        }
    }
}
