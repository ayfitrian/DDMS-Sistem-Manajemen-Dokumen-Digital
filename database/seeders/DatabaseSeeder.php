<?php

namespace Database\Seeders;

use App\Enums\ActivityAction;
use App\Enums\DocumentStatus;
use App\Enums\UserRole;
use App\Models\ActivityLog;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\DocumentVersion;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with realistic fictional demo data.
     */
    public function run(): void
    {
        $disk = config('ddms.storage_disk', 'local');

        $admin = User::updateOrCreate(
            ['email' => 'admin@ddms.test'],
            [
                'name' => 'Administrator DDMS',
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $staff = User::updateOrCreate(
            ['email' => 'staff@ddms.test'],
            [
                'name' => 'Rina Kusuma',
                'password' => Hash::make('password'),
                'role' => UserRole::Staff,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $staffTwo = User::updateOrCreate(
            ['email' => 'budi.santoso@ddms.test'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => UserRole::Staff,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'dewi.lestari@ddms.test'],
            [
                'name' => 'Dewi Lestari',
                'password' => Hash::make('password'),
                'role' => UserRole::Staff,
                'is_active' => false,
                'email_verified_at' => now(),
            ]
        );

        $categories = [
            [
                'name' => 'Surat Keputusan',
                'description' => 'Dokumen penetapan dan keputusan internal operasional.',
                'is_active' => true,
            ],
            [
                'name' => 'Nota Dinas',
                'description' => 'Korespondensi dan penyampaian arahan antarunit kerja.',
                'is_active' => true,
            ],
            [
                'name' => 'Laporan Operasional',
                'description' => 'Laporan berkala kegiatan administrasi dan rekapitulasi kerja.',
                'is_active' => true,
            ],
            [
                'name' => 'Standar Operasional Prosedur',
                'description' => 'Panduan prosedur baku pelaksanaan tugas administrasi.',
                'is_active' => true,
            ],
            [
                'name' => 'Dokumen Kepegawaian',
                'description' => 'Arsip administrasi penugasan dan jadwal personel internal.',
                'is_active' => true,
            ],
            [
                'name' => 'Arsip Rapat Lama',
                'description' => 'Kategori arsip notulensi lama yang sudah dinonaktifkan.',
                'is_active' => false,
            ],
        ];

        $categoryMap = [];
        foreach ($categories as $cat) {
            $model = DocumentCategory::updateOrCreate(
                ['name' => $cat['name']],
                [
                    'description' => $cat['description'],
                    'is_active' => $cat['is_active'],
                ]
            );
            $categoryMap[$cat['name']] = $model;
        }

        if (Document::withTrashed()->count() > 0) {
            DocumentVersion::query()->with('document')->chunkById(50, function ($versions) use ($disk) {
                foreach ($versions as $version) {
                    if ($version->document && ! Storage::disk($disk)->exists($version->file_path)) {
                        $pdfBinary = $this->generateSamplePdf(
                            $version->document->document_number,
                            $version->document->title,
                            $version->version_number,
                            $version->change_note ?? 'Berkas demonstrasi.'
                        );
                        Storage::disk($disk)->put($version->file_path, $pdfBinary);
                    }
                }
            });

            return;
        }

        $demoDocs = [
            [
                'document_number' => 'DOC/2026/12/0001',
                'title' => 'Pedoman Tata Kelola Arsip Digital Tahun 2026',
                'category' => 'Standar Operasional Prosedur',
                'owner' => $admin,
                'document_date' => '2026-12-01',
                'description' => 'Standar penamaan file, klasifikasi kategori, dan retensi arsip dokumen internal.',
                'status' => DocumentStatus::Approved,
                'is_shared' => true,
                'versions' => [
                    ['uploader' => $admin, 'filename' => 'pedoman-arsip-v1.pdf', 'note' => 'Draf awal pedoman arsip digital.'],
                    ['uploader' => $admin, 'filename' => 'pedoman-arsip-v2.pdf', 'note' => 'Penambahan ketentuan keamanan penyimpanan privat.'],
                    ['uploader' => $admin, 'filename' => 'pedoman-arsip-final.pdf', 'note' => 'Finalisasi lampiran struktur penomoran dokumen.'],
                ],
            ],
            [
                'document_number' => 'DOC/2026/12/0002',
                'title' => 'Nota Dinas Jadwal Inventarisasi Aset Triwulan IV',
                'category' => 'Nota Dinas',
                'owner' => $staff,
                'document_date' => '2026-12-03',
                'description' => 'Pemberitahuan pelaksanaan pencatatan inventaris perangkat administrasi kantor.',
                'status' => DocumentStatus::Review,
                'is_shared' => true,
                'versions' => [
                    ['uploader' => $staff, 'filename' => 'nd-inventaris-q4-v1.pdf', 'note' => 'Unggahan awal nota dinas.'],
                    ['uploader' => $staff, 'filename' => 'nd-inventaris-q4-revisi.pdf', 'note' => 'Perbaikan jadwal ruangan dan daftar penanggung jawab.'],
                ],
            ],
            [
                'document_number' => 'DOC/2026/12/0003',
                'title' => 'Laporan Rekapitulasi Administrasi Surat Masuk November 2026',
                'category' => 'Laporan Operasional',
                'owner' => $staff,
                'document_date' => '2026-12-04',
                'description' => 'Ringkasan volume dokumen masuk dan distribusi ke masing-masing unit selama November.',
                'status' => DocumentStatus::Draft,
                'is_shared' => false,
                'versions' => [
                    ['uploader' => $staff, 'filename' => 'laporan-surat-nov-2026.pdf', 'note' => 'Versi awal laporan bulanan.'],
                ],
            ],
            [
                'document_number' => 'DOC/2026/12/0004',
                'title' => 'Surat Keputusan Penunjukan Tim Digitalisasi Arsip',
                'category' => 'Surat Keputusan',
                'owner' => $admin,
                'document_date' => '2026-11-28',
                'description' => 'Penetapan susunan tim pelaksana migrasi arsip fisik ke sistem dokumen digital.',
                'status' => DocumentStatus::Approved,
                'is_shared' => true,
                'versions' => [
                    ['uploader' => $admin, 'filename' => 'sk-tim-digitalisasi.pdf', 'note' => 'Dokumen SK resmi internal (fiktif demo).'],
                ],
            ],
            [
                'document_number' => 'DOC/2026/12/0005',
                'title' => 'Rancangan Jadwal Piket Layanan Administrasi Desember',
                'category' => 'Dokumen Kepegawaian',
                'owner' => $staff,
                'document_date' => '2026-12-05',
                'description' => 'Usulan pembagian jadwal piket administrasi harian selama bulan Desember 2026.',
                'status' => DocumentStatus::Draft,
                'is_shared' => false,
                'versions' => [
                    ['uploader' => $staff, 'filename' => 'jadwal-piket-desember-draft.pdf', 'note' => 'Draf awal untuk pengecekan internal.'],
                ],
            ],
            [
                'document_number' => 'DOC/2026/11/0014',
                'title' => 'Laporan Evaluasi Pengelolaan Dokumen Semester I',
                'category' => 'Laporan Operasional',
                'owner' => $staffTwo,
                'document_date' => '2026-07-15',
                'description' => 'Hasil evaluasi efektivitas temu kembali arsip pada semester pertama tahun berjalan.',
                'status' => DocumentStatus::Archived,
                'is_shared' => true,
                'versions' => [
                    ['uploader' => $staffTwo, 'filename' => 'evaluasi-semester-1.pdf', 'note' => 'Laporan final semester I yang telah diarsipkan.'],
                ],
            ],
            [
                'document_number' => 'DOC/2026/12/0006',
                'title' => 'Nota Dinas Permintaan Pembaruan Data Pegawai Unit Umum',
                'category' => 'Nota Dinas',
                'owner' => $staffTwo,
                'document_date' => '2026-12-07',
                'description' => 'Dokumen internal milik Budi Santoso yang belum dibagikan ke staff lain.',
                'status' => DocumentStatus::Draft,
                'is_shared' => false,
                'versions' => [
                    ['uploader' => $staffTwo, 'filename' => 'nd-pembaruan-data-pegawai.pdf', 'note' => 'Draf internal unit umum.'],
                ],
            ],
            [
                'document_number' => 'DOC/2026/12/0007',
                'title' => 'SOP Peminjaman dan Pemulihan Arsip Dokumen Aktif',
                'category' => 'Standar Operasional Prosedur',
                'owner' => $staff,
                'document_date' => '2026-12-08',
                'description' => 'Alur permintaan akses dokumen arsip dan pencatatan jejak aktivitas.',
                'status' => DocumentStatus::Approved,
                'is_shared' => true,
                'versions' => [
                    ['uploader' => $staff, 'filename' => 'sop-pemulihan-arsip-v1.pdf', 'note' => 'Pengajuan SOP awal.'],
                    ['uploader' => $admin, 'filename' => 'sop-pemulihan-arsip-v2.pdf', 'note' => 'Penyesuaian kewenangan pemulihan oleh Admin.'],
                ],
            ],
            [
                'document_number' => 'DOC/2026/12/0008',
                'title' => 'Daftar Nominatif Pelatihan Kearsipan Elektronik',
                'category' => 'Dokumen Kepegawaian',
                'owner' => $staffTwo,
                'document_date' => '2026-12-09',
                'description' => 'Daftar peserta pelatihan pengelolaan arsip digital tingkat dasar.',
                'status' => DocumentStatus::Review,
                'is_shared' => true,
                'versions' => [
                    ['uploader' => $staffTwo, 'filename' => 'nominatif-pelatihan-arsip.pdf', 'note' => 'Menunggu pemeriksaan administratif.'],
                ],
            ],
            [
                'document_number' => 'DOC/2026/10/0009',
                'title' => 'Notulensi Rapat Koordinasi Persiapan Audit Internal',
                'category' => 'Arsip Rapat Lama',
                'owner' => $admin,
                'document_date' => '2026-10-18',
                'description' => 'Catatan rapat persiapan kelengkapan dokumen administrasi tahunan.',
                'status' => DocumentStatus::Archived,
                'is_shared' => false,
                'versions' => [
                    ['uploader' => $admin, 'filename' => 'notulensi-rakor-oktober.pdf', 'note' => 'Dokumen arsip nonaktif.'],
                ],
            ],
        ];

        foreach ($demoDocs as $index => $item) {
            $versionCount = count($item['versions']);
            $document = Document::create([
                'document_number' => $item['document_number'],
                'title' => $item['title'],
                'category_id' => $categoryMap[$item['category']]->id,
                'owner_id' => $item['owner']->id,
                'document_date' => $item['document_date'],
                'description' => $item['description'],
                'status' => $item['status'],
                'is_shared' => $item['is_shared'],
                'current_version' => $versionCount,
            ]);

            foreach ($item['versions'] as $vIdx => $ver) {
                $versionNumber = $vIdx + 1;
                $path = 'documents/' . $document->id . '/' . Str::uuid() . '.pdf';
                $pdfBinary = $this->generateSamplePdf(
                    $item['document_number'],
                    $item['title'],
                    $versionNumber,
                    $ver['note']
                );
                Storage::disk($disk)->put($path, $pdfBinary);

                DocumentVersion::create([
                    'document_id' => $document->id,
                    'version_number' => $versionNumber,
                    'file_path' => $path,
                    'original_filename' => $ver['filename'],
                    'mime_type' => 'application/pdf',
                    'file_size' => strlen($pdfBinary),
                    'uploaded_by' => $ver['uploader']->id,
                    'change_note' => $ver['note'],
                    'created_at' => now()->subDays(10 - $index)->addHours($versionNumber * 2),
                ]);
            }

            ActivityLog::create([
                'user_id' => $item['owner']->id,
                'document_id' => $document->id,
                'action' => ActivityAction::DocumentCreated,
                'description' => "Membuat dokumen {$document->document_number} ({$document->title}).",
                'ip_address' => '127.0.0.1',
                'user_agent' => 'DDMS Seeder',
                'created_at' => now()->subDays(10 - $index),
            ]);

            if ($versionCount > 1) {
                ActivityLog::create([
                    'user_id' => $item['versions'][$versionCount - 1]['uploader']->id,
                    'document_id' => $document->id,
                    'action' => ActivityAction::VersionUploaded,
                    'description' => "Mengunggah versi v{$versionCount} untuk dokumen {$document->document_number}.",
                    'ip_address' => '127.0.0.1',
                    'user_agent' => 'DDMS Seeder',
                    'created_at' => now()->subDays(10 - $index)->addHours($versionCount * 2),
                ]);
            }

            if ($item['status'] === DocumentStatus::Approved) {
                ActivityLog::create([
                    'user_id' => $admin->id,
                    'document_id' => $document->id,
                    'action' => ActivityAction::StatusChanged,
                    'description' => "Mengubah status dokumen {$document->document_number} menjadi Approved.",
                    'ip_address' => '127.0.0.1',
                    'user_agent' => 'DDMS Seeder',
                    'created_at' => now()->subDays(9 - $index)->addHours(3),
                ]);
            } elseif ($item['status'] === DocumentStatus::Archived) {
                ActivityLog::create([
                    'user_id' => $admin->id,
                    'document_id' => $document->id,
                    'action' => ActivityAction::DocumentArchived,
                    'description' => "Mengarsipkan dokumen {$document->document_number}.",
                    'ip_address' => '127.0.0.1',
                    'user_agent' => 'DDMS Seeder',
                    'created_at' => now()->subDays(8 - $index)->addHours(5),
                ]);
            }
        }
    }

    private function generateSamplePdf(string $number, string $title, int $version, string $note): string
    {
        $escape = fn (string $text): string => str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], preg_replace('/[^\x20-\x7E]/', '', $text) ?? '');

        $lines = [
            'BT',
            '/F1 14 Tf',
            '50 760 Td',
            '(DDMS - DIGITAL DOCUMENT MANAGEMENT SYSTEM) Tj',
            '/F1 11 Tf',
            '0 -28 Td',
            '(Nomor Dokumen : ' . $escape($number) . ') Tj',
            '0 -18 Td',
            '(Judul         : ' . $escape($title) . ') Tj',
            '0 -18 Td',
            '(Versi         : v' . $version . ') Tj',
            '0 -18 Td',
            '(Catatan       : ' . $escape($note) . ') Tj',
            '0 -28 Td',
            '(Dokumen ini adalah berkas demonstrasi fiktif untuk portofolio DDMS.) Tj',
            'ET',
        ];
        $stream = implode("\n", $lines);
        $streamLen = strlen($stream);

        $objects = [
            "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n",
            "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n",
            "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>\nendobj\n",
            "4 0 obj\n<< /Length {$streamLen} >>\nstream\n{$stream}\nendstream\nendobj\n",
            "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $obj) {
            $offsets[] = strlen($pdf);
            $pdf .= $obj;
        }
        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$xrefOffset}\n%%EOF\n";

        return $pdf;
    }
}
