<div class="space-y-6">
    {{-- Header Action Row --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#7F1D1D]">Selamat Datang, {{ auth()->user()->name }}</h2>
            <p class="text-sm text-slate-500 mt-0.5">Kelola dokumen administrasi Anda dan pantau status pengarsipan.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('documents.mine') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
                Dokumen Saya
            </a>
            <a href="{{ route('documents.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#B91C1C] hover:bg-[#991B1B] text-white text-sm font-semibold transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Dokumen
            </a>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <x-stat-card label="Dokumen Saya" :value="$totalOwn" accent="navy" :hint="$sharedAccessibleCount . ' dokumen bersama tersedia'" />
        <x-stat-card label="Draft" :value="$draftCount" accent="slate" hint="Dapat diubah &amp; dilengkapi" />
        <x-stat-card label="Review" :value="$reviewCount" accent="blue" hint="Sedang diperiksa" />
        <x-stat-card label="Approved" :value="$approvedCount" accent="green" hint="Disetujui administratif" />
        <x-stat-card label="Archived" :value="$archivedCount" accent="amber" hint="Arsip nonaktif (read-only)" />
    </div>

    {{-- Recent Own Documents --}}
    <section class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-semibold text-[#7F1D1D]">Dokumen Terbaru Milik Saya</h3>
                <p class="text-xs text-slate-500">Daftar dokumen yang Anda buat atau perbarui terakhir</p>
            </div>
            <a href="{{ route('documents.mine') }}" class="text-xs font-semibold text-[#B91C1C] hover:underline">Lihat semua &rarr;</a>
        </div>

        @if($recentOwnDocuments->isEmpty())
            <div class="p-8">
                <x-empty-state
                    title="Belum ada dokumen"
                    description="Anda belum membuat dokumen apa pun. Mulai dengan mengunggah dokumen PDF pertama Anda."
                >
                    <x-slot:action>
                        <a href="{{ route('documents.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#B91C1C] hover:bg-[#991B1B] text-white text-sm font-semibold">
                            Tambah Dokumen
                        </a>
                    </x-slot:action>
                </x-empty-state>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F9FAFB] text-[11px] font-semibold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                            <th class="px-5 py-3">Nomor &amp; Judul Dokumen</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Tanggal Dokumen</th>
                            <th class="px-4 py-3">Versi</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach($recentOwnDocuments as $doc)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-5 py-3.5">
                                    <a href="{{ route('documents.show', $doc) }}" class="font-medium text-[#7F1D1D] hover:text-[#B91C1C] block">
                                        {{ $doc->title }}
                                    </a>
                                    <span class="text-xs text-slate-500 font-mono">{{ $doc->document_number }}</span>
                                </td>
                                <td class="px-4 py-3.5 text-xs text-slate-600">{{ $doc->category?->name ?? '-' }}</td>
                                <td class="px-4 py-3.5 text-xs text-slate-600 whitespace-nowrap">{{ $doc->document_date?->translatedFormat('d M Y') }}</td>
                                <td class="px-4 py-3.5 text-xs font-mono text-slate-600">v{{ $doc->current_version }}</td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <x-status-badge :status="$doc->status" />
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('documents.show', $doc) }}" class="text-xs font-semibold text-[#B91C1C] hover:underline">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
