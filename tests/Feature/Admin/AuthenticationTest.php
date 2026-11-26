<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_can_view_admin_login_page(): void
    {
        $this->get(route('admin.login'))->assertOk()->assertSee('Admin sign in');
    }

    public function test_admin_can_sign_in_and_view_dashboard(): void
    {
        $admin = User::factory()->admin()->create(['password' => 'secret-password']);

        $this->post(route('admin.login.store'), ['email' => $admin->email, 'password' => 'secret-password'])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_non_admin_cannot_sign_in_to_admin_panel(): void
    {
        $user = User::factory()->create(['password' => 'secret-password']);

        $this->post(route('admin.login.store'), ['email' => $user->email, 'password' => 'secret-password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_non_admin_is_forbidden_from_admin_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
    }
}
