<div class="max-w-3xl space-y-6">
    <div>
        <h2 class="text-xl font-bold text-[#7F1D1D]">{{ $isEdit ? 'Edit Metadata & Versi Dokumen' : 'Tambah Dokumen Baru' }}</h2>
        <p class="text-sm text-slate-500 mt-0.5">
            {{ $isEdit ? 'Perbarui informasi metadata atau unggah file PDF baru untuk membuat versi berikutnya.' : 'Lengkapi metadata dokumen dan unggah file PDF (maksimal 5 MB).' }}
        </p>
    </div>

    <form wire:submit="save" class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="document_number" class="block text-sm font-medium text-slate-700 mb-1.5">Nomor Dokumen <span class="text-rose-500">*</span></label>
                <div class="flex gap-2">
                    <input
                        id="document_number"
                        type="text"
                        wire:model="document_number"
                        placeholder="DOC/2026/12/0001"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm font-mono focus:border-[#B91C1C] focus:outline-none focus:ring-2 focus:ring-[#B91C1C]/20"
                    >
                    <button type="button" wire:click="generateNumber" class="px-3 py-2 rounded-lg border border-slate-300 bg-slate-50 hover:bg-slate-100 text-xs font-semibold text-slate-700 whitespace-nowrap cursor-pointer">
                        Otomatis
                    </button>
                </div>
                <p class="mt-1 text-xs text-slate-400">Harus unik di seluruh sistem.</p>
                @error('document_number') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="document_date" class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Dokumen <span class="text-rose-500">*</span></label>
                <input
                    id="document_date"
                    type="date"
                    wire:model="document_date"
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#B91C1C] focus:outline-none focus:ring-2 focus:ring-[#B91C1C]/20"
                >
                @error('document_date') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label for="title" class="block text-sm font-medium text-slate-700 mb-1.5">Judul Dokumen <span class="text-rose-500">*</span></label>
            <input
                id="title"
                type="text"
                wire:model="title"
                placeholder="Masukkan judul dokumen (3â€“150 karakter)"
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#B91C1C] focus:outline-none focus:ring-2 focus:ring-[#B91C1C]/20"
            >
            @error('title') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="category_id" class="block text-sm font-medium text-slate-700 mb-1.5">Kategori <span class="text-rose-500">*</span></label>
                <select
                    id="category_id"
                    wire:model="category_id"
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#B91C1C] focus:outline-none focus:ring-2 focus:ring-[#B91C1C]/20"
                >
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}{{ !$cat->is_active ? ' (Nonaktif)' : '' }}</option>
                    @endforeach
                </select>
                @error('category_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            @if(!$isEdit)
                <div>
                    <label for="status" class="block text-sm font-medium text-slate-700 mb-1.5">Status Awal <span class="text-rose-500">*</span></label>
                    <select
                        id="status"
                        wire:model="status"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#B91C1C] focus:outline-none focus:ring-2 focus:ring-[#B91C1C]/20"
                    >
                        <option value="draft">Draft (Masih Disiapkan)</option>
                        <option value="review">Review (Kirim untuk Pemeriksaan)</option>
                    </select>
                    @error('status') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            @else
                <div>
                    <span class="block text-sm font-medium text-slate-700 mb-1.5">Status Saat Ini</span>
                    <div class="py-2">
                        <x-status-badge :status="$document->status" />
                        <span class="text-xs text-slate-400 ml-2">Ubah status melalui halaman detail</span>
                    </div>
                </div>
            @endif
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi / Ringkasan</label>
            <textarea
                id="description"
                rows="3"
                wire:model="description"
                placeholder="Catatan singkat isi atau konteks dokumen (maksimal 1.000 karakter)"
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#B91C1C] focus:outline-none focus:ring-2 focus:ring-[#B91C1C]/20"
            ></textarea>
            @error('description') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div class="p-4 rounded-xl bg-[#F9FAFB] border border-slate-200">
            <label class="inline-flex items-start gap-3 cursor-pointer">
                <input type="checkbox" wire:model="is_shared" class="mt-0.5 rounded border-slate-300 text-[#B91C1C] focus:ring-[#B91C1C]">
                <span>
                    <span class="block text-sm font-medium text-slate-800">Bagikan untuk diakses bersama oleh Staff lain</span>
                    <span class="block text-xs text-slate-500 mt-0.5">Jika dicentang, Staff lain dapat melihat dan mengunduh dokumen ini (hanya baca). Jika tidak, hanya pemilik dan Admin yang dapat mengakses.</span>
                </span>
            </label>
        </div>

        {{-- PDF Upload --}}
        <div class="pt-4 border-t border-slate-100 space-y-4">
            <div>
                <label for="pdf_file" class="block text-sm font-medium text-slate-700 mb-1.5">
                    {{ $isEdit ? 'Unggah File PDF Baru (Opsional â€” akan membuat versi v' . ($document->current_version + 1) . ')' : 'File Dokumen PDF' }}
                    @if(!$isEdit) <span class="text-rose-500">*</span> @endif
                </label>

                <input
                    id="pdf_file"
                    type="file"
                    accept="application/pdf,.pdf"
                    wire:model="file"
                    class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#FEF2F2] file:text-[#B91C1C] hover:file:bg-[#FEE2E2] cursor-pointer"
                >
                <p class="mt-1.5 text-xs text-slate-500">Hanya format PDF. Ukuran maksimum 5 MB. Disimpan di penyimpanan privat.</p>

                <div wire:loading wire:target="file" class="mt-2 text-xs font-medium text-[#B91C1C]">
                    Mengunggah file sementara... mohon tunggu.
                </div>

                @if($file)
                    <div class="mt-2 inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-[#FEF2F2] text-xs font-medium text-[#7F1D1D]">
                        <span>File siap disimpan: {{ $file->getClientOriginalName() }}</span>
                    </div>
                @endif

                @error('file') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="change_note" class="block text-sm font-medium text-slate-700 mb-1.5">Catatan Versi / Perubahan</label>
                <input
                    id="change_note"
                    type="text"
                    wire:model="change_note"
                    placeholder="{{ $isEdit ? 'Contoh: Perbaikan lampiran halaman 2' : 'Contoh: Unggahan dokumen awal' }}"
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#B91C1C] focus:outline-none focus:ring-2 focus:ring-[#B91C1C]/20"
                >
                @error('change_note') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
            <a href="{{ $isEdit ? route('documents.show', $document) : route('documents.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-sm font-medium text-slate-700">
                Batal
            </a>
            <button type="submit" wire:loading.attr="disabled" wire:target="save,file" class="px-5 py-2 rounded-lg bg-[#B91C1C] hover:bg-[#991B1B] text-white text-sm font-semibold transition-colors cursor-pointer">
                <span wire:loading.remove wire:target="save">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Dokumen' }}</span>
                <span wire:loading wire:target="save">Menyimpan...</span>
            </button>
        </div>
    </form>
</div>
