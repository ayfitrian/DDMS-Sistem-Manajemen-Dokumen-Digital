<?php

namespace Tests\Feature;

use App\Enums\ActivityAction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_login_and_is_redirected_to_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@ddms.test',
            'password' => bcrypt('password'),
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'admin@ddms.test',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'action' => ActivityAction::Login->value,
        ]);
    }

    public function test_staff_can_login_and_is_redirected_to_staff_dashboard(): void
    {
        $staff = User::factory()->staff()->create([
            'email' => 'staff@ddms.test',
            'password' => bcrypt('password'),
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'staff@ddms.test',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('staff.dashboard'));
        $this->assertAuthenticatedAs($staff);
    }

    public function test_invalid_login_is_rejected(): void
    {
        User::factory()->staff()->create([
            'email' => 'staff@ddms.test',
            'password' => bcrypt('password'),
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'staff@ddms.test',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login(): void
    {
        User::factory()->staff()->inactive()->create([
            'email' => 'nonaktif@ddms.test',
            'password' => bcrypt('password'),
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'nonaktif@ddms.test',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_logout_logs_activity_and_clears_session(): void
    {
        $staff = User::factory()->staff()->create();

        $response = $this->actingAs($staff)->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $staff->id,
            'action' => ActivityAction::Logout->value,
        ]);
    }

    public function test_staff_cannot_access_admin_routes(): void
    {
        $staff = User::factory()->staff()->create();

        $this->actingAs($staff)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($staff)->get(route('admin.categories.index'))->assertForbidden();
        $this->actingAs($staff)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($staff)->get(route('admin.activity-logs'))->assertForbidden();
    }

    public function test_guest_cannot_access_protected_pages(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Masuk ke Sistem');
        $this->get(route('documents.index'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('staff.dashboard'))->assertRedirect(route('login'));
    }

    public function test_authenticated_admin_and_staff_pages_render_without_errors(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('documents.index'))->assertOk();
        $this->actingAs($admin)->get(route('documents.mine'))->assertOk();
        $this->actingAs($admin)->get(route('documents.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.categories.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.activity-logs'))->assertOk();
        $this->actingAs($admin)->get(route('profile.edit'))->assertOk();

        $this->actingAs($staff)->get(route('staff.dashboard'))->assertOk();
        $this->actingAs($staff)->get(route('documents.index'))->assertOk();
        $this->actingAs($staff)->get(route('documents.mine'))->assertOk();
        $this->actingAs($staff)->get(route('documents.create'))->assertOk();
        $this->actingAs($staff)->get(route('profile.edit'))->assertOk();
    }
}
