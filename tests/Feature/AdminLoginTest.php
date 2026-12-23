<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_page_can_be_rendered(): void
    {
        $response = $this->get(route('admin.login'));

        $response->assertStatus(200);
    }

    public function test_admin_can_login_with_valid_phone_and_password(): void
    {
        $user = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'superAdmin@gmail.com',
            'phone' => '0912345678',
            'role' => 'super_admin',
            'password' => 'password',
        ]);

        $response = $this->post(route('admin.login.store'), [
            'phone' => '0912345678',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_cannot_login_with_invalid_password(): void
    {
        User::factory()->create([
            'phone' => '0912345678',
            'role' => 'super_admin',
            'password' => 'password',
        ]);

        $response = $this->from(route('admin.login'))->post(route('admin.login.store'), [
            'phone' => '0912345678',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors('phone');
        $this->assertGuest();
    }

    public function test_guests_are_redirected_to_admin_login_from_admin_routes(): void
    {
        $response = $this->get(route('admin.faqs.index'));

        $response->assertRedirect(route('admin.login'));
    }

    public function test_authenticated_admin_can_access_admin_routes_and_logout(): void
    {
        $user = User::factory()->create([
            'phone' => '0912345678',
            'role' => 'super_admin',
            'password' => 'password',
        ]);

        $this->actingAs($user)
            ->get(route('admin.faqs.index'))
            ->assertStatus(200);

        $logoutResponse = $this->post(route('admin.logout'));

        $logoutResponse->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }
}
