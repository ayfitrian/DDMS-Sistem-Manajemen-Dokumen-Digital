<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#7F1D1D]">Manajemen Kategori Dokumen</h2>
            <p class="text-sm text-slate-500 mt-0.5">Kelompokkan dokumen berdasarkan jenis administrasi. Kategori yang terpakai dinonaktifkan agar integritas arsip tetap terjaga.</p>
        </div>

        <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#B91C1C] hover:bg-[#991B1B] text-white text-sm font-semibold transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Kategori
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div class="sm:col-span-2">
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Cari nama atau deskripsi kategori..." class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#B91C1C] focus:outline-none">
        </div>
        <div>
            <select wire:model.live="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#B91C1C] focus:outline-none">
                <option value="">Semua Status</option>
                <option value="active">Aktif</option>
                <option value="inactive">Nonaktif</option>
            </select>
        </div>
    </div>

    @if($categories->isEmpty())
        <x-empty-state title="Kategori tidak ditemukan" description="Belum ada kategori yang cocok dengan pencarian Anda." />
    @else
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F9FAFB] text-[11px] font-semibold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                            <th class="px-6 py-3">Nama Kategori</th>
                            <th class="px-4 py-3">Deskripsi</th>
                            <th class="px-4 py-3">Jumlah Dokumen</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach($categories as $category)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-6 py-3.5 font-semibold text-[#7F1D1D]">{{ $category->name }}</td>
                                <td class="px-4 py-3.5 text-xs text-slate-600 max-w-md">{{ $category->description ?: '-' }}</td>
                                <td class="px-4 py-3.5 text-xs font-mono text-slate-700">{{ $category->documents_count }} dokumen</td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    @if($category->is_active)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5 text-right whitespace-nowrap space-x-3">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="text-xs font-semibold text-[#B91C1C] hover:underline">Edit</a>
                                    <button
                                        type="button"
                                        wire:click="toggleActive({{ $category->id }})"
                                        class="text-xs font-medium {{ $category->is_active ? 'text-amber-700' : 'text-emerald-700' }} hover:underline cursor-pointer"
                                    >
                                        {{ $category->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($categories->hasPages())
                <div class="px-6 py-3.5 border-t border-slate-100">{{ $categories->links() }}</div>
            @endif
        </div>
    @endif
</div>
