<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_admin(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/admin/categories')->assertRedirect('/login');
    }

    public function test_non_admin_user_is_redirected_to_catalog(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get('/admin/dashboard')->assertRedirect('/catalog');
    }

    public function test_admin_can_access_dashboard_and_categories(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/admin/categories')->assertOk();
    }

    public function test_default_admin_seeder_credentials_can_login(): void
    {
        $this->seed(\Database\Seeders\AdminSeeder::class);

        $response = $this->post('/login', [
            'email' => 'admin@suntoyo.com',
            'password' => 'admin123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertTrue(User::where('email', 'admin@suntoyo.com')->first()->is_admin);
    }

    public function test_login_validates_email_format_and_minimum_password_length(): void
    {
        $this->post('/login', [
            'email' => 'not-an-email',
            'password' => 'short',
        ])->assertSessionHasErrors(['email', 'password']);
    }

    public function test_root_redirects_to_catalog(): void
    {
        $this->get('/')->assertRedirect('/catalog');
    }
}
