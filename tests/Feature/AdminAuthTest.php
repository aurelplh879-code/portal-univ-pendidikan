<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_admin_routes(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/admin/teaching-materials')->assertRedirect('/login');
        $this->get('/admin/users')->assertRedirect('/login');
    }

    public function test_admin_and_editor_can_login_with_valid_credentials(): void
    {
        $admin = User::factory()->admin()->create(['email' => 'admin@univ.ac.id']);
        $editor = User::factory()->editor()->create(['email' => 'editor@univ.ac.id']);

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($admin);
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        $this->post('/login', ['email' => $editor->email, 'password' => 'password'])
            ->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($editor);
    }

    public function test_login_fails_with_wrong_credentials(): void
    {
        $user = User::factory()->editor()->create(['email' => 'editor@univ.ac.id']);

        $this->from('/login')->post('/login', ['email' => $user->email, 'password' => 'salah-password'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = User::factory()->editor()->inactive()->create(['email' => 'nonaktif@univ.ac.id']);

        $this->from('/login')->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
