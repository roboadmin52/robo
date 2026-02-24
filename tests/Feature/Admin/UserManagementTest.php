<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Database\Seeders\RoleSeeder;
use Database\Seeders\PermissionSeeder;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->seed(PermissionSeeder::class);
    }

    public function test_admin_can_view_users_list()
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $response = $this->actingAs($admin)->get(route('admin.users.index'));

        $response->assertStatus(200);
        $response->assertSee($admin->name);
    }

    public function test_non_admin_cannot_view_users_list()
    {
        $user = User::factory()->create();
        $user->assignRole('Client');

        $response = $this->actingAs($user)->get(route('admin.users.index'));

        $response->assertStatus(403);
    }

    public function test_admin_can_edit_user()
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $user = User::factory()->create();

        $response = $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => 'Updated Name',
            'email' => $user->email,
            'phone' => '+971501234567',
            'gender' => 'Male',
            'nationality' => 'Emirati',
            'role' => 'Staff',
            'is_active' => 0,
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertEquals('Updated Name', $user->fresh()->name);
        $this->assertTrue($user->fresh()->hasRole('Staff'));
        $this->assertFalse((bool)$user->fresh()->is_active);
    }
}
