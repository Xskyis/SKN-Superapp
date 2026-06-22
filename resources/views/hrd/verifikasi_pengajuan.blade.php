@extends('layouts.app')

@section('title', 'Verifikasi Pengajuan - SKN Superapp')

@section('content')
<div class="flex flex-col xl:flex-row h-full gap-4 md:gap-6">
    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-ink mb-1">Verifikasi Pengajuan</h1>
                <p class="text-muted">Setujui atau tolak pengajuan pegawai secara efisien.</p>
            </div>
            <div>
                <button class="flex items-center gap-2 bg-brand-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-brand-700 transition-colors shadow-sm w-full sm:w-auto justify-center">
                    Semua
                </button>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex items-center gap-4 overflow-hidden">
                <div class="w-12 h-12 bg-amber-50 text-amber-500 rounded-xl flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1 truncate">Menunggu</div>
                    <div class="text-3xl font-bold text-amber-500 num truncate">{{ number_format($stats['pending'] ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>
            
            <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex items-center gap-4 overflow-hidden">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-500 rounded-xl flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1 truncate">Disetujui Hari Ini</div>
                    <div class="text-3xl font-bold text-emerald-500 num truncate">{{ number_format($stats['approved_today'] ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3 mb-6 bg-surface p-3 sm:p-2 rounded-2xl border border-hairline shadow-sm">
            <div class="flex flex-col sm:flex-row flex-1 gap-3 w-full">
                <div class="relative flex-1 sm:max-w-[320px]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" placeholder="Cari nama / NIK..." class="w-full bg-canvas sm:bg-transparent rounded-xl sm:rounded-none border-none py-2 pl-9 pr-3 text-sm focus:ring-0 outline-none text-ink placeholder-muted">
                </div>
                
                <div class="relative border-t sm:border-t-0 sm:border-l border-hairline pt-2 sm:pt-0 sm:pl-3">
                    <select class="appearance-none bg-transparent py-2 pl-3 pr-8 text-sm focus:ring-0 outline-none text-ink font-semibold cursor-pointer w-full sm:w-auto">
                        <option value="">Semua Jenis</option>
                        <option value="cuti">Cuti</option>
                        <option value="sakit">Sakit</option>
                        <option value="lembur">Lembur</option>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted pointer-events-none sm:top-1/2 sm:-translate-y-1/2"><path d="m6 9 6 6 6-6"/></svg>
                </div>

                <div class="relative border-t sm:border-t-0 sm:border-l border-hairline pt-2 sm:pt-0 sm:pl-3">
                    <select class="appearance-none bg-transparent py-2 pl-3 pr-8 text-sm focus:ring-0 outline-none text-ink font-semibold cursor-pointer w-full sm:w-auto">
                        <option value="">Departemen</option>
                        <option value="finance">Finance</option>
                        <option value="it">IT</option>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted pointer-events-none sm:top-1/2 sm:-translate-y-1/2"><path d="m6 9 6 6 6-6"/></svg>
                </div>
                
                <div class="pt-2 sm:pt-0 sm:pl-3 border-t sm:border-t-0 sm:border-l border-hairline flex items-center">
                    <button class="text-sm font-semibold text-brand-600 hover:text-brand-700 transition-colors w-full sm:w-auto text-center py-2 sm:py-0 px-3">
                        Reset
                    </button>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-surface border border-hairline rounded-2xl flex-1 overflow-hidden flex flex-col shadow-sm">
            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left border-collapse min-w-[800px]">
                    <thead class="bg-canvas sticky top-0 z-10 border-b border-hairline">
                        <tr class="text-[11px] font-bold text-muted uppercase tracking-widest">
                            <th class="py-4 px-6">Pegawai</th>
                            <th class="py-4 px-6">Jenis</th>
                            <th class="py-4 px-6">Detail</th>
                            <th class="py-4 px-6">Lampiran</th>
                            <th class="py-4 px-6">Diajukan</th>
                            <th class="py-4 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-hairline">
                        @forelse ($requests as $request)
                            <tr class="hover:bg-canvas transition-colors">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-brand-50 text-brand-600 font-bold flex items-center justify-center shrink-0">{{ strtoupper(substr($request['employee']?->name ?? 'P', 0, 2)) }}</div>
                                        <div>
                                            <div class="font-bold text-ink">{{ $request['employee']?->name ?? '-' }}</div>
                                            <div class="text-[11px] text-muted font-medium mt-0.5">{{ $request['employee']?->department?->name ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-widest bg-blue-50 text-blue-600">
                                        {{ $request['label'] }}
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="text-ink font-semibold">{{ $request['detail'] }}</div>
                                    <div class="text-muted text-xs mt-0.5">{{ $request['reason'] ?: '-' }}</div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="{{ $request['attachment_path'] ? 'text-brand-600' : 'text-muted/50' }} flex items-center gap-1.5">
                                        {{ $request['attachment_path'] ? 'Ada' : '-' }}
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-muted text-sm">
                                    {{ optional($request['created_at'])->format('d M') }}
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex flex-wrap justify-end gap-2">
                                        <button
                                            type="button"
                                            onclick="showRequestDetail(this)"
                                            data-name="{{ e($request['employee']?->name ?? '-') }}"
                                            data-meta="{{ e(($request['employee']?->department?->name ?? '-').' - NIK: '.($request['employee']?->nik ?? '-')) }}"
                                            data-label="{{ e($request['label']) }}"
                                            data-status="{{ e(ucfirst($request['status'])) }}"
                                            data-detail="{{ e($request['detail']) }}"
                                            data-reason="{{ e($request['reason'] ?: '-') }}"
                                            data-created="{{ e(optional($request['created_at'])->format('d M Y H:i')) }}"
                                            data-attachment="{{ e($request['attachment_path'] ?: '-') }}"
                                            data-approve="{{ $request['approve_route'] }}"
                                            data-reject="{{ $request['reject_route'] }}"
                                            class="px-3 py-1.5 bg-brand-50 text-brand-600 text-xs font-bold rounded-lg hover:bg-brand-100"
                                        >Detail</button>
                                        @if ($request['status'] === 'pending')
                                            <form method="POST" action="{{ $request['approve_route'] }}">
                                                @csrf
                                                <button class="px-3 py-1.5 bg-green-50 text-success text-xs font-bold rounded-lg hover:bg-green-100">Setujui</button>
                                            </form>
                                            <form method="POST" action="{{ $request['reject_route'] }}">
                                                @csrf
                                                <button class="px-3 py-1.5 bg-red-50 text-danger text-xs font-bold rounded-lg hover:bg-red-100">Tolak</button>
                                            </form>
                                        @else
                                            <span class="px-3 py-1.5 bg-canvas text-muted text-xs font-bold rounded-lg">{{ ucfirst($request['status']) }}</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 px-6 text-center text-muted">Belum ada pengajuan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="p-4 border-t border-hairline flex flex-col sm:flex-row items-center justify-between text-sm text-muted bg-surface gap-3 sm:gap-0">
                <span>Menampilkan {{ $requests->count() }} dari {{ $requests->count() }} entri</span>
                <div class="flex items-center gap-2">
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-canvas disabled:opacity-50" disabled>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                    </button>
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center bg-brand-600 text-white font-semibold shadow-sm">1</button>
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-canvas">2</button>
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-canvas">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Drawer Panel (Detail Pengajuan) -->
    <div id="panelDetailPengajuan" class="hidden w-full xl:w-[460px] shrink-0 bg-surface border border-hairline rounded-2xl shadow-sm flex-col h-auto xl:h-full overflow-hidden">
        <div class="p-6 border-b border-hairline flex items-center justify-between bg-surface z-10 shrink-0">
            <h2 class="text-xl font-bold text-ink">Detail Pengajuan</h2>
            <button onclick="const p = document.getElementById('panelDetailPengajuan'); p.classList.add('hidden'); p.classList.remove('flex');" class="text-muted hover:text-ink p-1.5 -mr-2 transition-colors rounded-lg hover:bg-canvas">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto bg-surface">
            <div class="p-6 pb-4">
                <div class="flex items-center gap-4 mb-4">
                    <div id="detailInitial" class="w-14 h-14 rounded-full bg-brand-50 text-brand-600 font-bold flex items-center justify-center border border-hairline shadow-sm">PG</div>
                    <div>
                        <div id="detailName" class="font-bold text-lg text-ink">Pilih pengajuan</div>
                        <div id="detailMeta" class="text-xs text-muted font-medium mt-0.5">Detail akan muncul dari data pengajuan yang diklik.</div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span id="detailLabel" class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-widest bg-amber-50 text-amber-600">-</span>
                    <span id="detailStatus" class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-widest bg-amber-50 text-amber-600">-</span>
                </div>
            </div>

            <hr class="border-hairline border-t">

            <div class="p-6 space-y-6">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1.5">Diajukan</div>
                        <div id="detailCreated" class="font-semibold text-ink text-sm">-</div>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1.5">Periode/Jam</div>
                        <div id="detailPeriod" class="font-semibold text-ink text-sm">-</div>
                    </div>
                </div>

                <div>
                    <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1.5">Alasan</div>
                    <div id="detailReason" class="text-sm text-ink leading-relaxed">-</div>
                </div>

                <div>
                    <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-2">Lampiran Dokumen</div>
                    <div class="rounded-xl border border-hairline bg-canvas p-4 text-sm text-muted">
                        <span id="detailAttachment" class="break-all">-</span>
                    </div>
                </div>

                <div class="bg-brand-50/50 border border-brand-100 rounded-xl p-4 flex gap-3">
                    <div class="text-brand-600 shrink-0 mt-0.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y2="16"/></svg>
                    </div>
                    <div class="text-xs text-brand-700 leading-relaxed font-medium">
                        Keputusan HRD akan tercatat pada status history dan audit log.
                    </div>
                </div>
            </div>

            <hr class="border-hairline border-t">

            <div class="p-6">
                <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-4">Timeline Pengajuan</div>
                <div class="relative pl-6 space-y-6">
                    <div class="absolute left-[11px] top-2 bottom-2 w-px bg-hairline"></div>
                    <div class="relative">
                        <div class="absolute -left-[29px] top-1 w-5 h-5 rounded-full bg-emerald-500 flex items-center justify-center ring-4 ring-surface">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        </div>
                        <div>
                            <div id="detailTimelineSubmitter" class="font-bold text-sm text-ink mb-0.5">Diajukan oleh -</div>
                            <div id="detailTimelineCreated" class="text-[11px] text-muted">-</div>
                        </div>
                    </div>
                    <div class="relative">
                        <div class="absolute -left-[29px] top-1 w-5 h-5 rounded-full bg-surface border-2 border-amber-500 flex items-center justify-center ring-4 ring-surface">
                            <div class="w-1.5 h-1.5 bg-amber-500 rounded-full"></div>
                        </div>
                        <div>
                            <div class="font-bold text-sm text-ink mb-0.5">Menunggu/riwayat keputusan HRD</div>
                            <div class="text-[11px] text-muted">Status diproses dari database</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-6 border-t border-hairline bg-surface flex items-center justify-end gap-3 shrink-0">
            <form id="detailRejectForm" method="POST" action="#">
                @csrf
                <button class="px-6 py-2.5 rounded-xl text-sm font-bold text-danger bg-surface border border-danger/30 hover:bg-red-50 hover:border-danger transition-colors w-full sm:w-auto text-center">Tolak Pengajuan</button>
            </form>
            <form id="detailApproveForm" method="POST" action="#">
                @csrf
                <button class="px-6 py-2.5 rounded-xl text-sm font-bold bg-emerald-500 text-white hover:bg-emerald-600 shadow-sm transition-colors w-full sm:w-auto text-center flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                    Setujui
                </button>
            </form>
        </div>
    </div>
</div>
<script>
    function showRequestDetail(button) {
        const panel = document.getElementById('panelDetailPengajuan');
        panel.classList.remove('hidden');
        panel.classList.add('flex');

        const name = button.dataset.name || '-';
        document.getElementById('detailInitial').textContent = name.slice(0, 2).toUpperCase();
        document.getElementById('detailName').textContent = name;
        document.getElementById('detailMeta').textContent = button.dataset.meta || '-';
        document.getElementById('detailLabel').textContent = button.dataset.label || '-';
        document.getElementById('detailStatus').textContent = button.dataset.status || '-';
        document.getElementById('detailCreated').textContent = button.dataset.created || '-';
        document.getElementById('detailPeriod').textContent = button.dataset.detail || '-';
        document.getElementById('detailReason').textContent = button.dataset.reason || '-';
        document.getElementById('detailAttachment').textContent = button.dataset.attachment || '-';
        document.getElementById('detailTimelineSubmitter').textContent = 'Diajukan oleh ' + name;
        document.getElementById('detailTimelineCreated').textContent = button.dataset.created || '-';
        document.getElementById('detailApproveForm').action = button.dataset.approve || '#';
        document.getElementById('detailRejectForm').action = button.dataset.reject || '#';
    }
</script>
@endsection

