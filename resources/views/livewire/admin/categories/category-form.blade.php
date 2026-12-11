<div class="max-w-2xl space-y-6">
    <div>
        <h2 class="text-xl font-bold text-[#7F1D1D]">{{ $isEdit ? 'Edit Kategori Dokumen' : 'Tambah Kategori Dokumen' }}</h2>
        <p class="text-sm text-slate-500 mt-0.5">Atur nama kategori dan status aktif untuk pengelompokan dokumen.</p>
    </div>

    <form wire:submit="save" class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-5">
        <div>
            <label for="cat_name" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Kategori <span class="text-rose-500">*</span></label>
            <input id="cat_name" type="text" wire:model="name" placeholder="Contoh: Surat Keputusan" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#B91C1C] focus:outline-none focus:ring-2 focus:ring-[#B91C1C]/20">
            @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="cat_desc" class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi</label>
            <textarea id="cat_desc" rows="3" wire:model="description" placeholder="Keterangan singkat jenis dokumen pada kategori ini" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#B91C1C] focus:outline-none focus:ring-2 focus:ring-[#B91C1C]/20"></textarea>
            @error('description') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div class="p-3.5 rounded-xl bg-[#F9FAFB] border border-slate-200">
            <label class="inline-flex items-center gap-2.5 cursor-pointer">
                <input type="checkbox" wire:model="is_active" class="rounded border-slate-300 text-[#B91C1C] focus:ring-[#B91C1C]">
                <span class="text-sm font-medium text-slate-800">Kategori Aktif (dapat dipilih pada formulir dokumen baru)</span>
            </label>
        </div>

        <div class="flex justify-end gap-3 pt-2 border-t border-slate-100">
            <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-sm font-medium text-slate-700">Batal</a>
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#B91C1C] hover:bg-[#991B1B] text-white text-sm font-semibold cursor-pointer">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Kategori' }}
            </button>
        </div>
    </form>
</div>
