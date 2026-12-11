<?php

namespace App\Livewire\Admin;

use App\Enums\ActivityAction;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ActivityLogIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $userId = '';

    #[Url(except: '')]
    public string $action = '';

    #[Url(except: '')]
    public string $dateFrom = '';

    #[Url(except: '')]
    public string $dateTo = '';

    public function mount(): void
    {
        Gate::authorize('viewAny', ActivityLog::class);
    }

    public function updated($property): void
    {
        if (in_array($property, ['search', 'userId', 'action', 'dateFrom', 'dateTo'], true)) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'userId', 'action', 'dateFrom', 'dateTo']);
        $this->resetPage();
    }

    public function render()
    {
        $logs = ActivityLog::query()
            ->with(['user', 'document'])
            ->when(trim($this->search) !== '', function ($q) {
                $term = trim($this->search);
                $q->where(function ($sub) use ($term) {
                    $sub->where('description', 'like', "%{$term}%")
                        ->orWhere('ip_address', 'like', "%{$term}%");
                });
            })
            ->when($this->userId !== '', fn ($q) => $q->where('user_id', $this->userId))
            ->when($this->action !== '', fn ($q) => $q->where('action', $this->action))
            ->when($this->dateFrom !== '', fn ($q) => $q->whereDate('created_at', '>=', $this->dateFrom))
            ->when($this->dateTo !== '', fn ($q) => $q->whereDate('created_at', '<=', $this->dateTo))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(20);

        return view('livewire.admin.activity-log-index', [
            'logs' => $logs,
            'users' => User::query()->orderBy('name')->get(['id', 'name']),
            'actions' => ActivityAction::cases(),
        ])->layout('layouts.app', [
            'title' => 'Activity Log',
            'breadcrumbs' => [
                ['label' => 'Dashboard Admin', 'url' => route('admin.dashboard')],
                ['label' => 'Activity Log'],
            ],
        ]);
    }
}
