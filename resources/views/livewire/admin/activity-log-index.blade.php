<div class="space-y-6">
    <div>
        <h2 class="text-xl font-bold text-[#7F1D1D]">Activity Log &amp; Audit Trail</h2>
        <p class="text-sm text-slate-500 mt-0.5">Catatan seluruh aktivitas autentikasi, pengelolaan dokumen, kategori, dan pengguna (bersifat baca-saja).</p>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs space-y-3">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-4">
                <label class="block text-xs font-medium text-slate-600 mb-1">Cari Deskripsi / IP</label>
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="Cari deskripsi aktivitas atau IP..." class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#B91C1C] focus:outline-none">
            </div>
            <div class="md:col-span-3">
                <label class="block text-xs font-medium text-slate-600 mb-1">Pengguna</label>
                <select wire:model.live="userId" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#B91C1C] focus:outline-none">
                    <option value="">Semua Pengguna</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-3">
                <label class="block text-xs font-medium text-slate-600 mb-1">Jenis Aktivitas</label>
                <select wire:model.live="action" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#B91C1C] focus:outline-none">
                    <option value="">Semua Aktivitas</option>
                    @foreach($actions as $act)
                        <option value="{{ $act->value }}">{{ $act->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2 flex items-end">
                <button type="button" wire:click="resetFilters" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-slate-50 hover:bg-slate-100 text-xs font-semibold text-slate-700 cursor-pointer">
                    Reset
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 pt-2 border-t border-slate-100">
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Dari Tanggal</label>
                <input type="date" wire:model.live="dateFrom" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm focus:border-[#B91C1C] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Sampai Tanggal</label>
                <input type="date" wire:model.live="dateTo" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm focus:border-[#B91C1C] focus:outline-none">
            </div>
        </div>
    </div>

    @if($logs->isEmpty())
        <x-empty-state title="Tidak ada catatan aktivitas" description="Belum ada log aktivitas yang sesuai dengan filter yang dipilih." />
    @else
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F9FAFB] text-[11px] font-semibold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                            <th class="px-5 py-3">Waktu</th>
                            <th class="px-4 py-3">Pengguna</th>
                            <th class="px-4 py-3">Aktivitas</th>
                            <th class="px-4 py-3">Deskripsi</th>
                            <th class="px-4 py-3">Dokumen</th>
                            <th class="px-5 py-3">IP Address</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach($logs as $log)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3 text-xs text-slate-500 whitespace-nowrap">{{ $log->created_at?->translatedFormat('d M Y, H:i:s') }}</td>
                                <td class="px-4 py-3 text-xs font-medium text-slate-800 whitespace-nowrap">{{ $log->user?->name ?? 'Sistem' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-[#FEF2F2] text-[#B91C1C]">
                                        {{ $log->action->label() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-700 min-w-[260px]">{{ $log->description }}</td>
                                <td class="px-4 py-3 text-xs font-mono whitespace-nowrap">
                                    @if($log->document && !$log->document->trashed())
                                        <a href="{{ route('documents.show', $log->document) }}" class="text-[#B91C1C] hover:underline">{{ $log->document->document_number }}</a>
                                    @elseif($log->document)
                                        <span class="text-slate-400">{{ $log->document->document_number }} (dihapus)</span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-xs font-mono text-slate-400 whitespace-nowrap">{{ $log->ip_address ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($logs->hasPages())
                <div class="px-5 py-3.5 border-t border-slate-100">{{ $logs->links() }}</div>
            @endif
        </div>
    @endif
</div>
