<?php

namespace App\Livewire\Documents;

use App\Enums\DocumentStatus;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Services\DocumentService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class DocumentForm extends Component
{
    use WithFileUploads;

    public ?Document $document = null;

    public bool $isEdit = false;

    public string $document_number = '';

    public string $title = '';

    public string $category_id = '';

    public string $document_date = '';

    public string $description = '';

    public string $status = 'draft';

    public bool $is_shared = false;

    public $file = null;

    public string $change_note = '';

    public function mount(?Document $document = null, DocumentService $documentService = null): void
    {
        if ($document && $document->exists) {
            Gate::authorize('update', $document);
            $this->document = $document;
            $this->isEdit = true;
            $this->document_number = $document->document_number;
            $this->title = $document->title;
            $this->category_id = (string) $document->category_id;
            $this->document_date = $document->document_date?->format('Y-m-d') ?? now()->format('Y-m-d');
            $this->description = (string) ($document->description ?? '');
            $this->status = $document->status->value;
            $this->is_shared = (bool) $document->is_shared;
        } else {
            Gate::authorize('create', Document::class);
            $this->document_date = now()->format('Y-m-d');
            $this->document_number = ($documentService ?? app(DocumentService::class))->generateDocumentNumber();
        }
    }

    public function generateNumber(DocumentService $documentService): void
    {
        $this->document_number = $documentService->generateDocumentNumber();
    }

    public function save(DocumentService $documentService): mixed
    {
        $user = auth()->user();

        $rules = [
            'document_number' => [
                'required',
                'string',
                'max:100',
                Rule::unique('documents', 'document_number')->ignore($this->document?->id),
            ],
            'title' => ['required', 'string', 'min:3', 'max:150'],
            'category_id' => ['required', 'integer', 'exists:document_categories,id'],
            'document_date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_shared' => ['boolean'],
            'change_note' => ['nullable', 'string', 'max:500'],
        ];

        if ($this->isEdit) {
            $rules['file'] = ['nullable', 'file', 'mimes:pdf', 'max:' . config('ddms.max_file_size_kb', 5120)];
        } else {
            $rules['file'] = ['required', 'file', 'mimes:pdf', 'max:' . config('ddms.max_file_size_kb', 5120)];
            $rules['status'] = ['required', Rule::in([DocumentStatus::Draft->value, DocumentStatus::Review->value])];
        }

        $validated = $this->validate($rules, [
            'document_number.required' => 'Nomor dokumen wajib diisi.',
            'document_number.unique' => 'Nomor dokumen sudah digunakan.',
            'title.required' => 'Judul dokumen wajib diisi.',
            'title.min' => 'Judul dokumen minimal 3 karakter.',
            'title.max' => 'Judul dokumen maksimal 150 karakter.',
            'category_id.required' => 'Kategori dokumen wajib dipilih.',
            'document_date.required' => 'Tanggal dokumen wajib diisi.',
            'description.max' => 'Deskripsi maksimal 1.000 karakter.',
            'file.required' => 'File PDF dokumen wajib diunggah.',
            'file.mimes' => 'File yang diunggah harus berformat PDF.',
            'file.max' => 'Ukuran file PDF maksimal 5 MB.',
        ]);

        if ($this->isEdit) {
            Gate::authorize('update', $this->document);
            $saved = $documentService->updateMetadata(
                document: $this->document,
                data: $validated,
                actor: $user,
                newFile: $this->file,
                changeNote: $this->change_note ?: null
            );

            session()->flash('status', 'Dokumen berhasil diperbarui.');

            return $this->redirectRoute('documents.show', $saved);
        }

        Gate::authorize('create', Document::class);
        $created = $documentService->createDocument(
            data: $validated,
            file: $this->file,
            owner: $user
        );

        session()->flash('status', 'Dokumen berhasil disimpan.');

        return $this->redirectRoute('documents.show', $created);
    }

    public function render()
    {
        $user = auth()->user();

        $categories = DocumentCategory::query()
            ->when(
                $this->isEdit && $this->document,
                fn ($q) => $q->where('is_active', true)->orWhere('id', $this->document->category_id),
                fn ($q) => $q->where('is_active', true)
            )
            ->orderBy('name')
            ->get();

        $pageTitle = $this->isEdit ? 'Edit Dokumen' : 'Tambah Dokumen';

        $breadcrumbs = [
            ['label' => 'Dashboard', 'url' => $user->isAdmin() ? route('admin.dashboard') : route('staff.dashboard')],
            ['label' => 'Dokumen', 'url' => route('documents.index')],
        ];
        if ($this->isEdit && $this->document) {
            $breadcrumbs[] = ['label' => $this->document->document_number, 'url' => route('documents.show', $this->document)];
        }
        $breadcrumbs[] = ['label' => $pageTitle];

        return view('livewire.documents.document-form', [
            'categories' => $categories,
        ])->layout('layouts.app', [
            'title' => $pageTitle,
            'breadcrumbs' => $breadcrumbs,
        ]);
    }
}
