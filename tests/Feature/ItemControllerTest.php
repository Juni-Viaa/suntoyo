<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Item;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ItemControllerTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->category = Category::factory()->create();
    }

    public function test_can_list_items(): void
    {
        Item::factory(5)->create(['category_id' => $this->category->id]);

        $response = $this->getJson('/api/items');

        $response->assertStatus(200)
            ->assertJsonStructure(['data', 'total', 'per_page']);
    }

    public function test_can_create_item(): void
    {
        $data = [
            'category_id' => $this->category->id,
            'name' => 'Test Item',
            'brand' => 'Test Brand',
            'type' => 'Test Type',
            'description' => 'Test Description',
        ];

        $response = $this->postJson('/api/items', $data);

        $response->assertStatus(201)
            ->assertJsonPath('name', 'Test Item');

        $this->assertDatabaseHas('items', ['name' => 'Test Item']);
    }

    public function test_can_update_item(): void
    {
        $item = Item::factory()->create(['category_id' => $this->category->id]);

        $data = ['name' => 'Updated Name'];

        $response = $this->putJson("/api/items/{$item->id}", $data);

        $response->assertStatus(200)
            ->assertJsonPath('name', 'Updated Name');
    }

    public function test_can_delete_item(): void
    {
        $item = Item::factory()->create(['category_id' => $this->category->id]);

        $response = $this->deleteJson("/api/items/{$item->id}");

        $response->assertStatus(204);
        $this->assertSoftDeleted($item);
    }

    public function test_can_toggle_status(): void
    {
        $item = Item::factory()->create(['category_id' => $this->category->id, 'is_active' => true]);

        $response = $this->patchJson("/api/items/{$item->id}/toggle");

        $response->assertStatus(200)
            ->assertJsonPath('is_active', false);
    }

    public function test_search_items(): void
    {
        Item::factory()->create(['category_id' => $this->category->id, 'name' => 'Samsung TV']);
        Item::factory()->create(['category_id' => $this->category->id, 'name' => 'LG Refrigerator']);

        $response = $this->getJson('/api/items?search=Samsung');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }
}
