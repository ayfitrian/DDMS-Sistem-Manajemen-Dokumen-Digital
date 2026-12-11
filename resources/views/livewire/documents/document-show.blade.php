<div class="space-y-6">
    {{-- Top Summary & Action Header --}}
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
            <div class="space-y-2 min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-mono text-xs font-semibold px-2.5 py-1 rounded-md bg-[#F9FAFB] text-[#7F1D1D] border border-slate-200">
                        {{ $document->document_number }}
                    </span>
                    <x-status-badge :status="$document->status" />
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                        Versi v{{ $document->current_version }}
                    </span>
                    @if($document->is_shared)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#FEF2F2] text-[#B91C1C]">
                            Akses Bersama
                        </span>
                    @endif
                </div>
                <h2 class="text-xl font-bold text-[#7F1D1D] leading-snug">{{ $document->title }}</h2>
                <p class="text-xs text-slate-500">
                    Pemilik: <span class="font-medium text-slate-700">{{ $document->owner?->name }}</span>
                    &middot; Diperbarui {{ $document->updated_at?->translatedFormat('d M Y, H:i') }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                @if($document->latestVersion)
                    <button type="button" wire:click="$set('showPreviewModal', true)" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-sm font-medium text-slate-700 cursor-pointer">
                        Pratinjau PDF
                    </button>
                    <a href="{{ route('documents.download', $document) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#7F1D1D] hover:bg-[#651414] text-white text-sm font-semibold">
                        Unduh PDF
                    </a>
                @endif

                @can('uploadVersion', $document)
                    <button type="button" wire:click="$set('showUploadModal', true)" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#B91C1C] hover:bg-[#991B1B] text-white text-sm font-semibold cursor-pointer">
                        Unggah Versi Baru
                    </button>
                @endcan

                @can('update', $document)
                    <a href="{{ route('documents.edit', $document) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-sm font-medium text-slate-700">
                        Edit Metadata
                    </a>
                @endcan

                @can('delete', $document)
                    <button type="button" wire:click="$set('showDeleteModal', true)" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-sm font-medium text-rose-700 cursor-pointer">
                        Hapus
                    </button>
                @endcan
            </div>
        </div>

        {{-- Status Transition Actions --}}
        @if(count($allowedTransitions) > 0)
            <div class="mt-5 pt-5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                <div class="text-xs text-slate-500">
                    <span class="font-semibold text-slate-700">Status Operasional:</span>
                    {{ $document->status->description() }}
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    @foreach($allowedTransitions as $target)
                        @php
                            $btnClass = match($target) {
                                \App\Enums\DocumentStatus::Approved => 'bg-emerald-600 hover:bg-emerald-700 text-white',
                                \App\Enums\DocumentStatus::Archived => 'bg-slate-800 hover:bg-slate-900 text-white',
                                \App\Enums\DocumentStatus::Review => 'bg-sky-600 hover:bg-sky-700 text-white',
                                \App\Enums\DocumentStatus::Draft => 'border border-amber-300 bg-amber-50 hover:bg-amber-100 text-amber-800',
                            };
                        @endphp
                        <button
                            type="button"
                            wire:click="openTransitionModal('{{ $target->value }}')"
                            class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-colors cursor-pointer {{ $btnClass }}"
                        >
                            {{ $document->status->transitionActionLabel($target) }}
                        </button>
                    @endforeach
                </div>
            </div>
        @elseif($document->status === \App\Enums\DocumentStatus::Archived && auth()->user()->isStaff())
            <div class="mt-5 pt-4 border-t border-slate-100 text-xs text-slate-500">
                Dokumen berstatus <span class="font-semibold text-slate-800">Archived</span> bersifat hanya-baca bagi Staff. Hubungi Administrator apabila dokumen perlu dipulihkan.
            </div>
        @endif
    </div>

    {{-- Metadata & Current File Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-4">
            <h3 class="text-sm font-semibold text-[#7F1D1D] border-b border-slate-100 pb-3">Metadata Dokumen</h3>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <dt class="text-xs text-slate-500">Kategori</dt>
                    <dd class="font-medium text-slate-900 mt-0.5">{{ $document->category?->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Tanggal Dokumen</dt>
                    <dd class="font-medium text-slate-900 mt-0.5">{{ $document->document_date?->translatedFormat('d F Y') }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Pemilik Dokumen</dt>
                    <dd class="font-medium text-slate-900 mt-0.5">{{ $document->owner?->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Dibuat Pada</dt>
                    <dd class="font-medium text-slate-900 mt-0.5">{{ $document->created_at?->translatedFormat('d M Y, H:i') }}</dd>
                </div>
            </dl>

            <div class="pt-2">
                <dt class="text-xs text-slate-500">Deskripsi</dt>
                <dd class="mt-1 text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                    {{ $document->description ?: 'Tidak ada deskripsi tambahan.' }}
                </dd>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-4">
            <h3 class="text-sm font-semibold text-[#7F1D1D] border-b border-slate-100 pb-3">Berkas Versi Aktif</h3>
            @if($document->latestVersion)
                <div class="p-4 rounded-xl bg-[#F9FAFB] border border-slate-200 space-y-2">
                    <p class="text-xs font-semibold text-[#B91C1C]">Versi v{{ $document->latestVersion->version_number }}</p>
                    <p class="text-sm font-medium text-slate-900 break-all">{{ $document->latestVersion->original_filename }}</p>
                    <p class="text-xs text-slate-500">
                        {{ $document->latestVersion->formattedFileSize() }} &middot; PDF
                    </p>
                    <p class="text-xs text-slate-500">
                        Diunggah oleh {{ $document->latestVersion->uploader?->name ?? '-' }}
                        pada {{ $document->latestVersion->created_at?->translatedFormat('d M Y, H:i') }}
                    </p>
                </div>
                <a href="{{ route('documents.versions', $document) }}" class="block text-center w-full px-4 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-xs font-semibold text-[#7F1D1D]">
                    Buka Halaman Riwayat Versi ({{ $document->versions->count() }})
                </a>
            @else
                <p class="text-sm text-slate-500">Belum ada berkas terunggah.</p>
            @endif
        </div>
    </div>

    {{-- Version History Table --}}
    <section class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-semibold text-[#7F1D1D]">Riwayat Versi Dokumen</h3>
                <p class="text-xs text-slate-500">Setiap unggahan file baru tersimpan sebagai versi terpisah tanpa menimpa versi lama.</p>
            </div>
            <a href="{{ route('documents.versions', $document) }}" class="text-xs font-semibold text-[#B91C1C] hover:underline">Lihat halaman versi &rarr;</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F9FAFB] text-[11px] font-semibold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                        <th class="px-6 py-3">Versi</th>
                        <th class="px-4 py-3">Nama File Asli</th>
                        <th class="px-4 py-3">Ukuran</th>
                        <th class="px-4 py-3">Pengunggah</th>
                        <th class="px-4 py-3">Waktu Unggah</th>
                        <th class="px-4 py-3">Catatan Perubahan</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach($document->versions as $version)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center px-2 py-0.5 rounded font-mono text-xs font-semibold {{ $version->version_number === $document->current_version ? 'bg-[#FEF2F2] text-[#B91C1C]' : 'bg-slate-100 text-slate-600' }}">
                                    v{{ $version->version_number }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-xs font-medium text-slate-800">{{ $version->original_filename }}</td>
                            <td class="px-4 py-3.5 text-xs text-slate-600 whitespace-nowrap">{{ $version->formattedFileSize() }}</td>
                            <td class="px-4 py-3.5 text-xs text-slate-600 whitespace-nowrap">{{ $version->uploader?->name ?? '-' }}</td>
                            <td class="px-4 py-3.5 text-xs text-slate-500 whitespace-nowrap">{{ $version->created_at?->translatedFormat('d M Y, H:i') }}</td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">{{ $version->change_note ?: '-' }}</td>
                            <td class="px-6 py-3.5 text-right whitespace-nowrap space-x-3">
                                <a href="{{ route('documents.preview', [$document, $version]) }}" target="_blank" class="text-xs font-medium text-slate-600 hover:text-[#7F1D1D] hover:underline">Pratinjau</a>
                                <a href="{{ route('documents.download', [$document, $version]) }}" class="text-xs font-semibold text-[#B91C1C] hover:underline">Unduh</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- Document Activity History --}}
    <section class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h3 class="text-sm font-semibold text-[#7F1D1D]">Riwayat Aktivitas Dokumen</h3>
            <p class="text-xs text-slate-500">Jejak perubahan metadata, versi, dan status pada dokumen ini.</p>
        </div>

        @if($document->activityLogs->isEmpty())
            <div class="p-6 text-sm text-slate-500">Belum ada catatan aktivitas pada dokumen ini.</div>
        @else
            <ul class="divide-y divide-slate-100">
                @foreach($document->activityLogs as $log)
                    <li class="px-6 py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-slate-100 text-slate-700">
                                    {{ $log->action->label() }}
                                </span>
                                <span class="text-xs font-medium text-slate-800">{{ $log->user?->name ?? 'Sistem' }}</span>
                            </div>
                            <p class="mt-1 text-xs text-slate-600">{{ $log->description }}</p>
                        </div>
                        <span class="text-xs text-slate-400 whitespace-nowrap">{{ $log->created_at?->translatedFormat('d M Y, H:i') }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    {{-- Status Transition Modal --}}
    @if($pendingTransitionStatus)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl border border-slate-200 space-y-4">
                <h3 class="text-base font-bold text-[#7F1D1D]">Konfirmasi Perubahan Status</h3>
                <p class="text-sm text-slate-600">
                    Anda akan menjalankan aksi <span class="font-semibold text-slate-900">{{ $pendingTransitionLabel }}</span> pada dokumen <span class="font-mono font-semibold">{{ $document->document_number }}</span>.
                </p>
                <div>
                    <label for="transition_note" class="block text-xs font-medium text-slate-600 mb-1">Catatan (Opsional)</label>
                    <textarea id="transition_note" rows="3" wire:model="transitionNote" placeholder="Tambahkan catatan perubahan status jika diperlukan..." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#B91C1C] focus:outline-none"></textarea>
                </div>
                <div class="flex justify-end gap-2.5 pt-2">
                    <button type="button" wire:click="$set('pendingTransitionStatus', null)" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50 cursor-pointer">Batal</button>
                    <button type="button" wire:click="confirmTransition" class="px-4 py-2 rounded-lg bg-[#B91C1C] hover:bg-[#991B1B] text-white text-sm font-semibold cursor-pointer">Konfirmasi</button>
                </div>
            </div>
        </div>
    @endif

    {{-- Upload New Version Modal --}}
    @if($showUploadModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <form wire:submit="uploadNewVersion" class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl border border-slate-200 space-y-4">
                <h3 class="text-base font-bold text-[#7F1D1D]">Unggah Versi Baru (v{{ $document->current_version + 1 }})</h3>
                <p class="text-xs text-slate-500">Versi sebelumnya tetap tersimpan aman di riwayat versi.</p>

                <div>
                    <label for="new_version_file" class="block text-sm font-medium text-slate-700 mb-1.5">File PDF <span class="text-rose-500">*</span></label>
                    <input id="new_version_file" type="file" accept="application/pdf,.pdf" wire:model="newFile" class="block w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#FEF2F2] file:text-[#B91C1C] cursor-pointer">
                    <div wire:loading wire:target="newFile" class="mt-1.5 text-xs text-[#B91C1C]">Mengunggah file sementara...</div>
                    @error('newFile') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="version_change_note" class="block text-sm font-medium text-slate-700 mb-1.5">Catatan Perubahan <span class="text-rose-500">*</span></label>
                    <textarea id="version_change_note" rows="3" wire:model="changeNote" placeholder="Jelaskan ringkas perubahan pada versi ini..." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#B91C1C] focus:outline-none"></textarea>
                    @error('changeNote') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end gap-2.5 pt-2">
                    <button type="button" wire:click="$set('showUploadModal', false)" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50 cursor-pointer">Batal</button>
                    <button type="submit" wire:loading.attr="disabled" wire:target="uploadNewVersion,newFile" class="px-4 py-2 rounded-lg bg-[#B91C1C] hover:bg-[#991B1B] text-white text-sm font-semibold cursor-pointer">Unggah Versi</button>
                </div>
            </form>
        </div>
    @endif

    {{-- Inline PDF Preview Modal --}}
    @if($showPreviewModal && $document->latestVersion)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/70 p-4">
            <div class="bg-white rounded-xl max-w-5xl w-full h-[85vh] flex flex-col shadow-2xl overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
                    <div class="min-w-0">
                        <h3 class="text-sm font-bold text-[#7F1D1D] truncate">Pratinjau: {{ $document->latestVersion->original_filename }}</h3>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('documents.download', $document) }}" class="px-3 py-1.5 rounded-lg bg-[#B91C1C] text-white text-xs font-semibold">Unduh</a>
                        <button type="button" wire:click="$set('showPreviewModal', false)" class="px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-medium text-slate-700 hover:bg-slate-50 cursor-pointer">Tutup</button>
                    </div>
                </div>
                <iframe src="{{ route('documents.preview', $document) }}" class="w-full flex-1 bg-slate-100" title="Pratinjau Dokumen PDF"></iframe>
            </div>
        </div>
    @endif

    {{-- Delete Draft Modal --}}
    @if($showDeleteModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl border border-slate-200">
                <h3 class="text-base font-bold text-[#7F1D1D]">Hapus Dokumen Draft?</h3>
                <p class="mt-2 text-sm text-slate-600">
                    Dokumen <span class="font-mono font-semibold">{{ $document->document_number }}</span> akan dihapus dari daftar aktif.
                </p>
                <div class="mt-6 flex justify-end gap-2.5">
                    <button type="button" wire:click="$set('showDeleteModal', false)" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50 cursor-pointer">Batal</button>
                    <button type="button" wire:click="deleteDocument" class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold cursor-pointer">Ya, Hapus</button>
                </div>
            </div>
        </div>
    @endif
</div>
