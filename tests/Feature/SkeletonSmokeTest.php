<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SkeletonSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_skeleton_renders_on_all_views(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::create(['name' => 'POS Android']);
        $item = Item::create([
            'category_id' => $category->id,
            'name' => 'C9RK',
            'brand' => 'S-Logic',
            'type' => 'Android POS Terminal',
            'description' => 'Test',
            'specification' => '<ul><li>Test</li></ul>',
            'is_active' => true,
        ]);

        $guestRoutes = [
            '/catalog',
            '/catalog/'.$item->id,
            '/login',
            '/forgot-password',
        ];

        foreach ($guestRoutes as $url) {
            $response = $this->get($url);
            $response->assertOk();
            $response->assertSee('id="sk-overlay"', false);
            $response->assertSee('id="sk-template"', false);
        }

        $adminRoutes = [
            '/admin/dashboard',
            '/admin/items/create',
            '/admin/items/'.$item->id.'/edit',
            '/admin/categories',
            '/admin/categories/create',
            '/admin/categories/'.$category->id.'/edit',
            '/profile',
        ];

        foreach ($adminRoutes as $url) {
            $response = $this->actingAs($admin)->get($url);
            $response->assertOk();
            $response->assertSee('id="sk-overlay"', false);
            $response->assertSee('id="sk-template"', false);
        }
    }
}
