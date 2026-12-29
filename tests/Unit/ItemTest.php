<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemTest extends TestCase
{
    use RefreshDatabase;

    public function test_item_belongs_to_category(): void
    {
        $category = Category::create(['name' => 'Elektronik']);
        $item = Item::create([
            'category_id' => $category->id,
            'name' => 'Laptop Pro',
            'brand' => 'Samsung',
            'type' => 'Book',
        ]);

        $this->assertSame($category->id, $item->category->id);
        $this->assertTrue($item->fresh()->is_active);
        $this->assertNull($item->image_url);
    }

    public function test_specification_is_stored_as_html(): void
    {
        $category = Category::create(['name' => 'Elektronik']);
        $spec = '<ul><li><strong>CPU:</strong> i7</li><li><strong>RAM:</strong> 16GB</li></ul>';
        $item = Item::create([
            'category_id' => $category->id,
            'name' => 'Laptop Pro',
            'brand' => 'Samsung',
            'type' => 'Book',
            'specification' => $spec,
        ]);

        $this->assertSame($spec, $item->fresh()->specification);
    }
}
