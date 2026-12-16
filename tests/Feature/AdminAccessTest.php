<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_gets_403_on_user_management(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);

        $response = $this->actingAs($editor)->get(route('admin.users.index'));

        $response->assertForbidden();
    }

    public function test_editor_gets_403_on_admin_only_module(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);

        $response = $this->actingAs($editor)->get(route('admin.facilities.index'));

        $response->assertForbidden();
    }

    public function test_editor_can_access_post_management(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR]);

        $response = $this->actingAs($editor)->get(route('admin.posts.index'));

        $response->assertOk();
    }

    public function test_admin_can_access_user_management(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $response = $this->actingAs($admin)->get(route('admin.users.index'));

        $response->assertOk();
    }

    public function test_guest_is_redirected_to_login_for_admin(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('login'));
    }
}
