@extends('layouts.app')

@section('title', 'Verifikasi Pengajuan - SKN Superapp')

@section('content')
<div class="flex flex-col h-full gap-4 md:gap-6 pb-10">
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
        <form method="GET" action="{{ route('hrd.verifications.page') }}" class="flex flex-col xl:flex-row xl:items-center justify-between gap-3 mb-6 bg-surface p-3 sm:p-2 rounded-2xl border border-hairline shadow-sm">
            <div class="flex flex-col sm:flex-row flex-1 gap-3 w-full">
                <div class="relative flex-1 sm:max-w-[320px]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / NIK..." class="w-full bg-canvas sm:bg-transparent rounded-xl sm:rounded-none border-none py-2 pl-9 pr-3 text-sm focus:ring-0 outline-none text-ink placeholder-muted">
                </div>
                
                <div class="relative border-t sm:border-t-0 sm:border-l border-hairline pt-2 sm:pt-0 sm:pl-3">
                    <select name="type" class="appearance-none bg-transparent py-2 pl-3 pr-8 text-sm focus:ring-0 outline-none text-ink font-semibold cursor-pointer w-full sm:w-auto">
                        <option value="">Semua Jenis</option>
                        <option value="cuti" @selected(request('type') == 'cuti')>Cuti</option>
                        <option value="sakit" @selected(request('type') == 'sakit')>Sakit</option>
                        <option value="izin" @selected(request('type') == 'izin')>Izin</option>
                        <option value="lembur" @selected(request('type') == 'lembur')>Lembur</option>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted pointer-events-none sm:top-1/2 sm:-translate-y-1/2"><path d="m6 9 6 6 6-6"/></svg>
                </div>

                <div class="relative border-t sm:border-t-0 sm:border-l border-hairline pt-2 sm:pt-0 sm:pl-3">
                    <select name="department_id" class="appearance-none bg-transparent py-2 pl-3 pr-8 text-sm focus:ring-0 outline-none text-ink font-semibold cursor-pointer w-full sm:w-auto">
                        <option value="">Departemen</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" @selected(request('department_id') == $dept->id)>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted pointer-events-none sm:top-1/2 sm:-translate-y-1/2"><path d="m6 9 6 6 6-6"/></svg>
                </div>
                
                <div class="pt-2 sm:pt-0 sm:pl-3 border-t sm:border-t-0 sm:border-l border-hairline flex items-center gap-2">
                    <a href="{{ route('hrd.verifications.page') }}" class="text-sm font-semibold text-muted hover:text-ink transition-colors w-full sm:w-auto text-center py-2 sm:py-0 px-3">
                        Reset
                    </a>
                    <button type="submit" class="text-sm font-bold text-brand-600 hover:text-brand-700 transition-colors w-full sm:w-auto text-center py-2 sm:py-0 px-3">
                        Terapkan
                    </button>
                </div>
            </div>
        </form>

        <!-- Table -->
        <div class="bg-surface border border-hairline rounded-2xl flex-1 overflow-visible flex flex-col shadow-sm">
            <div class="overflow-x-visible flex-1">
                <table class="w-full text-left border-collapse min-w-[800px]">
                    <thead class="bg-canvas sticky top-0 z-10 border-b border-hairline">
                        <tr class="text-[11px] font-bold text-muted uppercase tracking-widest">
                            <th class="py-4 px-6">Pegawai</th>
                            <th class="py-4 px-6">Jenis</th>
                            <th class="py-4 px-6">Detail</th>
                            <th class="py-4 px-6">Lampiran</th>
                            <th class="py-4 px-6">Diajukan</th>
                            <th class="py-4 px-6">Status</th>
                            <th class="py-4 px-6 text-center">Aksi</th>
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
                                    @php
                                        $statusClass = match($request['status']) {
                                            'approved' => 'bg-green-50 text-success',
                                            'rejected' => 'bg-red-50 text-danger',
                                            default => 'bg-amber-50 text-amber-600',
                                        };
                                        $statusLabel = match($request['status']) {
                                            'approved' => 'Disetujui',
                                            'rejected' => 'Ditolak',
                                            default => 'Menunggu',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-widest {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <div x-data="{ open: false }" @click.away="open = false" class="relative inline-block text-left">
                                        <button @click="open = !open" class="p-2 text-muted hover:text-ink hover:bg-canvas rounded-lg transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"/><circle cx="12" cy="5" r="1"/><circle cx="12" cy="19" r="1"/></svg>
                                        </button>
                                        <div x-show="open" class="absolute right-0 mt-2 w-48 bg-surface rounded-xl shadow-lg border border-hairline py-1 z-50 text-left" style="display: none;">
                                            <button onclick="openModal('modal-detail-{{ $request['source'] }}-{{ $request['id'] }}')" class="w-full text-left px-4 py-2 text-sm font-medium text-ink hover:bg-canvas transition-colors">
                                                Lihat Detail
                                            </button>
                                            @if ($request['status'] === 'pending')
                                            <button onclick="openModal('modal-approve-{{ $request['source'] }}-{{ $request['id'] }}')" class="w-full text-left px-4 py-2 text-sm font-medium text-success hover:bg-green-50 transition-colors">
                                                Setujui Pengajuan
                                            </button>
                                            <button onclick="openModal('modal-reject-{{ $request['source'] }}-{{ $request['id'] }}')" class="w-full text-left px-4 py-2 text-sm font-medium text-danger hover:bg-red-50 transition-colors">
                                                Tolak Pengajuan
                                            </button>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <!-- Modals -->
                                    <!-- Detail Modal -->
                                    <div id="modal-detail-{{ $request['source'] }}-{{ $request['id'] }}" class="fixed inset-0 z-[100] hidden text-left">
                                        <div class="absolute inset-0 bg-ink/50 backdrop-blur-sm transition-opacity" onclick="closeModal('modal-detail-{{ $request['source'] }}-{{ $request['id'] }}')"></div>
                                        <div class="flex items-center justify-center min-h-screen p-4">
                                            <div class="relative bg-surface w-full max-w-lg rounded-2xl shadow-xl overflow-hidden text-left">
                                                <div class="p-6 border-b border-hairline flex items-center justify-between bg-canvas/50">
                                                    <h3 class="text-lg font-bold text-ink">Detail Pengajuan</h3>
                                                    <button onclick="closeModal('modal-detail-{{ $request['source'] }}-{{ $request['id'] }}')" class="p-2 text-muted hover:text-ink hover:bg-canvas rounded-lg transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                                                    </button>
                                                </div>
                                                <div class="p-6 space-y-6">
                                                    <div class="flex items-center gap-4">
                                                        <div class="w-14 h-14 rounded-full bg-brand-50 text-brand-600 font-bold flex items-center justify-center border border-hairline shadow-sm text-xl">{{ strtoupper(substr($request['employee']?->name ?? 'P', 0, 2)) }}</div>
                                                        <div>
                                                            <div class="font-bold text-ink text-lg">{{ $request['employee']?->name ?? '-' }}</div>
                                                            <div class="text-sm text-muted">NIK: {{ $request['employee']?->nik ?? '-' }} - {{ $request['employee']?->department?->name ?? '-' }}</div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="grid grid-cols-2 gap-4">
                                                        <div class="bg-canvas p-4 rounded-xl border border-hairline">
                                                            <div class="text-[11px] font-bold text-muted uppercase tracking-widest mb-1">Diajukan</div>
                                                            <div class="font-semibold text-ink text-sm">{{ optional($request['created_at'])->format('d M Y H:i') ?? '-' }}</div>
                                                        </div>
                                                        <div class="bg-canvas p-4 rounded-xl border border-hairline">
                                                            <div class="text-[11px] font-bold text-muted uppercase tracking-widest mb-1">Periode/Jam</div>
                                                            <div class="font-semibold text-ink text-sm">{{ $request['detail'] }}</div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div>
                                                        <div class="text-[11px] font-bold text-muted uppercase tracking-widest mb-1.5">Alasan</div>
                                                        <div class="text-sm text-ink leading-relaxed p-4 rounded-xl border border-hairline bg-canvas">{{ $request['reason'] ?: '-' }}</div>
                                                    </div>
                                                    
                                                    @if($request['attachment_path'])
                                                    <div>
                                                        <div class="text-[11px] font-bold text-muted uppercase tracking-widest mb-1.5">Lampiran Dokumen</div>
                                                        <a href="{{ Storage::url($request['attachment_path']) }}" target="_blank" class="inline-flex items-center gap-2 text-sm text-brand-600 hover:text-brand-700 font-bold p-4 rounded-xl border border-hairline bg-canvas hover:bg-surface transition-colors w-full">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                                                            Lihat Lampiran Dokumen
                                                        </a>
                                                    </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @if ($request['status'] === 'pending')
                                    <!-- Approve Modal -->
                                    <div id="modal-approve-{{ $request['source'] }}-{{ $request['id'] }}" class="fixed inset-0 z-[100] hidden text-left">
                                        <div class="absolute inset-0 bg-ink/50 backdrop-blur-sm transition-opacity" onclick="closeModal('modal-approve-{{ $request['source'] }}-{{ $request['id'] }}')"></div>
                                        <div class="flex items-center justify-center min-h-screen p-4">
                                            <div class="relative bg-surface w-full max-w-md rounded-2xl shadow-xl overflow-hidden text-left">
                                                <div class="p-6 border-b border-hairline flex items-center justify-between bg-green-50/50">
                                                    <h3 class="text-lg font-bold text-success">Setujui Pengajuan</h3>
                                                    <button onclick="closeModal('modal-approve-{{ $request['source'] }}-{{ $request['id'] }}')" class="p-2 text-muted hover:text-ink hover:bg-canvas rounded-lg transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                                                    </button>
                                                </div>
                                                <form method="POST" action="{{ $request['approve_route'] }}" class="p-6 space-y-6">
                                                    @csrf
                                                    <div>
                                                        <label class="block text-[11px] font-bold text-muted uppercase tracking-widest mb-2">Catatan Verifikasi (Opsional)</label>
                                                        <textarea name="note" rows="3" class="w-full bg-canvas border border-hairline rounded-xl p-3 text-sm focus:ring-2 focus:ring-success/50 outline-none transition-shadow" placeholder="Tambahkan catatan persetujuan jika perlu..."></textarea>
                                                    </div>
                                                    <div class="flex items-center gap-3 justify-end pt-2">
                                                        <button type="button" onclick="closeModal('modal-approve-{{ $request['source'] }}-{{ $request['id'] }}')" class="px-4 py-2 rounded-xl text-sm font-semibold text-muted hover:bg-canvas transition-colors">Batal</button>
                                                        <button type="submit" class="px-6 py-2 rounded-xl text-sm font-bold bg-success text-white hover:bg-green-700 shadow-sm transition-colors flex items-center gap-2">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                                            Setujui Pengajuan
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Reject Modal -->
                                    <div id="modal-reject-{{ $request['source'] }}-{{ $request['id'] }}" class="fixed inset-0 z-[100] hidden text-left">
                                        <div class="absolute inset-0 bg-ink/50 backdrop-blur-sm transition-opacity" onclick="closeModal('modal-reject-{{ $request['source'] }}-{{ $request['id'] }}')"></div>
                                        <div class="flex items-center justify-center min-h-screen p-4">
                                            <div class="relative bg-surface w-full max-w-md rounded-2xl shadow-xl overflow-hidden text-left">
                                                <div class="p-6 border-b border-hairline flex items-center justify-between bg-red-50/50">
                                                    <h3 class="text-lg font-bold text-danger">Tolak Pengajuan</h3>
                                                    <button onclick="closeModal('modal-reject-{{ $request['source'] }}-{{ $request['id'] }}')" class="p-2 text-muted hover:text-ink hover:bg-canvas rounded-lg transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                                                    </button>
                                                </div>
                                                <form method="POST" action="{{ $request['reject_route'] }}" class="p-6 space-y-6">
                                                    @csrf
                                                    <div>
                                                        <label class="block text-[11px] font-bold text-muted uppercase tracking-widest mb-2">Alasan Penolakan (Opsional)</label>
                                                        <textarea name="note" rows="3" class="w-full bg-canvas border border-hairline rounded-xl p-3 text-sm focus:ring-2 focus:ring-danger/50 outline-none transition-shadow" placeholder="Jelaskan alasan pengajuan ditolak..."></textarea>
                                                    </div>
                                                    <div class="flex items-center gap-3 justify-end pt-2">
                                                        <button type="button" onclick="closeModal('modal-reject-{{ $request['source'] }}-{{ $request['id'] }}')" class="px-4 py-2 rounded-xl text-sm font-semibold text-muted hover:bg-canvas transition-colors">Batal</button>
                                                        <button type="submit" class="px-6 py-2 rounded-xl text-sm font-bold bg-danger text-white hover:bg-red-700 shadow-sm transition-colors">
                                                            Tolak Pengajuan
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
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
            
            <div class="p-4 border-t border-hairline flex flex-col sm:flex-row items-center justify-between text-sm text-muted bg-surface gap-4">
                <div class="flex items-center gap-3">
                    <span>Menampilkan {{ $requests->firstItem() ?? 0 }}-{{ $requests->lastItem() ?? 0 }} dari {{ $requests->total() }} entri</span>
                    <div class="w-px h-4 bg-hairline"></div>
                    <form method="GET" action="{{ route('hrd.verifications.page') }}" class="flex items-center gap-2" id="perPageForm">
                        @foreach(request()->except('per_page', 'page') as $key => $value)
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endforeach
                        <label for="per_page" class="text-xs font-semibold">Tampilkan:</label>
                        <select name="per_page" id="per_page" onchange="document.getElementById('perPageForm').submit()" class="bg-canvas border border-hairline rounded-lg px-2 py-1 text-xs font-medium text-ink focus:outline-none focus:ring-1 focus:ring-brand-500">
                            <option value="10" @selected(request('per_page', 10) == 10)>10</option>
                            <option value="25" @selected(request('per_page') == 25)>25</option>
                            <option value="50" @selected(request('per_page') == 50)>50</option>
                            <option value="100" @selected(request('per_page') == 100)>100</option>
                        </select>
                    </form>
                </div>
                <div class="flex items-center gap-2">
                    {{ $requests->links('pagination::tailwind') }}
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function openModal(id) {
    const el = document.getElementById(id);
    if(el) {
        el.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
}
function closeModal(id) {
    const el = document.getElementById(id);
    if(el) {
        el.classList.add('hidden');
        document.body.style.overflow = '';
    }
}
</script>
@endsection

