<?php

namespace App\Services;

use App\Enums\ActivityAction;
use App\Enums\DocumentStatus;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DocumentService
{
    public function __construct(
        private readonly DocumentVersionService $versionService,
        private readonly ActivityLogService $activityLogService,
    ) {}

    public function generateDocumentNumber(): string
    {
        $prefix = strtoupper((string) config('ddms.document_number_prefix', 'DOC'));
        $period = now()->format('Y/m');
        $pattern = "{$prefix}/{$period}/";

        $lastNumber = Document::withTrashed()
            ->where('document_number', 'like', $pattern . '%')
            ->orderByDesc('document_number')
            ->value('document_number');

        $sequence = 1;
        if ($lastNumber && preg_match('/(\d+)$/', $lastNumber, $matches)) {
            $sequence = ((int) $matches[1]) + 1;
        }

        do {
            $candidate = $pattern . str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
            $exists = Document::withTrashed()->where('document_number', $candidate)->exists();
            $sequence++;
        } while ($exists);

        return $candidate;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createDocument(array $data, UploadedFile $file, User $owner): Document
    {
        $category = DocumentCategory::query()->find($data['category_id']);
        if (! $category || ! $category->is_active) {
            throw ValidationException::withMessages([
                'category_id' => 'Kategori yang dipilih tidak tersedia atau sedang nonaktif.',
            ]);
        }

        $requestedStatus = isset($data['status'])
            ? DocumentStatus::tryFrom((string) $data['status']) ?? DocumentStatus::Draft
            : DocumentStatus::Draft;

        if (! in_array($requestedStatus, [DocumentStatus::Draft, DocumentStatus::Review], true)) {
            throw ValidationException::withMessages([
                'status' => 'Dokumen baru hanya dapat disimpan sebagai Draft atau dikirim ke Review.',
            ]);
        }

        $this->versionService->validatePdfFile($file);

        return DB::transaction(function () use ($data, $file, $owner, $requestedStatus) {
            $documentNumber = trim((string) ($data['document_number'] ?? ''));
            if ($documentNumber === '') {
                $documentNumber = $this->generateDocumentNumber();
            }

            if (Document::withTrashed()->where('document_number', $documentNumber)->exists()) {
                throw ValidationException::withMessages([
                    'document_number' => 'Nomor dokumen sudah digunakan. Silakan gunakan nomor lain.',
                ]);
            }

            $document = Document::create([
                'document_number' => $documentNumber,
                'title' => trim((string) $data['title']),
                'category_id' => (int) $data['category_id'],
                'owner_id' => $owner->id,
                'document_date' => $data['document_date'],
                'description' => $data['description'] ?? null,
                'status' => $requestedStatus,
                'is_shared' => (bool) ($data['is_shared'] ?? false),
                'current_version' => 1,
            ]);

            $version = $this->versionService->storeVersion(
                document: $document,
                file: $file,
                uploader: $owner,
                changeNote: $data['change_note'] ?? 'Unggahan dokumen awal.',
                logActivity: false
            );

            $this->activityLogService->log(
                action: ActivityAction::DocumentCreated,
                description: "Membuat dokumen {$document->document_number} ({$document->title}) dengan status {$requestedStatus->label()} dan file {$version->original_filename} (v1).",
                user: $owner,
                document: $document
            );

            return $document->fresh(['category', 'owner', 'latestVersion']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateMetadata(
        Document $document,
        array $data,
        User $actor,
        ?UploadedFile $newFile = null,
        ?string $changeNote = null,
    ): Document {
        $categoryId = (int) $data['category_id'];
        $category = DocumentCategory::query()->find($categoryId);
        if (! $category || (! $category->is_active && $categoryId !== $document->category_id)) {
            throw ValidationException::withMessages([
                'category_id' => 'Kategori yang dipilih sedang nonaktif.',
            ]);
        }

        $documentNumber = trim((string) $data['document_number']);
        $duplicate = Document::withTrashed()
            ->where('document_number', $documentNumber)
            ->where('id', '!=', $document->id)
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'document_number' => 'Nomor dokumen sudah digunakan oleh dokumen lain.',
            ]);
        }

        if ($newFile !== null) {
            $this->versionService->validatePdfFile($newFile);
        }

        return DB::transaction(function () use ($document, $data, $documentNumber, $categoryId, $actor, $newFile, $changeNote) {
            $document->fill([
                'document_number' => $documentNumber,
                'title' => trim((string) $data['title']),
                'category_id' => $categoryId,
                'document_date' => $data['document_date'],
                'description' => $data['description'] ?? null,
                'is_shared' => (bool) ($data['is_shared'] ?? false),
            ]);

            $dirty = $document->isDirty();
            $document->save();

            if ($dirty) {
                $this->activityLogService->log(
                    action: ActivityAction::DocumentUpdated,
                    description: "Memperbarui metadata dokumen {$document->document_number} ({$document->title}).",
                    user: $actor,
                    document: $document
                );
            }

            if ($newFile !== null) {
                $this->versionService->storeVersion(
                    document: $document,
                    file: $newFile,
                    uploader: $actor,
                    changeNote: $changeNote ?: 'Pembaruan file melalui edit dokumen.'
                );
            }

            return $document->fresh(['category', 'owner', 'latestVersion']);
        });
    }

    public function transitionStatus(
        Document $document,
        DocumentStatus $targetStatus,
        User $actor,
        ?string $note = null,
    ): Document {
        $currentStatus = $document->status;
        $isOwner = $document->owner_id === $actor->id;

        if (! $currentStatus->canTransitionTo($targetStatus, $actor->role, $isOwner)) {
            throw ValidationException::withMessages([
                'status' => "Transisi status dari {$currentStatus->label()} ke {$targetStatus->label()} tidak diizinkan.",
            ]);
        }

        return DB::transaction(function () use ($document, $currentStatus, $targetStatus, $actor, $note) {
            $document->update([
                'status' => $targetStatus,
            ]);

            $action = match ($targetStatus) {
                DocumentStatus::Archived => ActivityAction::DocumentArchived,
                DocumentStatus::Approved => $currentStatus === DocumentStatus::Archived
                    ? ActivityAction::DocumentRestored
                    : ActivityAction::StatusChanged,
                default => ActivityAction::StatusChanged,
            };

            $suffix = $note ? " Catatan: {$note}" : '';
            $description = match ($action) {
                ActivityAction::DocumentArchived => "Mengarsipkan dokumen {$document->document_number} ({$document->title}).{$suffix}",
                ActivityAction::DocumentRestored => "Memulihkan dokumen {$document->document_number} dari arsip ke status Approved.{$suffix}",
                default => "Mengubah status dokumen {$document->document_number} dari {$currentStatus->label()} menjadi {$targetStatus->label()}.{$suffix}",
            };

            $this->activityLogService->log(
                action: $action,
                description: $description,
                user: $actor,
                document: $document
            );

            return $document->fresh();
        });
    }

    public function deleteDocument(Document $document, User $actor): void
    {
        if ($document->status !== DocumentStatus::Draft) {
            throw ValidationException::withMessages([
                'status' => 'Hanya dokumen berstatus Draft yang dapat dihapus.',
            ]);
        }

        DB::transaction(function () use ($document, $actor) {
            $number = $document->document_number;
            $title = $document->title;

            $document->delete();

            $this->activityLogService->log(
                action: ActivityAction::DocumentDeleted,
                description: "Menghapus dokumen draft {$number} ({$title}).",
                user: $actor,
                document: $document
            );
        });
    }
}
