<div class="space-y-6">
    {{-- Header Action Row --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#7F1D1D]">Ringkasan Pengelolaan Dokumen</h2>
            <p class="text-sm text-slate-500 mt-0.5">Pantau status arsip digital, pengguna aktif, dan jejak aktivitas sistem.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('documents.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
                Lihat Semua Dokumen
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
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
        <x-stat-card label="Total Dokumen" :value="$totalDocuments" accent="navy" hint="Seluruh dokumen aktif & arsip" />
        <x-stat-card label="Draft" :value="$draftCount" accent="slate" hint="Masih disiapkan" />
        <x-stat-card label="Review" :value="$reviewCount" accent="blue" hint="Menunggu pemeriksaan" />
        <x-stat-card label="Approved" :value="$approvedCount" accent="green" hint="Disetujui administratif" />
        <x-stat-card label="Archived" :value="$archivedCount" accent="amber" hint="Tersimpan di arsip" />
        <x-stat-card label="Pengguna Aktif" :value="$activeUsersCount" accent="teal" :hint="$activeCategoriesCount . ' kategori aktif'" />
    </div>

    {{-- Main Grid: Recent Documents + Recent Activity --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        {{-- Recent Documents --}}
        <section class="xl:col-span-7 bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-[#7F1D1D]">Dokumen Terbaru</h3>
                    <p class="text-xs text-slate-500">Pembaruan dokumen terakhir di seluruh sistem</p>
                </div>
                <a href="{{ route('documents.index') }}" class="text-xs font-semibold text-[#B91C1C] hover:underline">Lihat semua &rarr;</a>
            </div>

            @if($recentDocuments->isEmpty())
                <div class="p-8 text-center text-sm text-slate-500">Belum ada dokumen tercatat.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#F9FAFB] text-[11px] font-semibold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                                <th class="px-5 py-3">Dokumen</th>
                                <th class="px-4 py-3">Kategori</th>
                                <th class="px-4 py-3">Pemilik</th>
                                <th class="px-4 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @foreach($recentDocuments as $doc)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="px-5 py-3.5">
                                        <a href="{{ route('documents.show', $doc) }}" class="font-medium text-[#7F1D1D] hover:text-[#B91C1C] block line-clamp-1">
                                            {{ $doc->title }}
                                        </a>
                                        <span class="text-xs text-slate-500 font-mono">{{ $doc->document_number }} &middot; v{{ $doc->current_version }}</span>
                                    </td>
                                    <td class="px-4 py-3.5 text-xs text-slate-600 whitespace-nowrap">{{ $doc->category?->name ?? '-' }}</td>
                                    <td class="px-4 py-3.5 text-xs text-slate-600 whitespace-nowrap">{{ $doc->owner?->name ?? '-' }}</td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <x-status-badge :status="$doc->status" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- Recent Activity Logs --}}
        <section class="xl:col-span-5 bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-[#7F1D1D]">Aktivitas Terbaru</h3>
                    <p class="text-xs text-slate-500">Jejak perubahan &amp; akses pengguna</p>
                </div>
                <a href="{{ route('admin.activity-logs') }}" class="text-xs font-semibold text-[#B91C1C] hover:underline">Audit log &rarr;</a>
            </div>

            @if($recentActivities->isEmpty())
                <div class="p-8 text-center text-sm text-slate-500">Belum ada aktivitas tercatat.</div>
            @else
                <ul class="divide-y divide-slate-100">
                    @foreach($recentActivities as $log)
                        <li class="px-5 py-3.5 hover:bg-slate-50/60 transition-colors">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-[#FEF2F2] text-[#B91C1C]">
                                    {{ $log->action->label() }}
                                </span>
                                <span class="text-[11px] text-slate-400 whitespace-nowrap">{{ $log->created_at?->diffForHumans() }}</span>
                            </div>
                            <p class="mt-1.5 text-xs text-slate-700 leading-relaxed">{{ $log->description }}</p>
                            <p class="mt-1 text-[11px] text-slate-400">
                                Oleh: <span class="text-slate-600 font-medium">{{ $log->user?->name ?? 'Sistem' }}</span>
                            </p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
</div>
