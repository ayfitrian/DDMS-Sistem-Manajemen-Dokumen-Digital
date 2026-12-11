<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentExportController extends Controller
{
    public function __invoke(Request $request): StreamedResponse
    {
        Gate::authorize('viewAny', Document::class);

        $user = $request->user();
        $scope = $request->query('scope', 'all');

        $query = Document::query()
            ->accessibleBy($user)
            ->with(['category', 'owner']);

        if ($scope === 'mine') {
            $query->where('owner_id', $user->id);
        }

        $query->filter([
            'search' => $request->query('search', ''),
            'category' => $request->query('category'),
            'status' => $request->query('status'),
            'owner' => $request->query('owner'),
            'date_from' => $request->query('date_from'),
            'date_to' => $request->query('date_to'),
        ]);

        $documents = $query->orderByDesc('updated_at')->get();
        $filename = 'ddms-dokumen-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($documents) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel terbaca rapi
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Nomor Dokumen',
                'Judul Dokumen',
                'Kategori',
                'Tanggal Dokumen',
                'Status',
                'Versi Terakhir',
                'Pemilik',
                'Akses Bersama',
                'Diperbarui Pada',
            ]);

            foreach ($documents as $doc) {
                fputcsv($handle, [
                    $doc->document_number,
                    $doc->title,
                    $doc->category?->name ?? '-',
                    $doc->document_date?->format('Y-m-d') ?? '-',
                    $doc->status->label(),
                    'v' . $doc->current_version,
                    $doc->owner?->name ?? '-',
                    $doc->is_shared ? 'Ya' : 'Tidak',
                    $doc->updated_at?->format('Y-m-d H:i') ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
