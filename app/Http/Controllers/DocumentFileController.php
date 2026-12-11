<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentVersion;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentFileController extends Controller
{
    public function download(Document $document, ?DocumentVersion $version = null): StreamedResponse
    {
        Gate::authorize('download', $document);

        $targetVersion = $this->resolveVersion($document, $version);
        $disk = config('ddms.storage_disk', 'local');

        if (! Storage::disk($disk)->exists($targetVersion->file_path)) {
            abort(404, 'Berkas dokumen tidak ditemukan di penyimpanan.');
        }

        return Storage::disk($disk)->download(
            $targetVersion->file_path,
            $targetVersion->original_filename,
            [
                'Content-Type' => 'application/pdf',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    public function preview(Document $document, ?DocumentVersion $version = null): StreamedResponse
    {
        Gate::authorize('view', $document);

        $targetVersion = $this->resolveVersion($document, $version);
        $disk = config('ddms.storage_disk', 'local');

        if (! Storage::disk($disk)->exists($targetVersion->file_path)) {
            abort(404, 'Berkas dokumen tidak ditemukan di penyimpanan.');
        }

        return Storage::disk($disk)->response(
            $targetVersion->file_path,
            $targetVersion->original_filename,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . addslashes($targetVersion->original_filename) . '"',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    private function resolveVersion(Document $document, ?DocumentVersion $version): DocumentVersion
    {
        if ($version !== null) {
            if ($version->document_id !== $document->id) {
                abort(404);
            }

            return $version;
        }

        $latest = $document->latestVersion()->first();
        if (! $latest) {
            abort(404, 'Versi dokumen tidak ditemukan.');
        }

        return $latest;
    }
}
