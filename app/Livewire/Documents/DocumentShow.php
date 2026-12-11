<?php

namespace App\Livewire\Documents;

use App\Enums\DocumentStatus;
use App\Models\Document;
use App\Services\DocumentService;
use App\Services\DocumentVersionService;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use Livewire\WithFileUploads;

class DocumentShow extends Component
{
    use WithFileUploads;

    public Document $document;

    public ?string $pendingTransitionStatus = null;

    public string $pendingTransitionLabel = '';

    public string $transitionNote = '';

    public bool $showUploadModal = false;

    public bool $showPreviewModal = false;

    public bool $showDeleteModal = false;

    public $newFile = null;

    public string $changeNote = '';

    public function mount(Document $document): void
    {
        Gate::authorize('view', $document);
        $this->document = $document;
    }

    public function openTransitionModal(string $statusValue): void
    {
        $target = DocumentStatus::tryFrom($statusValue);
        if (! $target) {
            return;
        }

        Gate::authorize('changeStatus', [$this->document, $target]);

        $this->pendingTransitionStatus = $target->value;
        $this->pendingTransitionLabel = $this->document->status->transitionActionLabel($target);
        $this->transitionNote = '';
    }

    public function confirmTransition(DocumentService $documentService): void
    {
        if (! $this->pendingTransitionStatus) {
            return;
        }

        $target = DocumentStatus::from($this->pendingTransitionStatus);
        Gate::authorize('changeStatus', [$this->document, $target]);

        $this->validate([
            'transitionNote' => ['nullable', 'string', 'max:500'],
        ]);

        $this->document = $documentService->transitionStatus(
            document: $this->document,
            targetStatus: $target,
            actor: auth()->user(),
            note: $this->transitionNote ?: null
        );

        $this->pendingTransitionStatus = null;
        $this->pendingTransitionLabel = '';
        $this->transitionNote = '';

        $this->dispatch('notify', type: 'success', message: "Status dokumen diperbarui menjadi {$this->document->status->label()}.");
    }

    public function uploadNewVersion(DocumentVersionService $versionService): void
    {
        Gate::authorize('uploadVersion', $this->document);

        $this->validate([
            'newFile' => ['required', 'file', 'mimes:pdf', 'max:' . config('ddms.max_file_size_kb', 5120)],
            'changeNote' => ['required', 'string', 'min:3', 'max:500'],
        ], [
            'newFile.required' => 'File PDF versi baru wajib dipilih.',
            'newFile.mimes' => 'File harus berformat PDF.',
            'newFile.max' => 'Ukuran file PDF maksimal 5 MB.',
            'changeNote.required' => 'Catatan perubahan versi wajib diisi.',
            'changeNote.min' => 'Catatan perubahan minimal 3 karakter.',
        ]);

        $version = $versionService->storeVersion(
            document: $this->document,
            file: $this->newFile,
            uploader: auth()->user(),
            changeNote: $this->changeNote
        );

        $this->document->refresh();
        $this->reset(['newFile', 'changeNote', 'showUploadModal']);

        $this->dispatch('notify', type: 'success', message: "Versi v{$version->version_number} berhasil diunggah.");
    }

    public function deleteDocument(DocumentService $documentService): mixed
    {
        Gate::authorize('delete', $this->document);
        $documentService->deleteDocument($this->document, auth()->user());

        session()->flash('status', 'Dokumen draft berhasil dihapus.');

        return $this->redirectRoute('documents.index');
    }

    public function render()
    {
        $user = auth()->user();
        $this->document->load(['category', 'owner', 'latestVersion.uploader', 'versions.uploader', 'activityLogs.user']);

        $allowedTransitions = $this->document->status->allowedTransitions(
            $user->role,
            $this->document->owner_id === $user->id
        );

        return view('livewire.documents.document-show', [
            'allowedTransitions' => $allowedTransitions,
        ])->layout('layouts.app', [
            'title' => $this->document->title,
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => $user->isAdmin() ? route('admin.dashboard') : route('staff.dashboard')],
                ['label' => 'Dokumen', 'url' => route('documents.index')],
                ['label' => $this->document->document_number],
            ],
        ]);
    }
}
