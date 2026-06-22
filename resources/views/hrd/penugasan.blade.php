@extends('layouts.app')

@section('title', 'Penugasan - SKN Superapp')

@section('content')
<div class="flex flex-col h-full gap-4 md:gap-6 pb-10">
    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-ink mb-1">Penugasan</h1>
                <p class="text-muted">Buat & pantau tugas untuk pegawai/departemen.</p>
            </div>
            <div>
                <button type="button" onclick="openModal('modal-buat-penugasan')" class="flex items-center gap-2 bg-brand-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-brand-700 transition-colors shadow-sm w-full sm:w-auto justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Buat Penugasan
                </button>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex items-center gap-4 overflow-hidden">
                <div class="w-12 h-12 bg-blue-50 text-brand-600 rounded-xl flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="M8 14h.01"/><path d="M12 14h.01"/><path d="M16 14h.01"/><path d="M8 18h.01"/><path d="M12 18h.01"/><path d="M16 18h.01"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1 truncate">Aktif</div>
                    <div class="text-3xl font-bold text-ink num truncate">{{ number_format($stats['active'] ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>
            
            <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex items-center gap-4 overflow-hidden">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-500 rounded-xl flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1 truncate">Selesai</div>
                    <div class="text-3xl font-bold text-ink num truncate">{{ number_format($stats['completed'] ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>

            <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex items-center gap-4 overflow-hidden">
                <div class="w-12 h-12 bg-danger/10 text-danger rounded-xl flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y2="16"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1 truncate">Terlambat</div>
                    <div class="text-3xl font-bold text-danger num truncate">{{ number_format($stats['overdue'] ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <form method="GET" action="{{ route('hrd.assignments.page') }}" class="flex flex-col xl:flex-row xl:items-center justify-between gap-3 mb-6 bg-surface p-3 sm:p-2 rounded-2xl border border-hairline shadow-sm">
            <div class="flex flex-col sm:flex-row flex-1 gap-3 w-full flex-wrap xl:flex-nowrap">
                <div class="relative w-full sm:w-[220px] shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari penugasan..." class="w-full bg-canvas sm:bg-transparent rounded-xl sm:rounded-none border-none py-2 pl-9 pr-3 text-sm focus:ring-0 outline-none text-ink placeholder-muted">
                </div>
                
                <div class="relative border-t sm:border-t-0 sm:border-l border-hairline pt-2 sm:pt-0 sm:pl-3 w-full sm:w-auto flex-1 xl:flex-none">
                    <select name="penerima" class="appearance-none bg-transparent py-2 pl-3 pr-8 text-sm focus:ring-0 outline-none text-ink font-semibold cursor-pointer w-full sm:w-auto">
                        <option value="">Penerima</option>
                        <optgroup label="Pegawai">
                            @foreach ($employees as $employee)
                                <option value="emp_{{ $employee->id }}" @selected(request('penerima') == "emp_{$employee->id}")>{{ $employee->name }}</option>
                            @endforeach
                        </optgroup>
                        <optgroup label="Departemen">
                            @foreach ($departments as $dept)
                                <option value="dep_{{ $dept->id }}" @selected(request('penerima') == "dep_{$dept->id}")>{{ $dept->name }}</option>
                            @endforeach
                        </optgroup>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted pointer-events-none sm:top-1/2 sm:-translate-y-1/2"><path d="m6 9 6 6 6-6"/></svg>
                </div>

                <div class="relative border-t sm:border-t-0 sm:border-l border-hairline pt-2 sm:pt-0 sm:pl-3 w-full sm:w-auto flex-1 xl:flex-none">
                    <select name="status" class="appearance-none bg-transparent py-2 pl-3 pr-8 text-sm focus:ring-0 outline-none text-ink font-semibold cursor-pointer w-full sm:w-auto">
                        <option value="">Status</option>
                        <option value="draft" @selected(request('status') == 'draft')>Draft</option>
                        <option value="published" @selected(request('status') == 'published')>Published</option>
                        <option value="completed" @selected(request('status') == 'completed')>Selesai</option>
                        <option value="cancelled" @selected(request('status') == 'cancelled')>Batal</option>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted pointer-events-none sm:top-1/2 sm:-translate-y-1/2"><path d="m6 9 6 6 6-6"/></svg>
                </div>

                <div class="relative border-t sm:border-t-0 sm:border-l border-hairline pt-2 sm:pt-0 sm:pl-3 w-full sm:w-auto flex-1 xl:flex-none">
                    <select name="prioritas" class="appearance-none bg-transparent py-2 pl-3 pr-8 text-sm focus:ring-0 outline-none text-ink font-semibold cursor-pointer w-full sm:w-auto">
                        <option value="">Prioritas</option>
                        <option value="general" @selected(request('prioritas') == 'general')>Umum</option>
                        <option value="field_duty" @selected(request('prioritas') == 'field_duty')>Tugas Luar</option>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted pointer-events-none sm:top-1/2 sm:-translate-y-1/2"><path d="m6 9 6 6 6-6"/></svg>
                </div>

                <div class="relative border-t sm:border-t-0 sm:border-l border-hairline pt-2 sm:pt-0 sm:pl-3 w-full sm:w-auto shrink-0 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                    <input type="date" name="date" value="{{ request('date') }}" class="appearance-none bg-canvas sm:bg-transparent py-2 pl-9 pr-3 text-sm focus:ring-0 outline-none text-ink font-semibold w-full sm:w-auto border border-hairline sm:border-none rounded-xl sm:rounded-none mt-2 sm:mt-0">
                </div>
                
                <div class="pt-2 sm:pt-0 sm:pl-3 border-t sm:border-t-0 sm:border-l border-hairline flex items-center gap-2 xl:ml-auto">
                    <a href="{{ route('hrd.assignments.page') }}" class="text-sm font-semibold text-muted hover:text-ink transition-colors w-full sm:w-auto text-center py-2 sm:py-0 px-3">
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
                            <th class="py-4 px-6">Tugas</th>
                            <th class="py-4 px-6">Ditugaskan ke</th>
                            <th class="py-4 px-6">Prioritas</th>
                            <th class="py-4 px-6">Tenggat</th>
                            <th class="py-4 px-6">Status</th>
                            <th class="py-4 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-hairline">
                        @forelse ($assignments as $assignment)
                            @php
                                $target = $assignment->employee?->name ?? $assignment->department?->name ?? 'Semua';
                                $isOverdue = $assignment->status === 'published' && $assignment->end_date && $assignment->end_date->isPast();
                            @endphp
                            <tr class="hover:bg-canvas transition-colors">
                                <td class="py-4 px-6 w-1/3">
                                    <div class="font-bold text-ink">{{ $assignment->title }}</div>
                                    <div class="text-xs text-muted mt-0.5">{{ $assignment->description ?: '-' }}</div>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold tracking-widest bg-brand-50 text-brand-600">
                                        {{ $target }}
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-widest bg-amber-50 text-amber-600">
                                        {{ $assignment->type === 'field_duty' ? 'Tugas Luar' : 'Umum' }}
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="{{ $isOverdue ? 'text-danger' : 'text-ink' }} font-semibold">{{ optional($assignment->end_date ?? $assignment->start_date)->format('d M') }}</div>
                                    <div class="text-muted text-xs mt-0.5">{{ optional($assignment->end_date ?? $assignment->start_date)->format('Y') }}</div>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-widest {{ $isOverdue ? 'bg-danger/10 text-danger' : 'bg-brand-50 text-brand-600' }}">
                                        {{ $isOverdue ? 'Terlambat' : $assignment->status }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <div x-data="{ open: false }" @click.away="open = false" class="relative inline-block text-left">
                                        <button @click="open = !open" class="p-2 text-muted hover:text-ink hover:bg-canvas rounded-lg transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"/><circle cx="12" cy="5" r="1"/><circle cx="12" cy="19" r="1"/></svg>
                                        </button>
                                        
                                        <div x-show="open" style="display: none;" class="absolute right-0 mt-2 w-48 bg-surface rounded-xl shadow-lg border border-hairline py-1 z-50">
                                            <button onclick="openModal('modal-detail-{{ $assignment->id }}')" class="w-full text-left px-4 py-2 text-sm font-medium text-ink hover:bg-canvas transition-colors">Lihat Detail</button>
                                            <button onclick="openModal('modal-update-{{ $assignment->id }}')" class="w-full text-left px-4 py-2 text-sm font-medium text-ink hover:bg-canvas transition-colors">Update Status</button>
                                            <button onclick="openModal('modal-delete-{{ $assignment->id }}')" class="w-full text-left px-4 py-2 text-sm font-medium text-danger hover:bg-red-50 transition-colors">Batalkan</button>
                                        </div>
                                    </div>
                                    
                                    <!-- Modal Detail -->
                                    <div id="modal-detail-{{ $assignment->id }}" class="fixed inset-0 z-[100] hidden text-left">
                                        <div class="absolute inset-0 bg-ink/50 backdrop-blur-sm transition-opacity" onclick="closeModal('modal-detail-{{ $assignment->id }}')"></div>
                                        <div class="flex items-center justify-center min-h-screen p-4">
                                            <div class="relative bg-surface w-full max-w-lg rounded-2xl shadow-xl overflow-hidden">
                                                <div class="p-6 border-b border-hairline flex items-center justify-between bg-canvas/50">
                                                    <h3 class="text-lg font-bold text-ink">Detail Penugasan</h3>
                                                    <button onclick="closeModal('modal-detail-{{ $assignment->id }}')" class="p-2 text-muted hover:text-ink hover:bg-canvas rounded-lg transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                                                    </button>
                                                </div>
                                                <div class="p-6 space-y-6">
                                                    <div>
                                                        <div class="text-[11px] font-bold text-muted uppercase tracking-widest mb-1">Judul Tugas</div>
                                                        <div class="text-ink font-semibold">{{ $assignment->title }}</div>
                                                    </div>
                                                    <div>
                                                        <div class="text-[11px] font-bold text-muted uppercase tracking-widest mb-1">Penerima</div>
                                                        <div class="text-ink font-semibold">{{ $target }}</div>
                                                    </div>
                                                    <div class="grid grid-cols-2 gap-4">
                                                        <div>
                                                            <div class="text-[11px] font-bold text-muted uppercase tracking-widest mb-1">Tanggal Mulai</div>
                                                            <div class="text-ink font-semibold num">{{ optional($assignment->start_date)->format('d M Y') ?? '-' }}</div>
                                                        </div>
                                                        <div>
                                                            <div class="text-[11px] font-bold text-muted uppercase tracking-widest mb-1">Tenggat Waktu</div>
                                                            <div class="text-ink font-semibold num">{{ optional($assignment->end_date)->format('d M Y') ?? '-' }}</div>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <div class="text-[11px] font-bold text-muted uppercase tracking-widest mb-1">Status</div>
                                                        <div class="text-ink font-semibold uppercase">{{ $assignment->status }}</div>
                                                    </div>
                                                    <div>
                                                        <div class="text-[11px] font-bold text-muted uppercase tracking-widest mb-1">Deskripsi</div>
                                                        <div class="text-ink text-sm bg-canvas p-4 rounded-xl border border-hairline whitespace-pre-wrap">{{ $assignment->description ?: 'Tidak ada deskripsi.' }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal Update -->
                                    <div id="modal-update-{{ $assignment->id }}" class="fixed inset-0 z-[100] hidden text-left">
                                        <div class="absolute inset-0 bg-ink/50 backdrop-blur-sm transition-opacity" onclick="closeModal('modal-update-{{ $assignment->id }}')"></div>
                                        <div class="flex items-center justify-center min-h-screen p-4">
                                            <div class="relative bg-surface w-full max-w-sm rounded-2xl shadow-xl overflow-hidden">
                                                <div class="p-6 border-b border-hairline flex items-center justify-between bg-canvas/50">
                                                    <h3 class="text-lg font-bold text-ink">Update Status</h3>
                                                    <button onclick="closeModal('modal-update-{{ $assignment->id }}')" class="p-2 text-muted hover:text-ink hover:bg-canvas rounded-lg transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                                                    </button>
                                                </div>
                                                <form method="POST" action="{{ route('hrd.assignments.update', $assignment) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="employee_id" value="{{ $assignment->employee_id }}">
                                                    <input type="hidden" name="department_id" value="{{ $assignment->department_id }}">
                                                    <input type="hidden" name="title" value="{{ $assignment->title }}">
                                                    <input type="hidden" name="description" value="{{ $assignment->description }}">
                                                    <input type="hidden" name="type" value="{{ $assignment->type }}">
                                                    <input type="hidden" name="start_date" value="{{ optional($assignment->start_date)->format('Y-m-d') }}">
                                                    <input type="hidden" name="end_date" value="{{ optional($assignment->end_date)->format('Y-m-d') }}">
                                                    
                                                    <div class="p-6">
                                                        <label class="text-[11px] font-bold text-muted uppercase tracking-widest mb-2 block">Pilih Status Baru</label>
                                                        <select name="status" class="w-full bg-canvas border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                                                            @foreach (['draft' => 'Draft', 'published' => 'Published', 'completed' => 'Selesai', 'cancelled' => 'Batal'] as $value => $label)
                                                                <option value="{{ $value }}" @selected($assignment->status === $value)>{{ $label }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="p-4 border-t border-hairline bg-canvas flex justify-end gap-3">
                                                        <button type="button" onclick="closeModal('modal-update-{{ $assignment->id }}')" class="px-4 py-2 text-sm font-semibold text-muted hover:text-ink transition-colors">Batal</button>
                                                        <button type="submit" class="px-4 py-2 text-sm font-bold bg-brand-600 text-white rounded-xl hover:bg-brand-700 transition-colors shadow-sm">Simpan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal Delete -->
                                    <div id="modal-delete-{{ $assignment->id }}" class="fixed inset-0 z-[100] hidden text-center">
                                        <div class="absolute inset-0 bg-ink/50 backdrop-blur-sm transition-opacity" onclick="closeModal('modal-delete-{{ $assignment->id }}')"></div>
                                        <div class="flex items-center justify-center min-h-screen p-4">
                                            <div class="relative bg-surface w-full max-w-sm rounded-2xl shadow-xl overflow-hidden">
                                                <div class="p-6 space-y-4">
                                                    <div class="w-16 h-16 bg-red-50 text-danger rounded-full flex items-center justify-center mx-auto mb-4">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                                                    </div>
                                                    <h3 class="text-xl font-bold text-ink">Batalkan Penugasan?</h3>
                                                    <p class="text-sm text-muted">Tindakan ini akan membatalkan (menghapus) tugas <strong>{{ $assignment->title }}</strong> secara permanen.</p>
                                                </div>
                                                <div class="p-4 border-t border-hairline bg-canvas flex justify-end gap-3">
                                                    <button onclick="closeModal('modal-delete-{{ $assignment->id }}')" class="px-4 py-2 text-sm font-semibold text-muted hover:text-ink transition-colors">Kembali</button>
                                                    <form method="POST" action="{{ route('hrd.assignments.destroy', $assignment) }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="px-4 py-2 text-sm font-bold bg-danger text-white rounded-xl hover:bg-red-600 transition-colors shadow-sm">Ya, Batalkan</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 px-6 text-center text-muted">Belum ada penugasan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-hairline flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-muted bg-surface">
                <div class="flex items-center gap-3">
                    <span>Menampilkan <span class="font-bold text-ink">{{ $assignments->firstItem() ?? 0 }}-{{ $assignments->lastItem() ?? 0 }}</span> dari <span class="font-bold text-ink">{{ $assignments->total() }}</span></span>
                    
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
                    @if ($assignments->onFirstPage())
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center text-muted opacity-50 cursor-not-allowed">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                        </span>
                    @else
                        <a href="{{ $assignments->previousPageUrl() }}&per_page={{ request('per_page', 10) }}" class="w-8 h-8 rounded-lg flex items-center justify-center text-ink hover:bg-canvas transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                        </a>
                    @endif

                    <span class="px-3 font-semibold text-ink">{{ $assignments->currentPage() }} / {{ max(1, $assignments->lastPage()) }}</span>

                    @if ($assignments->hasMorePages())
                        <a href="{{ $assignments->nextPageUrl() }}&per_page={{ request('per_page', 10) }}" class="w-8 h-8 rounded-lg flex items-center justify-center text-ink hover:bg-canvas transition-colors">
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
    </div>

    <!-- Modal Buat Penugasan -->
    <div id="modal-buat-penugasan" class="fixed inset-0 z-[100] hidden">
        <div class="absolute inset-0 bg-ink/50 backdrop-blur-sm transition-opacity" onclick="closeModal('modal-buat-penugasan')"></div>
        <div class="flex items-center justify-center min-h-screen p-4">
            <form method="POST" action="{{ route('hrd.assignments.store') }}" class="relative bg-surface w-full max-w-lg rounded-2xl shadow-xl overflow-hidden flex flex-col max-h-[90vh]">
                @csrf
                <div class="p-6 border-b border-hairline flex items-center justify-between bg-canvas/50 shrink-0">
                    <div>
                        <h2 class="text-xl font-bold text-ink mb-1">Buat Penugasan</h2>
                        <p class="text-[13px] text-muted">Isi detail penugasan baru di bawah ini.</p>
                    </div>
                    <button type="button" onclick="closeModal('modal-buat-penugasan')" class="text-muted hover:text-ink p-2 rounded-lg hover:bg-canvas transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                    </button>
                </div>
                
                <div class="p-6 space-y-6 overflow-y-auto">
                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Judul Tugas</label>
                        <input type="text" name="title" placeholder="Masukkan judul tugas..." class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink placeholder-muted" required>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Deskripsi</label>
                        <textarea name="description" placeholder="Jelaskan detail tugas di sini..." rows="4" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink placeholder-muted resize-none"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Tanggal Mulai</label>
                            <input type="date" name="start_date" value="{{ now()->toDateString() }}" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink" required>
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Tanggal Selesai</label>
                            <input type="date" name="end_date" value="{{ now()->addDay()->toDateString() }}" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink" required>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Pilih Penerima (Pilih Salah Satu)</label>
                        <select name="employee_id" class="w-full bg-canvas border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink mb-2">
                            <option value="">Semua Pegawai / Pilih Pegawai Tertentu...</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                            @endforeach
                        </select>
                        <select name="department_id" class="w-full bg-canvas border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                            <option value="">Atau Pilih Departemen...</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}">{{ $department->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Tipe Tugas</label>
                            <select name="type" class="w-full bg-canvas border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink" required>
                                <option value="general">Umum</option>
                                <option value="field_duty">Tugas Luar</option>
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Status Awal</label>
                            <select name="status" class="w-full bg-canvas border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink" required>
                                <option value="draft">Draft</option>
                                <option value="published" selected>Published</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="p-6 border-t border-hairline bg-canvas shrink-0 flex justify-end gap-3">
                    <button type="button" onclick="closeModal('modal-buat-penugasan')" class="px-4 py-2.5 text-sm font-semibold text-muted hover:text-ink transition-colors">Batal</button>
                    <button type="submit" class="px-4 py-2.5 text-sm font-bold bg-brand-600 text-white rounded-xl hover:bg-brand-700 shadow-sm transition-colors">Simpan Penugasan</button>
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
            document.body.style.overflow = 'auto';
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
