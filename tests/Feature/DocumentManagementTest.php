<?php

namespace Tests\Feature;

use App\Enums\ActivityAction;
use App\Enums\DocumentStatus;
use App\Livewire\Documents\DocumentForm;
use App\Livewire\Documents\DocumentIndex;
use App\Livewire\Documents\DocumentShow;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\User;
use App\Services\DocumentService;
use App\Services\DocumentVersionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class DocumentManagementTest extends TestCase
{
    use RefreshDatabase;

    private function fakePdf(string $name = 'dokumen.pdf', int $bytes = 1024): UploadedFile
    {
        $header = "%PDF-1.4\n1 0 obj\n<<>>\nendobj\n";
        $padding = str_repeat('0', max(0, $bytes - strlen($header)));

        return UploadedFile::fake()->createWithContent($name, $header . $padding);
    }

    public function test_staff_can_create_document_with_pdf_stored_privately(): void
    {
        Storage::fake('local');
        $staff = User::factory()->staff()->create();
        $category = DocumentCategory::factory()->create(['is_active' => true]);
        $pdf = $this->fakePdf('surat-tugas.pdf');

        Livewire::actingAs($staff)
            ->test(DocumentForm::class)
            ->set('document_number', 'DOC/2026/12/0100')
            ->set('title', 'Surat Tugas Pelatihan Administrasi')
            ->set('category_id', (string) $category->id)
            ->set('document_date', '2026-12-11')
            ->set('description', 'Deskripsi pengujian dokumen.')
            ->set('status', 'draft')
            ->set('file', $pdf)
            ->call('save')
            ->assertHasNoErrors();

        $document = Document::where('document_number', 'DOC/2026/12/0100')->firstOrFail();
        $this->assertEquals($staff->id, $document->owner_id);
        $this->assertEquals(DocumentStatus::Draft, $document->status);
        $this->assertEquals(1, $document->current_version);

        $version = $document->latestVersion;
        $this->assertNotNull($version);
        $this->assertEquals('surat-tugas.pdf', $version->original_filename);
        $this->assertNotEquals('surat-tugas.pdf', basename($version->file_path));
        Storage::disk('local')->assertExists($version->file_path);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $staff->id,
            'document_id' => $document->id,
            'action' => ActivityAction::DocumentCreated->value,
        ]);
    }

    public function test_non_pdf_and_spoofed_pdf_uploads_are_rejected(): void
    {
        Storage::fake('local');
        $staff = User::factory()->staff()->create();
        $category = DocumentCategory::factory()->create(['is_active' => true]);

        $textFile = UploadedFile::fake()->createWithContent('notes.txt', 'hello world');

        Livewire::actingAs($staff)
            ->test(DocumentForm::class)
            ->set('document_number', 'DOC/2026/12/0101')
            ->set('title', 'Uji File Non PDF')
            ->set('category_id', (string) $category->id)
            ->set('document_date', '2026-12-11')
            ->set('file', $textFile)
            ->call('save')
            ->assertHasErrors(['file']);

        $spoofedPdf = UploadedFile::fake()->createWithContent('fake.pdf', 'not really a pdf');
        $this->expectException(ValidationException::class);
        app(DocumentVersionService::class)->validatePdfFile($spoofedPdf);
    }

    public function test_pdf_larger_than_5mb_is_rejected(): void
    {
        Storage::fake('local');
        $staff = User::factory()->staff()->create();
        $category = DocumentCategory::factory()->create(['is_active' => true]);

        $oversized = UploadedFile::fake()->create('terlalu-besar.pdf', 6000, 'application/pdf');

        Livewire::actingAs($staff)
            ->test(DocumentForm::class)
            ->set('document_number', 'DOC/2026/12/0102')
            ->set('title', 'Uji Ukuran File')
            ->set('category_id', (string) $category->id)
            ->set('document_date', '2026-12-11')
            ->set('file', $oversized)
            ->call('save')
            ->assertHasErrors(['file']);
    }

    public function test_duplicate_document_number_is_rejected(): void
    {
        Storage::fake('local');
        $staff = User::factory()->staff()->create();
        $category = DocumentCategory::factory()->create(['is_active' => true]);

        Document::factory()->create([
            'document_number' => 'DOC/2026/12/0999',
            'category_id' => $category->id,
            'owner_id' => $staff->id,
        ]);

        Livewire::actingAs($staff)
            ->test(DocumentForm::class)
            ->set('document_number', 'DOC/2026/12/0999')
            ->set('title', 'Nomor Duplikat')
            ->set('category_id', (string) $category->id)
            ->set('document_date', '2026-12-11')
            ->set('file', $this->fakePdf())
            ->call('save')
            ->assertHasErrors(['document_number']);
    }

    public function test_uploading_new_version_increments_version_and_keeps_old_files(): void
    {
        Storage::fake('local');
        $staff = User::factory()->staff()->create();
        $category = DocumentCategory::factory()->create(['is_active' => true]);

        $service = app(DocumentService::class);
        $document = $service->createDocument([
            'document_number' => 'DOC/2026/12/0200',
            'title' => 'Dokumen Multiversi',
            'category_id' => $category->id,
            'document_date' => '2026-12-11',
            'status' => 'draft',
        ], $this->fakePdf('v1.pdf'), $staff);

        Livewire::actingAs($staff)
            ->test(DocumentShow::class, ['document' => $document])
            ->set('newFile', $this->fakePdf('v2.pdf'))
            ->set('changeNote', 'Perbaikan lampiran kedua')
            ->call('uploadNewVersion')
            ->assertHasNoErrors();

        $document->refresh();
        $this->assertEquals(2, $document->current_version);
        $this->assertCount(2, $document->versions);

        $v1 = $document->versions()->where('version_number', 1)->firstOrFail();
        $v2 = $document->versions()->where('version_number', 2)->firstOrFail();

        Storage::disk('local')->assertExists($v1->file_path);
        Storage::disk('local')->assertExists($v2->file_path);
        $this->assertEquals('v1.pdf', $v1->original_filename);
        $this->assertEquals('v2.pdf', $v2->original_filename);
    }

    public function test_unauthorized_staff_cannot_view_download_or_edit_private_document(): void
    {
        Storage::fake('local');
        $owner = User::factory()->staff()->create();
        $otherStaff = User::factory()->staff()->create();
        $category = DocumentCategory::factory()->create(['is_active' => true]);

        $doc = app(DocumentService::class)->createDocument([
            'document_number' => 'DOC/2026/12/0300',
            'title' => 'Dokumen Rahasia Pemilik',
            'category_id' => $category->id,
            'document_date' => '2026-12-11',
            'is_shared' => false,
        ], $this->fakePdf('rahasia.pdf'), $owner);

        $this->actingAs($otherStaff)->get(route('documents.show', $doc))->assertForbidden();
        $this->actingAs($otherStaff)->get(route('documents.download', $doc))->assertForbidden();
        $this->actingAs($otherStaff)->get(route('documents.edit', $doc))->assertForbidden();

        // Owner dapat mengunduh
        $this->actingAs($owner)->get(route('documents.download', $doc))->assertOk();
    }

    public function test_staff_can_view_and_download_shared_document_but_cannot_edit_it(): void
    {
        Storage::fake('local');
        $owner = User::factory()->staff()->create();
        $otherStaff = User::factory()->staff()->create();
        $category = DocumentCategory::factory()->create(['is_active' => true]);

        $doc = app(DocumentService::class)->createDocument([
            'document_number' => 'DOC/2026/12/0301',
            'title' => 'SOP Bersama',
            'category_id' => $category->id,
            'document_date' => '2026-12-11',
            'is_shared' => true,
        ], $this->fakePdf('sop.pdf'), $owner);

        $this->actingAs($otherStaff)->get(route('documents.show', $doc))->assertOk();
        $this->actingAs($otherStaff)->get(route('documents.download', $doc))->assertOk();
        $this->actingAs($otherStaff)->get(route('documents.edit', $doc))->assertForbidden();
    }

    public function test_status_transitions_archive_and_restore_rules(): void
    {
        Storage::fake('local');
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create();
        $category = DocumentCategory::factory()->create(['is_active' => true]);

        $service = app(DocumentService::class);
        $doc = $service->createDocument([
            'document_number' => 'DOC/2026/12/0400',
            'title' => 'Uji Alur Status',
            'category_id' => $category->id,
            'document_date' => '2026-12-11',
            'is_shared' => true,
        ], $this->fakePdf(), $staff);

        // Staff tidak boleh langsung lompat Draft -> Approved
        Livewire::actingAs($staff)
            ->test(DocumentShow::class, ['document' => $doc])
            ->call('openTransitionModal', DocumentStatus::Approved->value)
            ->assertForbidden();

        // Staff pemilik boleh Draft -> Review
        Livewire::actingAs($staff)
            ->test(DocumentShow::class, ['document' => $doc])
            ->call('openTransitionModal', DocumentStatus::Review->value)
            ->call('confirmTransition')
            ->assertHasNoErrors();
        $this->assertEquals(DocumentStatus::Review, $doc->fresh()->status);

        // Staff tidak boleh Review -> Approved
        Livewire::actingAs($staff)
            ->test(DocumentShow::class, ['document' => $doc->fresh()])
            ->call('openTransitionModal', DocumentStatus::Approved->value)
            ->assertForbidden();

        // Admin boleh Review -> Approved -> Archived -> Approved (Pulihkan)
        $service->transitionStatus($doc->fresh(), DocumentStatus::Approved, $admin);
        $this->assertEquals(DocumentStatus::Approved, $doc->fresh()->status);

        $service->transitionStatus($doc->fresh(), DocumentStatus::Archived, $admin);
        $this->assertEquals(DocumentStatus::Archived, $doc->fresh()->status);

        // Archived bersifat read-only bagi Staff
        $this->actingAs($staff)->get(route('documents.edit', $doc->fresh()))->assertForbidden();

        // Admin memulihkan Archived -> Approved
        $service->transitionStatus($doc->fresh(), DocumentStatus::Approved, $admin);
        $this->assertEquals(DocumentStatus::Approved, $doc->fresh()->status);
        $this->assertDatabaseHas('activity_logs', [
            'document_id' => $doc->id,
            'action' => ActivityAction::DocumentRestored->value,
        ]);
    }

    public function test_search_filter_and_csv_export_work(): void
    {
        $admin = User::factory()->admin()->create();
        $catA = DocumentCategory::factory()->create(['name' => 'Surat Keputusan']);
        $catB = DocumentCategory::factory()->create(['name' => 'Nota Dinas']);

        Document::factory()->create([
            'document_number' => 'DOC/2026/12/0501',
            'title' => 'Keputusan Anggaran Internal',
            'category_id' => $catA->id,
            'owner_id' => $admin->id,
            'status' => DocumentStatus::Approved,
        ]);

        Document::factory()->create([
            'document_number' => 'DOC/2026/12/0502',
            'title' => 'Nota Pengadaan Perangkat',
            'category_id' => $catB->id,
            'owner_id' => $admin->id,
            'status' => DocumentStatus::Draft,
        ]);

        Livewire::actingAs($admin)
            ->test(DocumentIndex::class)
            ->set('search', 'Anggaran')
            ->assertSee('DOC/2026/12/0501')
            ->assertDontSee('DOC/2026/12/0502')
            ->call('resetFilters')
            ->assertSee('DOC/2026/12/0502');

        $exportResponse = $this->actingAs($admin)->get(route('documents.export', ['status' => DocumentStatus::Approved->value]));
        $exportResponse->assertOk();
        $csv = $exportResponse->streamedContent();
        $this->assertStringContainsString('DOC/2026/12/0501', $csv);
        $this->assertStringNotContainsString('DOC/2026/12/0502', $csv);
    }
}
