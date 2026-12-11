<?php

namespace App\Livewire\Admin\Users;

use App\Enums\ActivityAction;
use App\Enums\UserRole;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class UserIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $role = '';

    #[Url(except: '')]
    public string $status = '';

    public function mount(): void
    {
        Gate::authorize('viewAny', User::class);
    }

    public function updated($property): void
    {
        if (in_array($property, ['search', 'role', 'status'], true)) {
            $this->resetPage();
        }
    }

    public function toggleActive(int $userId, ActivityLogService $activityLogService): void
    {
        $target = User::query()->findOrFail($userId);

        if ($target->id === auth()->id()) {
            $this->dispatch('notify', type: 'error', message: 'Anda tidak dapat menonaktifkan akun Anda sendiri.');

            return;
        }

        Gate::authorize('toggle', $target);

        $target->update([
            'is_active' => ! $target->is_active,
        ]);

        $statusLabel = $target->is_active ? 'diaktifkan' : 'dinonaktifkan';
        $activityLogService->log(
            action: ActivityAction::UserToggled,
            description: "Akun pengguna {$target->name} ({$target->email}) {$statusLabel}.",
            user: auth()->user()
        );

        $this->dispatch('notify', type: 'success', message: "Akun {$target->name} berhasil {$statusLabel}.");
    }

    public function render()
    {
        $users = User::query()
            ->withCount('documents')
            ->when(trim($this->search) !== '', function ($q) {
                $term = trim($this->search);
                $q->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%");
                });
            })
            ->when($this->role !== '', fn ($q) => $q->where('role', $this->role))
            ->when($this->status !== '', fn ($q) => $q->where('is_active', $this->status === 'active'))
            ->orderBy('name')
            ->paginate(15);

        return view('livewire.admin.users.user-index', [
            'users' => $users,
            'roles' => UserRole::cases(),
        ])->layout('layouts.app', [
            'title' => 'Manajemen Pengguna',
            'breadcrumbs' => [
                ['label' => 'Dashboard Admin', 'url' => route('admin.dashboard')],
                ['label' => 'Manajemen Pengguna'],
            ],
        ]);
    }
}
