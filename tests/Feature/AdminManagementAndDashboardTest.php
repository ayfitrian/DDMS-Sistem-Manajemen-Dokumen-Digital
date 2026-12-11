<?php

namespace Tests\Feature;

use App\Enums\ActivityAction;
use App\Enums\DocumentStatus;
use App\Enums\UserRole;
use App\Livewire\Admin\Categories\CategoryForm;
use App\Livewire\Admin\Categories\CategoryIndex;
use App\Livewire\Admin\Users\UserForm;
use App\Livewire\Admin\Users\UserIndex;
use App\Livewire\Dashboard\AdminDashboard;
use App\Livewire\Dashboard\StaffDashboard;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminManagementAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_edit_and_deactivate_category(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)
            ->test(CategoryForm::class)
            ->set('name', 'Peraturan Internal')
            ->set('description', 'Kategori aturan operasional')
            ->set('is_active', true)
            ->call('save')
            ->assertHasNoErrors();

        $category = DocumentCategory::where('name', 'Peraturan Internal')->firstOrFail();
        $this->assertTrue($category->is_active);

        // Kaitkan dokumen agar tidak bisa dihapus, lalu nonaktifkan via CategoryIndex
        Document::factory()->create([
            'category_id' => $category->id,
            'owner_id' => $admin->id,
        ]);
        $this->assertFalse($category->canBeDeleted());

        Livewire::actingAs($admin)
            ->test(CategoryIndex::class)
            ->call('toggleActive', $category->id);

        $this->assertFalse($category->fresh()->is_active);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'action' => ActivityAction::CategoryToggled->value,
        ]);
    }

    public function test_admin_can_create_user_change_role_and_toggle_active(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)
            ->test(UserForm::class)
            ->set('name', 'Siti Aminah')
            ->set('email', 'siti@ddms.test')
            ->set('role', UserRole::Staff->value)
            ->set('is_active', true)
            ->set('password', 'secret1234')
            ->set('password_confirmation', 'secret1234')
            ->call('save')
            ->assertHasNoErrors();

        $created = User::where('email', 'siti@ddms.test')->firstOrFail();
        $this->assertEquals(UserRole::Staff, $created->role);

        Livewire::actingAs($admin)
            ->test(UserForm::class, ['user' => $created])
            ->set('role', UserRole::Admin->value)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertEquals(UserRole::Admin, $created->fresh()->role);

        Livewire::actingAs($admin)
            ->test(UserIndex::class)
            ->call('toggleActive', $created->id);

        $this->assertFalse($created->fresh()->is_active);
    }

    public function test_dashboards_display_dynamic_database_counts(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create();
        $category = DocumentCategory::factory()->create();

        Document::factory()->create(['category_id' => $category->id, 'owner_id' => $staff->id, 'status' => DocumentStatus::Draft]);
        Document::factory()->create(['category_id' => $category->id, 'owner_id' => $staff->id, 'status' => DocumentStatus::Review]);
        Document::factory()->create(['category_id' => $category->id, 'owner_id' => $admin->id, 'status' => DocumentStatus::Approved]);
        Document::factory()->create(['category_id' => $category->id, 'owner_id' => $admin->id, 'status' => DocumentStatus::Archived]);

        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->assertViewHas('totalDocuments', 4)
            ->assertViewHas('draftCount', 1)
            ->assertViewHas('reviewCount', 1)
            ->assertViewHas('approvedCount', 1)
            ->assertViewHas('archivedCount', 1)
            ->assertViewHas('activeUsersCount', 2);

        Livewire::actingAs($staff)
            ->test(StaffDashboard::class)
            ->assertViewHas('totalOwn', 2)
            ->assertViewHas('draftCount', 1)
            ->assertViewHas('reviewCount', 1)
            ->assertViewHas('approvedCount', 0)
            ->assertViewHas('archivedCount', 0);
    }
}
