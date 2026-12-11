<div class="space-y-6">
    {{-- Header Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#7F1D1D]">{{ $pageTitle }}</h2>
            <p class="text-sm text-slate-500 mt-0.5">
                @if($mineOnly)
                    Daftar seluruh dokumen yang Anda buat dan kelola.
                @elseif(auth()->user()->isAdmin())
                    Kelola seluruh dokumen digital organisasi dari satu daftar terpusat.
                @else
                    Dokumen milik Anda serta dokumen yang dibagikan secara eksplisit untuk diakses bersama.
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('documents.export', $exportParams) }}"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-sm font-medium text-slate-700 transition-colors">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Ekspor CSV
            </a>

            <a href="{{ route('documents.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#B91C1C] hover:bg-[#991B1B] text-white text-sm font-semibold transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Dokumen
            </a>
        </div>
    </div>

    {{-- Search & Filters --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-xs space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-4">
                <label for="doc-search" class="block text-xs font-medium text-slate-600 mb-1">Cari Dokumen</label>
                <div class="relative">
                    <input
                        id="doc-search"
                        type="search"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Nomor, judul, atau kata kunci..."
                        class="w-full rounded-lg border border-slate-300 pl-9 pr-3.5 py-2 text-sm focus:border-[#B91C1C] focus:outline-none focus:ring-2 focus:ring-[#B91C1C]/20"
                    >
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>

            <div class="md:col-span-2">
                <label for="doc-category" class="block text-xs font-medium text-slate-600 mb-1">Kategori</label>
                <select id="doc-category" wire:model.live="category" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#B91C1C] focus:outline-none focus:ring-2 focus:ring-[#B91C1C]/20">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}{{ !$cat->is_active ? ' (Nonaktif)' : '' }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <label for="doc-status" class="block text-xs font-medium text-slate-600 mb-1">Status</label>
                <select id="doc-status" wire:model.live="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#B91C1C] focus:outline-none focus:ring-2 focus:ring-[#B91C1C]/20">
                    <option value="">Semua Status</option>
                    @foreach($statuses as $st)
                        <option value="{{ $st->value }}">{{ $st->label() }}</option>
                    @endforeach
                </select>
            </div>

            @if(!$mineOnly)
                <div class="md:col-span-2">
                    <label for="doc-owner" class="block text-xs font-medium text-slate-600 mb-1">Pemilik</label>
                    <select id="doc-owner" wire:model.live="owner" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#B91C1C] focus:outline-none focus:ring-2 focus:ring-[#B91C1C]/20">
                        <option value="">Semua Pemilik</option>
                        @foreach($owners as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="{{ $mineOnly ? 'md:col-span-4' : 'md:col-span-2' }} flex items-end gap-2">
                <button
                    type="button"
                    wire:click="resetFilters"
                    class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-slate-50 hover:bg-slate-100 text-xs font-semibold text-slate-700 transition-colors cursor-pointer"
                >
                    Reset Filter
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 pt-2 border-t border-slate-100">
            <div>
                <label for="date-from" class="block text-xs font-medium text-slate-600 mb-1">Tanggal Dokumen Dari</label>
                <input id="date-from" type="date" wire:model.live="dateFrom" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm focus:border-[#B91C1C] focus:outline-none">
            </div>
            <div>
                <label for="date-to" class="block text-xs font-medium text-slate-600 mb-1">Sampai Tanggal</label>
                <input id="date-to" type="date" wire:model.live="dateTo" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm focus:border-[#B91C1C] focus:outline-none">
            </div>
            <div class="sm:col-span-2 flex items-end justify-end">
                <span wire:loading class="text-xs font-medium text-[#B91C1C]">Memuat data dokumen...</span>
            </div>
        </div>
    </div>

    {{-- Documents Table --}}
    @if($documents->isEmpty())
        <x-empty-state
            title="Tidak ada dokumen ditemukan"
            description="Coba ubah kata kunci pencarian atau reset filter untuk melihat dokumen lainnya."
        >
            <x-slot:action>
                <button type="button" wire:click="resetFilters" class="px-4 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-sm font-medium text-slate-700 cursor-pointer">
                    Reset Filter
                </button>
            </x-slot:action>
        </x-empty-state>
    @else
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F9FAFB] text-[11px] font-semibold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                            <th class="px-5 py-3">
                                <button type="button" wire:click="sortBy('document_number')" class="inline-flex items-center gap-1 hover:text-[#7F1D1D] cursor-pointer">
                                    Nomor Dokumen
                                    @if($sortField === 'document_number') <span>{{ $sortDirection === 'asc' ? 'â†‘' : 'â†“' }}</span> @endif
                                </button>
                            </th>
                            <th class="px-4 py-3">
                                <button type="button" wire:click="sortBy('title')" class="inline-flex items-center gap-1 hover:text-[#7F1D1D] cursor-pointer">
                                    Judul Dokumen
                                    @if($sortField === 'title') <span>{{ $sortDirection === 'asc' ? 'â†‘' : 'â†“' }}</span> @endif
                                </button>
                            </th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">
                                <button type="button" wire:click="sortBy('document_date')" class="inline-flex items-center gap-1 hover:text-[#7F1D1D] cursor-pointer">
                                    Tanggal
                                    @if($sortField === 'document_date') <span>{{ $sortDirection === 'asc' ? 'â†‘' : 'â†“' }}</span> @endif
                                </button>
                            </th>
                            <th class="px-4 py-3">Pemilik</th>
                            <th class="px-4 py-3">
                                <button type="button" wire:click="sortBy('status')" class="inline-flex items-center gap-1 hover:text-[#7F1D1D] cursor-pointer">
                                    Status
                                    @if($sortField === 'status') <span>{{ $sortDirection === 'asc' ? 'â†‘' : 'â†“' }}</span> @endif
                                </button>
                            </th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach($documents as $doc)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <span class="font-mono text-xs font-semibold text-[#7F1D1D]">{{ $doc->document_number }}</span>
                                    <span class="block text-[11px] text-slate-400">Versi v{{ $doc->current_version }}</span>
                                </td>
                                <td class="px-4 py-3.5 min-w-[220px]">
                                    <a href="{{ route('documents.show', $doc) }}" class="font-medium text-slate-900 hover:text-[#B91C1C] block">
                                        {{ $doc->title }}
                                    </a>
                                    @if($doc->is_shared)
                                        <span class="inline-flex items-center mt-1 px-1.5 py-0.5 rounded text-[10px] font-medium bg-[#FEF2F2] text-[#B91C1C]">
                                            Akses Bersama
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-xs text-slate-600 whitespace-nowrap">{{ $doc->category?->name ?? '-' }}</td>
                                <td class="px-4 py-3.5 text-xs text-slate-600 whitespace-nowrap">{{ $doc->document_date?->translatedFormat('d M Y') }}</td>
                                <td class="px-4 py-3.5 text-xs text-slate-600 whitespace-nowrap">{{ $doc->owner?->name ?? '-' }}</td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <x-status-badge :status="$doc->status" />
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('documents.show', $doc) }}" class="text-xs font-semibold text-[#B91C1C] hover:underline">Detail</a>

                                    @if($doc->latestVersion)
                                        <a href="{{ route('documents.download', $doc) }}" class="text-xs font-medium text-slate-600 hover:text-[#7F1D1D] hover:underline">Unduh</a>
                                    @endif

                                    @can('update', $doc)
                                        <a href="{{ route('documents.edit', $doc) }}" class="text-xs font-medium text-slate-600 hover:text-[#7F1D1D] hover:underline">Edit</a>
                                    @endcan

                                    @can('delete', $doc)
                                        <button type="button" wire:click="confirmDelete({{ $doc->id }})" class="text-xs font-medium text-rose-600 hover:underline cursor-pointer">Hapus</button>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($documents->hasPages())
                <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/50">
                    {{ $documents->links() }}
                </div>
            @endif
        </div>
    @endif

    {{-- Confirm Delete Modal --}}
    @if($confirmDeleteId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl border border-slate-200">
                <h3 class="text-base font-bold text-[#7F1D1D]">Hapus Dokumen Draft?</h3>
                <p class="mt-2 text-sm text-slate-600">
                    Anda yakin ingin menghapus dokumen <span class="font-mono font-semibold text-slate-900">{{ $confirmDeleteNumber }}</span>? Tindakan ini akan memindahkan dokumen dari daftar aktif.
                </p>
                <div class="mt-6 flex justify-end gap-2.5">
                    <button type="button" wire:click="$set('confirmDeleteId', null)" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50 cursor-pointer">
                        Batal
                    </button>
                    <button type="button" wire:click="deleteDocument" class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold cursor-pointer">
                        Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
