<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['is_admin' => true]);
    }

    public function test_admin_can_create_category(): void
    {
        $this->actingAs($this->admin)->post('/admin/categories', [
            'name' => 'Elektronik',
            'description' => 'Perangkat elektronik',
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['name' => 'Elektronik']);
    }

    public function test_category_name_must_be_unique(): void
    {
        Category::create(['name' => 'Elektronik']);

        $this->actingAs($this->admin)->post('/admin/categories', ['name' => 'Elektronik'])
            ->assertSessionHasErrors('name');
    }

    public function test_admin_can_update_category(): void
    {
        $category = Category::create(['name' => 'Elektronik']);

        $this->actingAs($this->admin)->put('/admin/categories/'.$category->id, [
            'name' => 'Elektronik & Gadget',
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Elektronik & Gadget']);
    }

    public function test_admin_cannot_delete_last_category(): void
    {
        $category = Category::create(['name' => 'Elektronik']);

        $this->actingAs($this->admin)->delete('/admin/categories/'.$category->id)
            ->assertSessionHasErrors('name');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_admin_cannot_delete_category_still_used_by_item(): void
    {
        $category = Category::create(['name' => 'Elektronik']);
        Category::create(['name' => 'Rumah']);
        Item::create([
            'category_id' => $category->id,
            'name' => 'Laptop',
            'brand' => 'Samsung',
            'type' => 'Book',
        ]);

        $this->actingAs($this->admin)->delete('/admin/categories/'.$category->id)
            ->assertSessionHasErrors('name');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_admin_can_delete_empty_category(): void
    {
        $category = Category::create(['name' => 'Elektronik']);
        Category::create(['name' => 'Rumah']);

        $this->actingAs($this->admin)->delete('/admin/categories/'.$category->id)
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }
}
