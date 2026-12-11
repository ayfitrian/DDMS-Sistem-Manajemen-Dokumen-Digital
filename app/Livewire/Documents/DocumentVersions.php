<?php

namespace App\Livewire\Documents;

use App\Models\Document;
use App\Services\DocumentVersionService;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use Livewire\WithFileUploads;

class DocumentVersions extends Component
{
    use WithFileUploads;

    public Document $document;

    public $file = null;

    public string $changeNote = '';

    public function mount(Document $document): void
    {
        Gate::authorize('view', $document);
        $this->document = $document;
    }

    public function uploadVersion(DocumentVersionService $versionService): void
    {
        Gate::authorize('uploadVersion', $this->document);

        $this->validate([
            'file' => ['required', 'file', 'mimes:pdf', 'max:' . config('ddms.max_file_size_kb', 5120)],
            'changeNote' => ['required', 'string', 'min:3', 'max:500'],
        ], [
            'file.required' => 'File PDF versi baru wajib dipilih.',
            'file.mimes' => 'File harus berformat PDF.',
            'file.max' => 'Ukuran file PDF maksimal 5 MB.',
            'changeNote.required' => 'Catatan perubahan versi wajib diisi.',
            'changeNote.min' => 'Catatan perubahan minimal 3 karakter.',
        ]);

        $version = $versionService->storeVersion(
            document: $this->document,
            file: $this->file,
            uploader: auth()->user(),
            changeNote: $this->changeNote
        );

        $this->document->refresh();
        $this->reset(['file', 'changeNote']);

        $this->dispatch('notify', type: 'success', message: "Versi v{$version->version_number} berhasil ditambahkan.");
    }

    public function render()
    {
        $user = auth()->user();
        $this->document->load(['versions.uploader']);

        return view('livewire.documents.document-versions')->layout('layouts.app', [
            'title' => 'Riwayat Versi — ' . $this->document->document_number,
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => $user->isAdmin() ? route('admin.dashboard') : route('staff.dashboard')],
                ['label' => 'Dokumen', 'url' => route('documents.index')],
                ['label' => $this->document->document_number, 'url' => route('documents.show', $this->document)],
                ['label' => 'Riwayat Versi'],
            ],
        ]);
    }
}
