@extends('layouts.app')

@section('title', 'Pengumuman - SKN Superapp')

@section('content')
<div class="flex flex-col h-full pb-10">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-ink mb-1">Pengumuman</h1>
            <p class="text-muted">Sampaikan informasi ke pegawai.</p>
        </div>
        <div>
            <button type="button" onclick="openModal('modal-buat-pengumuman')" class="flex items-center gap-2 bg-brand-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-brand-700 transition-colors shadow-sm w-full sm:w-auto justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Buat Pengumuman
            </button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex items-center gap-4 overflow-hidden">
            <div class="w-12 h-12 bg-emerald-50 text-emerald-500 rounded-xl flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1 truncate">Terbit</div>
                <div class="text-3xl font-bold text-ink num truncate">{{ number_format($stats['active'] ?? 0, 0, ',', '.') }}</div>
            </div>
        </div>
        
        <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex items-center gap-4 overflow-hidden">
            <div class="w-12 h-12 bg-brand-50 text-brand-600 rounded-xl flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1 truncate">Total (Semua Audiens)</div>
                <div class="text-3xl font-bold text-ink num truncate">{{ number_format(($stats['audiences']['all'] ?? 0), 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex items-center gap-4 overflow-hidden">
            <div class="w-12 h-12 bg-canvas text-muted rounded-xl flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M3 15h6"/><path d="M3 19h6"/><path d="M8 12l1 1 3-3"/></svg>
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1 truncate">Draft</div>
                <div class="text-3xl font-bold text-ink num truncate">{{ number_format($stats['draft'] ?? 0, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <!-- Filter Bar & Table -->
    <div class="bg-surface border border-hairline rounded-2xl flex-1 flex flex-col shadow-sm min-h-0">
        <!-- Filter Bar -->
        <form method="GET" action="{{ route('hrd.announcements.page') }}" class="p-4 border-b border-hairline bg-canvas/50 shrink-0">
            @if(request('per_page'))
                <input type="hidden" name="per_page" value="{{ request('per_page') }}">
            @endif
            <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">
                <div class="flex flex-col sm:flex-row flex-1 gap-3 w-full flex-wrap xl:flex-nowrap">
                    <div class="relative w-full sm:w-[280px] shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pengumuman..." class="w-full bg-surface rounded-xl border border-hairline py-2 pl-9 pr-3 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink placeholder-muted">
                    </div>
                    
                    <div class="relative border-t sm:border-t-0 sm:border-l border-hairline pt-2 sm:pt-0 sm:pl-3 w-full sm:w-auto flex-1 xl:flex-none">
                        <select name="audience" class="appearance-none bg-transparent py-2 pl-3 pr-8 text-sm focus:ring-0 outline-none text-ink font-semibold cursor-pointer w-full sm:w-auto">
                            <option value="">Semua Audiens</option>
                            <option value="all" @selected(request('audience') == 'all')>Semua Pegawai</option>
                            <option value="employee" @selected(request('audience') == 'employee')>Pegawai (Employee)</option>
                            <option value="hrd" @selected(request('audience') == 'hrd')>HRD</option>
                            <option value="finance" @selected(request('audience') == 'finance')>Keuangan (Finance)</option>
                        </select>
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted pointer-events-none sm:top-1/2 sm:-translate-y-1/2"><path d="m6 9 6 6 6-6"/></svg>
                    </div>

                    <div class="relative border-t sm:border-t-0 sm:border-l border-hairline pt-2 sm:pt-0 sm:pl-3 w-full sm:w-auto flex-1 xl:flex-none">
                        <select name="status" class="appearance-none bg-transparent py-2 pl-3 pr-8 text-sm focus:ring-0 outline-none text-ink font-semibold cursor-pointer w-full sm:w-auto">
                            <option value="">Semua Status</option>
                            <option value="active" @selected(request('status') == 'active')>Terbit</option>
                            <option value="inactive" @selected(request('status') == 'inactive')>Nonaktif</option>
                            <option value="draft" @selected(request('status') == 'draft')>Draft</option>
                        </select>
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted pointer-events-none sm:top-1/2 sm:-translate-y-1/2"><path d="m6 9 6 6 6-6"/></svg>
                    </div>

                    <div class="relative border-t sm:border-t-0 sm:border-l border-hairline pt-2 sm:pt-0 sm:pl-3 w-full sm:w-auto shrink-0 flex items-center">
                        <input type="date" name="date" value="{{ request('date') }}" class="w-full bg-surface border border-hairline rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                    </div>
                </div>
                <div class="pt-2 xl:pt-0 border-t xl:border-t-0 border-hairline w-full xl:w-auto flex items-center gap-2 justify-end sm:justify-start sm:pl-3 xl:border-l">
                    <a href="{{ route('hrd.announcements.page') }}" class="text-sm font-semibold text-muted hover:text-ink transition-colors px-3 py-2 w-full sm:w-auto text-center">
                        Reset
                    </a>
                    <button type="submit" class="text-sm font-bold text-brand-600 hover:text-brand-700 transition-colors px-3 py-2 w-full sm:w-auto text-center">
                        Terapkan
                    </button>
                </div>
            </div>
        </form>

        <!-- Table -->
        <div class="overflow-x-auto flex-1">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-canvas sticky top-0 z-10 border-b border-hairline">
                    <tr class="text-[11px] font-bold text-muted uppercase tracking-widest">
                        <th class="py-4 px-6">Pengumuman</th>
                        <th class="py-4 px-6">Target Audiens</th>
                        <th class="py-4 px-6">Terbit / Pembuat</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-hairline">
                    @forelse ($announcements as $announcement)
                        <tr class="hover:bg-canvas/50 transition-colors">
                            <td class="py-4 px-6">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 bg-brand-50 text-brand-600 rounded-lg flex items-center justify-center shrink-0 mt-0.5">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11.692 8.718a2.5 2.5 0 0 1 3.585-2.653l6.545 3.09c.81.383.81 1.542 0 1.926l-6.545 3.09a2.5 2.5 0 0 1-3.585-2.653V8.718Z"/><path d="M5 8h4v8H5z"/><path d="M7 16v4"/></svg>
                                    </div>
                                    <div class="min-w-[200px] whitespace-normal">
                                        <div class="font-bold text-ink mb-1 text-[13px] leading-snug">{{ $announcement->title }}</div>
                                        <div class="text-xs text-muted leading-relaxed line-clamp-2">{{ $announcement->content }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold tracking-widest bg-brand-50 text-brand-600 uppercase">
                                    {{ $announcement->audience }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="text-ink font-semibold">{{ optional($announcement->published_at ?? $announcement->created_at)->format('d M Y') }}</div>
                                <div class="text-xs text-muted mt-0.5">{{ $announcement->creator?->name ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-6">
                                @if(!$announcement->published_at)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold tracking-widest bg-canvas text-muted uppercase">Draft</span>
                                @elseif($announcement->is_active)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold tracking-widest bg-emerald-50 text-emerald-600 uppercase">Terbit</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold tracking-widest bg-red-50 text-danger uppercase">Nonaktif</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div x-data="{ open: false }" @click.away="open = false" class="relative inline-block text-left">
                                    <button @click="open = !open" class="p-2 text-muted hover:text-ink hover:bg-canvas rounded-lg transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"/><circle cx="12" cy="5" r="1"/><circle cx="12" cy="19" r="1"/></svg>
                                    </button>
                                    <div x-show="open" class="absolute right-0 mt-2 w-48 bg-surface rounded-xl shadow-lg border border-hairline py-1 z-50 text-left" style="display: none;">
                                        <button onclick="openModal('modal-detail-{{ $announcement->id }}')" class="w-full text-left px-4 py-2 text-sm font-medium text-ink hover:bg-canvas transition-colors">
                                            Lihat Detail
                                        </button>
                                        <button onclick="openModal('modal-update-{{ $announcement->id }}')" class="w-full text-left px-4 py-2 text-sm font-medium text-ink hover:bg-canvas transition-colors">
                                            Update Pengumuman
                                        </button>
                                        <div class="h-px bg-hairline my-1"></div>
                                        <button onclick="openModal('modal-delete-{{ $announcement->id }}')" class="w-full text-left px-4 py-2 text-sm font-medium text-danger hover:bg-red-50 transition-colors">
                                            Nonaktifkan / Hapus
                                        </button>
                                    </div>
                                </div>

                                <!-- Detail Modal -->
                                <div id="modal-detail-{{ $announcement->id }}" class="fixed inset-0 z-[100] hidden text-left whitespace-normal">
                                    <div class="absolute inset-0 bg-ink/50 backdrop-blur-sm transition-opacity" onclick="closeModal('modal-detail-{{ $announcement->id }}')"></div>
                                    <div class="flex items-center justify-center min-h-screen p-4">
                                        <div class="relative bg-surface w-full max-w-lg rounded-2xl shadow-xl overflow-hidden flex flex-col max-h-[90vh]">
                                            <div class="p-6 border-b border-hairline flex items-center justify-between bg-canvas/50 shrink-0">
                                                <h3 class="text-lg font-bold text-ink">Detail Pengumuman</h3>
                                                <button onclick="closeModal('modal-detail-{{ $announcement->id }}')" class="p-2 text-muted hover:text-ink hover:bg-canvas rounded-lg transition-colors">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                                                </button>
                                            </div>
                                            <div class="p-6 space-y-6 overflow-y-auto">
                                                <div class="flex items-center gap-2 mb-2">
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold tracking-widest {{ $announcement->is_active ? 'bg-emerald-50 text-emerald-600' : 'bg-canvas text-muted' }} uppercase">
                                                        {{ $announcement->is_active ? 'Terbit' : 'Nonaktif' }}
                                                    </span>
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold tracking-widest bg-brand-50 text-brand-600 uppercase">
                                                        {{ $announcement->audience }}
                                                    </span>
                                                </div>
                                                <h3 class="text-xl font-bold text-ink">{{ $announcement->title }}</h3>
                                                <div class="text-sm text-ink leading-relaxed whitespace-pre-wrap p-4 bg-canvas rounded-xl border border-hairline">{{ $announcement->content }}</div>
                                                <div class="flex flex-wrap gap-4 pt-4 border-t border-hairline">
                                                    <div>
                                                        <div class="text-[11px] font-bold text-muted uppercase tracking-widest mb-1">Diterbitkan Pada</div>
                                                        <div class="font-semibold text-ink text-sm">{{ optional($announcement->published_at ?? $announcement->created_at)->format('d M Y H:i') }}</div>
                                                    </div>
                                                    <div>
                                                        <div class="text-[11px] font-bold text-muted uppercase tracking-widest mb-1">Dibuat Oleh</div>
                                                        <div class="font-semibold text-ink text-sm">{{ $announcement->creator?->name ?? '-' }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Update Modal -->
                                <div id="modal-update-{{ $announcement->id }}" class="fixed inset-0 z-[100] hidden text-left whitespace-normal">
                                    <div class="absolute inset-0 bg-ink/50 backdrop-blur-sm transition-opacity" onclick="closeModal('modal-update-{{ $announcement->id }}')"></div>
                                    <div class="flex items-center justify-center min-h-screen p-4">
                                        <form method="POST" action="{{ route('hrd.announcements.update', $announcement) }}" class="relative bg-surface w-full max-w-lg rounded-2xl shadow-xl overflow-hidden flex flex-col max-h-[90vh]">
                                            @csrf
                                            @method('PATCH')
                                            <div class="p-6 border-b border-hairline flex items-center justify-between bg-canvas/50 shrink-0">
                                                <h3 class="text-lg font-bold text-ink">Update Pengumuman</h3>
                                                <button type="button" onclick="closeModal('modal-update-{{ $announcement->id }}')" class="p-2 text-muted hover:text-ink hover:bg-canvas rounded-lg transition-colors">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                                                </button>
                                            </div>
                                            
                                            <div class="p-6 space-y-6 overflow-y-auto">
                                                <div class="space-y-1.5">
                                                    <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Judul Pengumuman</label>
                                                    <input type="text" name="title" value="{{ $announcement->title }}" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                                                </div>

                                                <div class="space-y-1.5">
                                                    <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Isi Pengumuman</label>
                                                    <textarea name="content" rows="6" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink resize-none">{{ $announcement->content }}</textarea>
                                                </div>

                                                <div class="space-y-1.5">
                                                    <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Target Audiens</label>
                                                    <select name="audience" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                                                        <option value="all" @selected($announcement->audience === 'all')>Semua Pegawai</option>
                                                        <option value="employee" @selected($announcement->audience === 'employee')>Pegawai (Employee)</option>
                                                        <option value="hrd" @selected($announcement->audience === 'hrd')>HRD</option>
                                                        <option value="finance" @selected($announcement->audience === 'finance')>Keuangan (Finance)</option>
                                                    </select>
                                                </div>

                                                <input type="hidden" name="published_at" value="{{ optional($announcement->published_at ?? now())->format('Y-m-d H:i:s') }}">
                                                <input type="hidden" name="expires_at" value="{{ optional($announcement->expires_at)->format('Y-m-d H:i:s') }}">
                                                
                                                <label class="flex items-start gap-3 cursor-pointer group mt-2">
                                                    <div class="relative flex items-start mt-0.5">
                                                        <input type="checkbox" name="is_active" value="1" @checked($announcement->is_active) class="peer sr-only">
                                                        <div class="w-5 h-5 rounded border border-hairline bg-surface peer-checked:bg-brand-600 peer-checked:border-brand-600 transition-colors"></div>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 opacity-0 peer-checked:opacity-100 transition-opacity"><path d="M20 6 9 17l-5-5"/></svg>
                                                    </div>
                                                    <div>
                                                        <div class="text-sm font-bold text-ink group-hover:text-brand-600 transition-colors">Aktifkan Pengumuman</div>
                                                        <div class="text-xs text-muted mt-0.5">Pengumuman akan tayang jika dicentang.</div>
                                                    </div>
                                                </label>
                                            </div>
                                            
                                            <div class="p-6 border-t border-hairline bg-canvas shrink-0 flex justify-end gap-3">
                                                <button type="button" onclick="closeModal('modal-update-{{ $announcement->id }}')" class="px-4 py-2.5 text-sm font-semibold text-muted hover:text-ink transition-colors">Batal</button>
                                                <button type="submit" class="px-4 py-2.5 text-sm font-bold bg-brand-600 text-white rounded-xl hover:bg-brand-700 shadow-sm transition-colors">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <!-- Delete Modal -->
                                <div id="modal-delete-{{ $announcement->id }}" class="fixed inset-0 z-[100] hidden text-center whitespace-normal">
                                    <div class="absolute inset-0 bg-ink/50 backdrop-blur-sm transition-opacity" onclick="closeModal('modal-delete-{{ $announcement->id }}')"></div>
                                    <div class="flex items-center justify-center min-h-screen p-4">
                                        <div class="relative bg-surface w-full max-w-sm rounded-2xl shadow-xl overflow-hidden">
                                            <div class="p-6 space-y-4">
                                                <div class="w-16 h-16 bg-red-50 text-danger rounded-full flex items-center justify-center mx-auto mb-4">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                                                </div>
                                                <h3 class="text-xl font-bold text-ink">Nonaktifkan Pengumuman?</h3>
                                                <p class="text-sm text-muted">Tindakan ini akan menonaktifkan pengumuman <strong>{{ Str::limit($announcement->title, 30) }}</strong> secara permanen.</p>
                                            </div>
                                            <div class="p-4 border-t border-hairline bg-canvas flex justify-end gap-3">
                                                <button onclick="closeModal('modal-delete-{{ $announcement->id }}')" class="px-4 py-2 text-sm font-semibold text-muted hover:text-ink transition-colors">Batal</button>
                                                <form method="POST" action="{{ route('hrd.announcements.destroy', $announcement) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-4 py-2 text-sm font-bold bg-danger text-white rounded-xl hover:bg-red-600 transition-colors shadow-sm">Ya, Nonaktifkan</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 px-6 text-center">
                                <div class="w-16 h-16 bg-canvas rounded-2xl flex items-center justify-center mx-auto mb-4 text-muted">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                                </div>
                                <h3 class="text-base font-bold text-ink mb-1">Belum ada pengumuman</h3>
                                <p class="text-sm text-muted">Data pengumuman tidak ditemukan atau belum ditambahkan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-hairline flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-muted bg-surface shrink-0">
            <div class="flex items-center gap-3">
                <span>Menampilkan <span class="font-bold text-ink">{{ $announcements->firstItem() ?? 0 }}-{{ $announcements->lastItem() ?? 0 }}</span> dari <span class="font-bold text-ink">{{ $announcements->total() }}</span></span>
                
                <div class="flex items-center gap-2 border-l border-hairline pl-3">
                    <span>Tampilkan:</span>
                    <select onchange="updatePerPage(this.value)" class="bg-canvas border border-hairline rounded-lg px-2 py-1.5 text-xs font-bold text-ink focus:ring-2 focus:ring-brand-500 outline-none cursor-pointer hover:bg-surface transition-colors">
                        <option value="10" @selected(request('per_page', 10) == 10)>10</option>
                        <option value="25" @selected(request('per_page') == 25)>25</option>
                        <option value="50" @selected(request('per_page') == 50)>50</option>
                        <option value="100" @selected(request('per_page') == 100)>100</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center gap-1">
                @if ($announcements->onFirstPage())
                    <span class="w-8 h-8 rounded-lg flex items-center justify-center text-muted opacity-50 cursor-not-allowed">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                    </span>
                @else
                    <a href="{{ $announcements->previousPageUrl() }}&per_page={{ request('per_page', 10) }}" class="w-8 h-8 rounded-lg flex items-center justify-center text-ink hover:bg-canvas transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                    </a>
                @endif

                <span class="px-3 font-semibold text-ink">{{ $announcements->currentPage() }} / {{ max(1, $announcements->lastPage()) }}</span>

                @if ($announcements->hasMorePages())
                    <a href="{{ $announcements->nextPageUrl() }}&per_page={{ request('per_page', 10) }}" class="w-8 h-8 rounded-lg flex items-center justify-center text-ink hover:bg-canvas transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                    </a>
                @else
                    <span class="w-8 h-8 rounded-lg flex items-center justify-center text-muted opacity-50 cursor-not-allowed">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                    </span>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal Buat Pengumuman -->
    <div id="modal-buat-pengumuman" class="fixed inset-0 z-[100] hidden">
        <div class="absolute inset-0 bg-ink/50 backdrop-blur-sm transition-opacity" onclick="closeModal('modal-buat-pengumuman')"></div>
        <div class="flex items-center justify-center min-h-screen p-4">
            <form method="POST" action="{{ route('hrd.announcements.store') }}" class="relative bg-surface w-full max-w-lg rounded-2xl shadow-xl overflow-hidden flex flex-col max-h-[90vh]">
                @csrf
                <div class="p-6 border-b border-hairline flex items-center justify-between bg-canvas/50 shrink-0">
                    <div>
                        <h2 class="text-xl font-bold text-ink mb-1">Buat Pengumuman</h2>
                        <p class="text-[13px] text-muted">Sebarkan informasi penting ke audiens target.</p>
                    </div>
                    <button type="button" onclick="closeModal('modal-buat-pengumuman')" class="text-muted hover:text-ink p-2 rounded-lg hover:bg-canvas transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                    </button>
                </div>
                
                <div class="p-6 space-y-6 overflow-y-auto">
                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Judul Pengumuman</label>
                        <input type="text" name="title" placeholder="Masukkan judul..." class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink placeholder-muted" required>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Isi Pengumuman</label>
                        <textarea name="content" placeholder="Tuliskan pesan Anda di sini..." rows="6" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink placeholder-muted resize-none" required></textarea>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Target Audiens</label>
                        <select name="audience" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink" required>
                            <option value="all" selected>Semua Pegawai</option>
                            <option value="employee">Pegawai (Employee)</option>
                            <option value="hrd">HRD</option>
                            <option value="finance">Keuangan (Finance)</option>
                        </select>
                    </div>
                    
                    <input type="hidden" name="published_at" value="{{ now()->toDateTimeString() }}">
                    
                    <label class="flex items-start gap-3 cursor-pointer group mt-2">
                        <div class="relative flex items-start mt-0.5">
                            <input type="checkbox" name="is_active" value="1" checked class="peer sr-only">
                            <div class="w-5 h-5 rounded border border-hairline bg-surface peer-checked:bg-brand-600 peer-checked:border-brand-600 transition-colors"></div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 opacity-0 peer-checked:opacity-100 transition-opacity"><path d="M20 6 9 17l-5-5"/></svg>
                        </div>
                        <div>
                            <div class="text-sm font-bold text-ink group-hover:text-brand-600 transition-colors">Tayangkan Segera</div>
                            <div class="text-xs text-muted mt-0.5">Pengumuman akan langsung bisa dilihat audiens.</div>
                        </div>
                    </label>
                </div>
                
                <div class="p-6 border-t border-hairline bg-canvas shrink-0 flex justify-end gap-3">
                    <button type="button" onclick="closeModal('modal-buat-pengumuman')" class="px-4 py-2.5 text-sm font-semibold text-muted hover:text-ink transition-colors">Batal</button>
                    <button type="submit" class="px-4 py-2.5 text-sm font-bold bg-brand-600 text-white rounded-xl hover:bg-brand-700 shadow-sm transition-colors flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2 11 13"/><path d="M22 2 15 22 11 13 2 9 22 2z"/></svg>
                        Terbitkan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openModal(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }
    }
    
    function updatePerPage(value) {
        const url = new URL(window.location.href);
        url.searchParams.set('per_page', value);
        url.searchParams.set('page', 1);
        window.location.href = url.toString();
    }
</script>
@endsection
