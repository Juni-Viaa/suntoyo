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

    public function test_specification_is_cast_to_array(): void
    {
        $category = Category::create(['name' => 'Elektronik']);
        $item = Item::create([
            'category_id' => $category->id,
            'name' => 'Laptop Pro',
            'brand' => 'Samsung',
            'type' => 'Book',
            'specification' => ['cpu' => 'i7', 'ram' => '16GB'],
        ]);

        $this->assertSame(['cpu' => 'i7', 'ram' => '16GB'], $item->fresh()->specification);
    }
}
