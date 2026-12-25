<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_receives_403_on_every_user_management_endpoint(): void
    {
        $editor = User::factory()->editor()->create();
        $target = User::factory()->editor()->create();

        $this->actingAs($editor);

        $this->get('/admin/users')->assertForbidden();
        $this->post('/admin/users', [
            'name' => 'Baru', 'email' => 'baru@univ.ac.id', 'password' => 'password123', 'role' => 'editor',
        ])->assertForbidden();
        $this->get('/admin/users/'.$target->id.'/edit')->assertForbidden();
        $this->put('/admin/users/'.$target->id, [
            'name' => 'Diubah', 'email' => $target->email, 'role' => 'editor',
        ])->assertForbidden();
        $this->delete('/admin/users/'.$target->id)->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $target->id, 'name' => $target->name]);
    }

    public function test_admin_can_list_and_manage_users(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->editor()->create();

        $this->actingAs($admin);

        $this->get('/admin/users')->assertOk();
        $this->get('/admin/users/'.$target->id.'/edit')->assertOk();

        $this->post('/admin/users', [
            'name' => 'Pengguna Baru', 'email' => 'pengguna@univ.ac.id', 'password' => 'password123',
            'role' => 'editor', 'is_active' => '1',
        ])->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['email' => 'pengguna@univ.ac.id', 'role' => 'editor', 'is_active' => true]);

        $this->put('/admin/users/'.$target->id, [
            'name' => 'Editor Diubah', 'email' => $target->email, 'password' => 'newpassword123',
            'role' => 'admin', 'is_active' => '0',
        ])->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['id' => $target->id, 'name' => 'Editor Diubah', 'role' => 'admin', 'is_active' => false]);

        $this->delete('/admin/users/'.$target->id)->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $target->id]);
    }

    public function test_admin_cannot_delete_own_account(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->delete('/admin/users/'.$admin->id)->assertRedirect();

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
