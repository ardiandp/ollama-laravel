<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_page_requires_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_login_page_loads(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('Admin ABC');
    }

    public function test_admin_can_login(): void
    {
        User::factory()->create([
            'email' => 'admin@test.com',
            'password' => 'secret123',
        ]);

        $this->post('/admin/login', [
            'email' => 'admin@test.com',
            'password' => 'secret123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
    }

    public function test_login_fails_with_wrong_credentials(): void
    {
        User::factory()->create([
            'email' => 'admin@test.com',
            'password' => 'secret123',
        ]);

        $this->from('/admin/login')
            ->post('/admin/login', [
                'email' => 'admin@test.com',
                'password' => 'salah',
            ])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/admin/logout')
            ->assertRedirect('/admin/login');

        $this->assertGuest();
    }

    public function test_authenticated_user_can_access_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertOk()->assertSee('Dashboard');
    }
}
