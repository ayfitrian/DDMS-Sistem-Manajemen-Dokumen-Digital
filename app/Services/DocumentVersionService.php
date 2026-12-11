<?php

namespace App\Services;

use App\Enums\ActivityAction;
use App\Models\Document;
use App\Models\DocumentVersion;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class DocumentVersionService
{
    public function __construct(
        private readonly ActivityLogService $activityLogService
    ) {}

    public function validatePdfFile(UploadedFile $file): void
    {
        $maxBytes = (int) config('ddms.max_file_size_kb', 5120) * 1024;
        if ($file->getSize() > $maxBytes) {
            throw ValidationException::withMessages([
                'file' => 'Ukuran file PDF maksimal 5 MB.',
            ]);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $mime = strtolower((string) $file->getMimeType());
        if ($extension !== 'pdf' || ! in_array($mime, ['application/pdf', 'application/x-pdf'], true)) {
            throw ValidationException::withMessages([
                'file' => 'Hanya file dengan format PDF yang diperbolehkan.',
            ]);
        }

        $handle = @fopen($file->getRealPath(), 'rb');
        $header = $handle ? fread($handle, 5) : false;
        if ($handle) {
            fclose($handle);
        }

        if ($header !== '%PDF-') {
            throw ValidationException::withMessages([
                'file' => 'Isi file bukan dokumen PDF yang valid.',
            ]);
        }
    }

    public function storeVersion(
        Document $document,
        UploadedFile $file,
        User $uploader,
        ?string $changeNote = null,
        bool $logActivity = true,
    ): DocumentVersion {
        $this->validatePdfFile($file);

        $disk = config('ddms.storage_disk', 'local');
        $directory = trim((string) config('ddms.storage_directory', 'documents'), '/') . '/' . $document->id;
        $storedFilename = Str::uuid()->toString() . '.pdf';
        $storedPath = $file->storeAs($directory, $storedFilename, $disk);

        if (! $storedPath) {
            throw ValidationException::withMessages([
                'file' => 'Gagal menyimpan file dokumen ke penyimpanan privat.',
            ]);
        }

        try {
            return DB::transaction(function () use ($document, $file, $uploader, $changeNote, $storedPath, $logActivity) {
                $lockedDocument = Document::query()->lockForUpdate()->findOrFail($document->id);
                $maxVersion = (int) DocumentVersion::query()
                    ->where('document_id', $lockedDocument->id)
                    ->max('version_number');

                $nextVersion = $maxVersion + 1;

                $version = DocumentVersion::create([
                    'document_id' => $lockedDocument->id,
                    'version_number' => $nextVersion,
                    'file_path' => $storedPath,
                    'original_filename' => $file->getClientOriginalName(),
                    'mime_type' => 'application/pdf',
                    'file_size' => (int) $file->getSize(),
                    'uploaded_by' => $uploader->id,
                    'change_note' => $changeNote ?: ($nextVersion === 1 ? 'Unggahan dokumen awal.' : 'Pembaruan file dokumen.'),
                    'created_at' => now(),
                ]);

                $lockedDocument->update([
                    'current_version' => $nextVersion,
                ]);

                if ($logActivity) {
                    $action = $nextVersion === 1
                        ? ActivityAction::FileUploaded
                        : ActivityAction::VersionUploaded;

                    $this->activityLogService->log(
                        action: $action,
                        description: "Mengunggah versi v{$nextVersion} ({$version->original_filename}) pada dokumen {$lockedDocument->document_number}.",
                        user: $uploader,
                        document: $lockedDocument
                    );
                }

                return $version;
            });
        } catch (Throwable $e) {
            Storage::disk($disk)->delete($storedPath);
            throw $e;
        }
    }
}
