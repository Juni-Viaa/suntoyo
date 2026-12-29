<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ItemTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['is_admin' => true]);
    }

    private function payload(Category $category, array $overrides = []): array
    {
        return array_merge([
            'name' => 'Laptop Pro',
            'brand' => 'Samsung',
            'type' => 'Galaxy Book',
            'description' => 'Laptop bisnis',
            'specification' => '<ul><li><strong>RAM:</strong> 16GB</li><li><strong>Storage:</strong> 512GB</li></ul>',
            'category_id' => $category->id,
            'is_active' => 1,
        ], $overrides);
    }

    public function test_admin_can_create_item_with_image(): void
    {
        Storage::fake('public');
        $category = Category::create(['name' => 'Elektronik']);

        $response = $this->actingAs($this->admin)->post('/admin/items', $this->payload($category, [
            'image' => UploadedFile::fake()->createWithContent(
                'laptop.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8DwHwAFAAH/q842iQAAAABJRU5ErkJggg=='),
            ),
        ]));

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('items', [
            'name' => 'Laptop Pro',
            'brand' => 'Samsung',
            'category_id' => $category->id,
            'is_active' => true,
        ]);

        $item = Item::first();
        $this->assertNotNull($item->image_path);
        Storage::disk('public')->assertExists($item->image_path);
        $this->assertSame('<ul><li><strong>RAM:</strong> 16GB</li><li><strong>Storage:</strong> 512GB</li></ul>', $item->specification);
    }

    public function test_create_item_validates_required_fields_and_image(): void
    {
        $category = Category::create(['name' => 'Elektronik']);

        $this->actingAs($this->admin)->post('/admin/items', [
            'name' => str_repeat('a', 101),
            'category_id' => 999,
            'image' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors(['name', 'brand', 'type', 'category_id', 'image']);
    }

    public function test_admin_can_update_item(): void
    {
        $category = Category::create(['name' => 'Elektronik']);
        $item = Item::create($this->payload($category));

        $this->actingAs($this->admin)->put('/admin/items/'.$item->id, $this->payload($category, [
            'name' => 'Laptop Update',
            'specification' => '<ul><li><strong>RAM:</strong> 32GB</li></ul>',
        ]))->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('items', ['id' => $item->id, 'name' => 'Laptop Update']);
        $this->assertSame('<ul><li><strong>RAM:</strong> 32GB</li></ul>', $item->fresh()->specification);
    }

    public function test_admin_can_toggle_item_status(): void
    {
        $category = Category::create(['name' => 'Elektronik']);
        $item = Item::create($this->payload($category));

        $this->actingAs($this->admin)->patch('/admin/items/'.$item->id.'/toggle')->assertRedirect(route('dashboard'));
        $this->assertFalse($item->fresh()->is_active);

        $this->actingAs($this->admin)->patch('/admin/items/'.$item->id.'/toggle')->assertRedirect(route('dashboard'));
        $this->assertTrue($item->fresh()->is_active);
    }

    public function test_admin_can_soft_delete_item(): void
    {
        $category = Category::create(['name' => 'Elektronik']);
        $item = Item::create($this->payload($category));

        $this->actingAs($this->admin)->delete('/admin/items/'.$item->id)->assertRedirect(route('dashboard'));

        $this->assertSoftDeleted('items', ['id' => $item->id]);
    }

    public function test_admin_can_search_and_filter_items(): void
    {
        $electronics = Category::create(['name' => 'Elektronik']);
        $home = Category::create(['name' => 'Rumah']);

        Item::create($this->payload($electronics, ['name' => 'Laptop Pro']));
        Item::create($this->payload($home, ['name' => 'Kipas Angin']));

        $this->actingAs($this->admin)->get('/admin/dashboard?search=Laptop')
            ->assertOk()
            ->assertSee('Laptop Pro')
            ->assertDontSee('Kipas Angin');

        $this->actingAs($this->admin)->get('/admin/dashboard?category='.$home->id)
            ->assertOk()
            ->assertSee('Kipas Angin')
            ->assertDontSee('Laptop Pro');
    }

    public function test_admin_can_sort_items_by_name(): void
    {
        $category = Category::create(['name' => 'Elektronik']);

        Item::create($this->payload($category, ['name' => 'Zebra Item']));
        Item::create($this->payload($category, ['name' => 'Alpha Item']));

        $this->actingAs($this->admin)->get('/admin/dashboard?sort=az')
            ->assertOk()
            ->assertSeeInOrder(['Alpha Item', 'Zebra Item']);
    }

    public function test_admin_can_render_create_and_edit_forms(): void
    {
        $category = Category::create(['name' => 'Elektronik']);
        $item = Item::create($this->payload($category));

        $this->actingAs($this->admin)->get('/admin/items/create')->assertOk();
        $this->actingAs($this->admin)->get('/admin/items/'.$item->id.'/edit')->assertOk()->assertSee('Laptop Pro');
    }
}
