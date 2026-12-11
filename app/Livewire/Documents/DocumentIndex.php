<?php

namespace App\Livewire\Documents;

use App\Enums\DocumentStatus;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\User;
use App\Services\DocumentService;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class DocumentIndex extends Component
{
    use WithPagination;

    public bool $mineOnly = false;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $category = '';

    #[Url(except: '')]
    public string $status = '';

    #[Url(except: '')]
    public string $owner = '';

    #[Url(except: '')]
    public string $dateFrom = '';

    #[Url(except: '')]
    public string $dateTo = '';

    #[Url(except: 'updated_at')]
    public string $sortField = 'updated_at';

    #[Url(except: 'desc')]
    public string $sortDirection = 'desc';

    public ?int $confirmDeleteId = null;

    public string $confirmDeleteNumber = '';

    public function mount(): void
    {
        $this->mineOnly = request()->routeIs('documents.mine');
    }

    public function updated($property): void
    {
        if (in_array($property, ['search', 'category', 'status', 'owner', 'dateFrom', 'dateTo'], true)) {
            $this->resetPage();
        }
    }

    public function sortBy(string $field): void
    {
        $allowed = ['document_number', 'title', 'document_date', 'status', 'updated_at'];
        if (! in_array($field, $allowed, true)) {
            return;
        }

        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'category', 'status', 'owner', 'dateFrom', 'dateTo']);
        $this->sortField = 'updated_at';
        $this->sortDirection = 'desc';
        $this->resetPage();
    }

    public function confirmDelete(int $documentId): void
    {
        $document = Document::query()->findOrFail($documentId);
        Gate::authorize('delete', $document);

        $this->confirmDeleteId = $document->id;
        $this->confirmDeleteNumber = $document->document_number;
    }

    public function deleteDocument(DocumentService $documentService): void
    {
        if (! $this->confirmDeleteId) {
            return;
        }

        $document = Document::query()->findOrFail($this->confirmDeleteId);
        Gate::authorize('delete', $document);

        $documentService->deleteDocument($document, auth()->user());

        $this->confirmDeleteId = null;
        $this->confirmDeleteNumber = '';

        $this->dispatch('notify', type: 'success', message: 'Dokumen draft berhasil dihapus.');
    }

    public function render()
    {
        $user = auth()->user();

        $allowedSortFields = ['document_number', 'title', 'document_date', 'status', 'updated_at'];
        $sortField = in_array($this->sortField, $allowedSortFields, true) ? $this->sortField : 'updated_at';
        $sortDirection = $this->sortDirection === 'asc' ? 'asc' : 'desc';

        $query = Document::query()
            ->accessibleBy($user)
            ->with(['category', 'owner', 'latestVersion']);

        if ($this->mineOnly) {
            $query->where('owner_id', $user->id);
        }

        $query->filter([
            'search' => $this->search,
            'category' => $this->category,
            'status' => $this->status,
            'owner' => $this->mineOnly ? null : $this->owner,
            'date_from' => $this->dateFrom,
            'date_to' => $this->dateTo,
        ]);

        $documents = $query
            ->orderBy($sortField, $sortDirection)
            ->paginate((int) config('ddms.per_page', 15));

        $categories = DocumentCategory::query()->orderBy('name')->get();

        $owners = $this->mineOnly
            ? collect()
            : User::query()->orderBy('name')->get(['id', 'name']);

        $pageTitle = $this->mineOnly
            ? 'Dokumen Saya'
            : ($user->isAdmin() ? 'Semua Dokumen' : 'Dokumen yang Diizinkan');

        $exportParams = array_filter([
            'scope' => $this->mineOnly ? 'mine' : 'all',
            'search' => $this->search,
            'category' => $this->category,
            'status' => $this->status,
            'owner' => $this->mineOnly ? null : $this->owner,
            'date_from' => $this->dateFrom,
            'date_to' => $this->dateTo,
        ], fn ($v) => $v !== null && $v !== '');

        return view('livewire.documents.document-index', [
            'documents' => $documents,
            'categories' => $categories,
            'owners' => $owners,
            'statuses' => DocumentStatus::cases(),
            'pageTitle' => $pageTitle,
            'exportParams' => $exportParams,
        ])->layout('layouts.app', [
            'title' => $pageTitle,
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => $user->isAdmin() ? route('admin.dashboard') : route('staff.dashboard')],
                ['label' => $pageTitle],
            ],
        ]);
    }
}
