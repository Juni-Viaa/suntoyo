<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_only_active_items(): void
    {
        $category = Category::create(['name' => 'Elektronik']);

        Item::create([
            'category_id' => $category->id,
            'name' => 'Laptop Active',
            'brand' => 'Samsung',
            'type' => 'Book',
            'is_active' => true,
        ]);

        Item::create([
            'category_id' => $category->id,
            'name' => 'Laptop Inactive',
            'brand' => 'Samsung',
            'type' => 'Book',
            'is_active' => false,
        ]);

        $this->get('/catalog')
            ->assertOk()
            ->assertSee('Laptop Active')
            ->assertDontSee('Laptop Inactive')
            ->assertDontSee('Hapus');
    }

    public function test_guest_can_search_and_filter_catalog(): void
    {
        $electronics = Category::create(['name' => 'Elektronik']);
        $home = Category::create(['name' => 'Rumah']);

        foreach ([
            [$electronics, 'Laptop Pro'],
            [$home, 'Kipas Angin'],
        ] as [$category, $name]) {
            Item::create([
                'category_id' => $category->id,
                'name' => $name,
                'brand' => 'Brand',
                'type' => 'Type',
            ]);
        }

        $this->get('/catalog?search=Laptop')->assertOk()->assertSee('Laptop Pro')->assertDontSee('Kipas Angin');
        $this->get('/catalog?category='.$home->id)->assertOk()->assertSee('Kipas Angin')->assertDontSee('Laptop Pro');
    }

    public function test_guest_can_view_active_item_detail_but_not_inactive(): void
    {
        $category = Category::create(['name' => 'Elektronik']);
        $active = Item::create([
            'category_id' => $category->id,
            'name' => 'Laptop Pro',
            'brand' => 'Samsung',
            'type' => 'Book',
            'specification' => '<ul><li><strong>RAM:</strong> 16GB</li></ul>',
        ]);
        $inactive = Item::create([
            'category_id' => $category->id,
            'name' => 'Hidden Item',
            'brand' => 'Samsung',
            'type' => 'Book',
            'is_active' => false,
        ]);

        $this->get('/catalog/'.$active->id)->assertOk()->assertSee('16GB');
        $this->get('/catalog/'.$inactive->id)->assertNotFound();
    }

    public function test_guest_catalog_rejects_invalid_category_filter(): void
    {
        $this->get('/catalog?category=invalid')->assertRedirect();
    }
}
