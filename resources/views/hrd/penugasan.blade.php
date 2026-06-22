@extends('layouts.app')

@section('title', 'Penugasan - SKN Superapp')

@section('content')
<div class="flex flex-col xl:flex-row h-full gap-4 md:gap-6">
    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-ink mb-1">Penugasan</h1>
                <p class="text-muted">Buat & pantau tugas untuk pegawai/departemen.</p>
            </div>
            <div>
                <button type="button" onclick="const p = document.getElementById('panelBuatPenugasan'); p.classList.remove('hidden'); p.classList.add('flex');" class="flex items-center gap-2 bg-brand-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-brand-700 transition-colors shadow-sm w-full sm:w-auto justify-center">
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
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3 mb-6 bg-surface p-3 sm:p-2 rounded-2xl border border-hairline shadow-sm">
            <div class="flex flex-col sm:flex-row flex-1 gap-3 w-full flex-wrap xl:flex-nowrap">
                <div class="relative w-full sm:w-[220px] shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" placeholder="Cari penugasan..." class="w-full bg-canvas sm:bg-transparent rounded-xl sm:rounded-none border-none py-2 pl-9 pr-3 text-sm focus:ring-0 outline-none text-ink placeholder-muted">
                </div>
                
                <div class="relative border-t sm:border-t-0 sm:border-l border-hairline pt-2 sm:pt-0 sm:pl-3 w-full sm:w-auto flex-1 xl:flex-none">
                    <select class="appearance-none bg-transparent py-2 pl-3 pr-8 text-sm focus:ring-0 outline-none text-ink font-semibold cursor-pointer w-full sm:w-auto">
                        <option value="">Penerima</option>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted pointer-events-none sm:top-1/2 sm:-translate-y-1/2"><path d="m6 9 6 6 6-6"/></svg>
                </div>

                <div class="relative border-t sm:border-t-0 sm:border-l border-hairline pt-2 sm:pt-0 sm:pl-3 w-full sm:w-auto flex-1 xl:flex-none">
                    <select class="appearance-none bg-transparent py-2 pl-3 pr-8 text-sm focus:ring-0 outline-none text-ink font-semibold cursor-pointer w-full sm:w-auto">
                        <option value="">Status</option>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted pointer-events-none sm:top-1/2 sm:-translate-y-1/2"><path d="m6 9 6 6 6-6"/></svg>
                </div>

                <div class="relative border-t sm:border-t-0 sm:border-l border-hairline pt-2 sm:pt-0 sm:pl-3 w-full sm:w-auto flex-1 xl:flex-none">
                    <select class="appearance-none bg-transparent py-2 pl-3 pr-8 text-sm focus:ring-0 outline-none text-ink font-semibold cursor-pointer w-full sm:w-auto">
                        <option value="">Prioritas</option>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted pointer-events-none sm:top-1/2 sm:-translate-y-1/2"><path d="m6 9 6 6 6-6"/></svg>
                </div>

                <div class="relative border-t sm:border-t-0 sm:border-l border-hairline pt-2 sm:pt-0 sm:pl-3 w-full sm:w-auto shrink-0 flex items-center">
                    <button class="flex items-center gap-2 text-sm text-muted font-medium hover:text-ink transition-colors w-full sm:w-auto py-2 sm:py-0 px-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                        Pilih Tanggal
                    </button>
                </div>
            </div>
            <div class="pt-2 xl:pt-0 border-t xl:border-t-0 border-hairline w-full xl:w-auto text-center xl:text-left">
                <button class="text-sm font-semibold text-brand-600 hover:text-brand-700 transition-colors px-3 py-2 xl:py-0">
                    Reset
                </button>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-surface border border-hairline rounded-2xl flex-1 overflow-hidden flex flex-col shadow-sm">
            <div class="overflow-x-auto flex-1">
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
                                <td class="py-4 px-6">
                                    <div class="flex flex-col items-end gap-2">
                                        <form method="POST" action="{{ route('hrd.assignments.update', $assignment) }}" class="flex items-center justify-end gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="employee_id" value="{{ $assignment->employee_id }}">
                                            <input type="hidden" name="department_id" value="{{ $assignment->department_id }}">
                                            <input type="hidden" name="title" value="{{ $assignment->title }}">
                                            <input type="hidden" name="description" value="{{ $assignment->description }}">
                                            <input type="hidden" name="type" value="{{ $assignment->type }}">
                                            <input type="hidden" name="start_date" value="{{ optional($assignment->start_date)->format('Y-m-d') }}">
                                            <input type="hidden" name="end_date" value="{{ optional($assignment->end_date)->format('Y-m-d') }}">
                                            <select name="status" class="bg-canvas border border-hairline rounded-lg px-2 py-1 text-xs font-semibold text-ink">
                                                @foreach (['draft' => 'Draft', 'published' => 'Published', 'completed' => 'Selesai', 'cancelled' => 'Batal'] as $value => $label)
                                                    <option value="{{ $value }}" @selected($assignment->status === $value)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <button class="px-3 py-1.5 bg-brand-50 text-brand-600 text-xs font-bold rounded-lg hover:bg-brand-100">Update</button>
                                        </form>
                                        <form method="POST" action="{{ route('hrd.assignments.destroy', $assignment) }}" onsubmit="return confirm('Batalkan penugasan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="px-3 py-1.5 bg-red-50 text-danger text-xs font-bold rounded-lg hover:bg-red-100">Batalkan</button>
                                        </form>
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
            
            <div class="p-4 border-t border-hairline flex flex-col sm:flex-row items-center justify-between text-sm text-muted bg-surface gap-3 sm:gap-0">
                <span>Menampilkan {{ $assignments->firstItem() ?? 0 }}-{{ $assignments->lastItem() ?? 0 }} dari {{ $assignments->total() }}</span>
                <div class="flex items-center gap-2">
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-canvas disabled:opacity-50" disabled>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                    </button>
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center bg-brand-600 text-white font-semibold shadow-sm">1</button>
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-canvas">2</button>
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-canvas">3</button>
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-canvas">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Drawer Panel (Buat Penugasan) -->
    <form id="panelBuatPenugasan" method="POST" action="{{ route('hrd.assignments.store') }}" class="hidden w-full xl:w-[420px] shrink-0 bg-surface border border-hairline rounded-2xl shadow-sm flex-col h-auto xl:h-full overflow-hidden">
        @csrf
        <!-- Panel Header -->
        <div class="p-6 border-b border-hairline flex items-start justify-between bg-surface z-10 shrink-0">
            <div>
                <h2 class="text-xl font-bold text-ink mb-1">Buat Penugasan</h2>
                <p class="text-[13px] text-muted leading-relaxed">Isi detail penugasan baru di bawah ini.</p>
            </div>
            <button type="button" onclick="const p = document.getElementById('panelBuatPenugasan'); p.classList.add('hidden'); p.classList.remove('flex');" class="text-muted hover:text-ink p-1 -mr-2 transition-colors rounded-lg hover:bg-canvas">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>

        <!-- Panel Content -->
        <div class="flex-1 overflow-y-auto p-6 space-y-6 bg-surface">
            
            <div class="space-y-1.5">
                <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Judul Tugas</label>
                <input type="text" name="title" placeholder="Masukkan judul tugas..." class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink placeholder-muted">
            </div>

            <div class="space-y-1.5">
                <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Deskripsi</label>
                <textarea name="description" placeholder="Jelaskan detail tugas di sini..." rows="4" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink placeholder-muted resize-none"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ now()->toDateString() }}" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                </div>
                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Tanggal Selesai</label>
                    <input type="date" name="end_date" value="{{ now()->addDay()->toDateString() }}" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                </div>
            </div>

            <div class="space-y-1.5">
                <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Target Penugasan</label>
                <div class="flex bg-canvas p-1 rounded-xl">
                    <button type="button" class="flex-1 py-1.5 text-sm font-bold bg-surface text-brand-600 rounded-lg shadow-sm">
                        Pegawai
                    </button>
                    <button type="button" class="flex-1 py-1.5 text-sm font-medium text-muted hover:text-ink rounded-lg transition-colors">
                        Departemen
                    </button>
                </div>
            </div>

            <div class="space-y-3">
                <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Pilih Penerima</label>
                <select name="employee_id" class="w-full bg-canvas rounded-xl border-none py-2.5 px-3 text-sm focus:ring-0 outline-none text-ink">
                    <option value="">Semua pegawai / pilih dari daftar</option>
                    @foreach ($employees as $employee)
                        <option value="{{ $employee->id }}">{{ $employee->name }} - {{ $employee->department?->name ?? '-' }}</option>
                    @endforeach
                </select>
                
                <div class="relative">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" placeholder="Cari nama pegawai..." class="w-full bg-canvas rounded-xl border-none py-2.5 pl-9 pr-3 text-sm focus:ring-0 outline-none text-ink placeholder-muted">
                </div>

                <div class="space-y-1 max-h-[160px] overflow-y-auto pr-1">
                    @foreach ($employees as $employee)
                        <div class="flex items-center justify-between p-2 rounded-xl hover:bg-canvas transition-colors cursor-pointer group">
                            <div class="flex items-center gap-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($employee->name) }}&background=random" class="w-8 h-8 rounded-full object-cover" alt="{{ $employee->name }}">
                                <div>
                                    <div class="text-sm font-bold text-ink">{{ $employee->name }}</div>
                                    <div class="text-[11px] text-muted font-medium">{{ $employee->department?->name ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="space-y-1.5">
                <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Prioritas</label>
                <div class="flex bg-canvas p-1 rounded-xl">
                    <button type="button" class="flex-1 py-1.5 text-sm font-medium text-muted hover:text-ink rounded-lg transition-colors">
                        Tinggi
                    </button>
                    <button type="button" class="flex-1 py-1.5 text-sm font-bold bg-surface text-amber-500 rounded-lg shadow-sm">
                        Sedang
                    </button>
                    <button type="button" class="flex-1 py-1.5 text-sm font-medium text-muted hover:text-ink rounded-lg transition-colors">
                        Rendah
                    </button>
                </div>
            </div>

        </div>

        <!-- Panel Footer -->
        <div class="p-6 border-t border-hairline bg-surface flex items-center justify-end gap-3 shrink-0">
            <button type="button" onclick="const p = document.getElementById('panelBuatPenugasan'); p.classList.add('hidden'); p.classList.remove('flex');" class="px-6 py-2.5 rounded-xl text-sm font-bold text-ink bg-surface border border-hairline hover:bg-canvas transition-colors w-full sm:w-auto">
                Batal
            </button>
            <input type="hidden" name="type" value="general">
            <input type="hidden" name="status" value="published">
            <button type="submit" class="px-6 py-2.5 rounded-xl text-sm font-bold bg-brand-600 text-white hover:bg-brand-700 shadow-sm transition-colors w-full sm:w-auto">
                Simpan Penugasan
            </button>
        </div>
    </form>
</div>
@endsection

