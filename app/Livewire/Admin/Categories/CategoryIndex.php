<?php

namespace App\Livewire\Admin\Categories;

use App\Enums\ActivityAction;
use App\Models\DocumentCategory;
use App\Services\ActivityLogService;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class CategoryIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $status = '';

    public function mount(): void
    {
        Gate::authorize('manage', DocumentCategory::class);
    }

    public function updated($property): void
    {
        if (in_array($property, ['search', 'status'], true)) {
            $this->resetPage();
        }
    }

    public function toggleActive(int $categoryId, ActivityLogService $activityLogService): void
    {
        $category = DocumentCategory::query()->findOrFail($categoryId);
        Gate::authorize('toggle', $category);

        $category->update([
            'is_active' => ! $category->is_active,
        ]);

        $statusLabel = $category->is_active ? 'diaktifkan' : 'dinonaktifkan';
        $activityLogService->log(
            action: ActivityAction::CategoryToggled,
            description: "Kategori '{$category->name}' {$statusLabel}.",
            user: auth()->user()
        );

        $this->dispatch('notify', type: 'success', message: "Kategori {$category->name} berhasil {$statusLabel}.");
    }

    public function render()
    {
        $categories = DocumentCategory::query()
            ->withCount('documents')
            ->when(trim($this->search) !== '', function ($q) {
                $term = trim($this->search);
                $q->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', "%{$term}%")
                        ->orWhere('description', 'like', "%{$term}%");
                });
            })
            ->when($this->status !== '', function ($q) {
                $q->where('is_active', $this->status === 'active');
            })
            ->orderBy('name')
            ->paginate(15);

        return view('livewire.admin.categories.category-index', [
            'categories' => $categories,
        ])->layout('layouts.app', [
            'title' => 'Manajemen Kategori',
            'breadcrumbs' => [
                ['label' => 'Dashboard Admin', 'url' => route('admin.dashboard')],
                ['label' => 'Manajemen Kategori'],
            ],
        ]);
    }
}
