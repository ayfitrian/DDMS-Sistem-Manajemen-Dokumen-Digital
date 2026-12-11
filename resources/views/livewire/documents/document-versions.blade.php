<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="font-mono text-xs font-semibold px-2 py-0.5 rounded bg-slate-200/70 text-[#7F1D1D]">{{ $document->document_number }}</span>
                <x-status-badge :status="$document->status" />
            </div>
            <h2 class="text-xl font-bold text-[#7F1D1D] mt-1.5">Riwayat Versi: {{ $document->title }}</h2>
        </div>

        <a href="{{ route('documents.show', $document) }}" class="inline-flex items-center px-4 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-sm font-medium text-slate-700">
            &larr; Kembali ke Detail Dokumen
        </a>
    </div>

    @can('uploadVersion', $document)
        <form wire:submit="uploadVersion" class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-4">
            <div>
                <h3 class="text-sm font-semibold text-[#7F1D1D]">Unggah Versi Baru (v{{ $document->current_version + 1 }})</h3>
                <p class="text-xs text-slate-500 mt-0.5">File PDF maksimal 5 MB. Versi sebelumnya tidak akan dihapus atau ditimpa.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="version_file" class="block text-sm font-medium text-slate-700 mb-1.5">File PDF <span class="text-rose-500">*</span></label>
                    <input id="version_file" type="file" accept="application/pdf,.pdf" wire:model="file" class="block w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#FEF2F2] file:text-[#B91C1C] cursor-pointer">
                    <div wire:loading wire:target="file" class="mt-1 text-xs text-[#B91C1C]">Mengunggah file sementara...</div>
                    @error('file') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="change_note_page" class="block text-sm font-medium text-slate-700 mb-1.5">Catatan Perubahan <span class="text-rose-500">*</span></label>
                    <input id="change_note_page" type="text" wire:model="changeNote" placeholder="Contoh: Revisi lampiran daftar peserta" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#B91C1C] focus:outline-none">
                    @error('changeNote') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" wire:loading.attr="disabled" wire:target="uploadVersion,file" class="px-4 py-2 rounded-lg bg-[#B91C1C] hover:bg-[#991B1B] text-white text-sm font-semibold cursor-pointer">
                    Simpan Versi Baru
                </button>
            </div>
        </form>
    @endcan

    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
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
                                @if($version->version_number === $document->current_version)
                                    <span class="ml-1 text-[10px] font-semibold text-[#B91C1C]">Aktif</span>
                                @endif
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
    </div>
</div>
