@extends('layouts.app')

@section('title', 'Kelas Jabatan - SKN Superapp')

@section('content')
<div class="flex flex-col xl:flex-row h-full gap-4 md:gap-6">
    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-ink mb-1">Kelas Jabatan</h1>
                <p class="text-muted">Struktur jabatan HRD, rentang acuan gaji, dan tunjangan bawaan. Nominal payroll final dikelola Keuangan.</p>
            </div>
            <div>
                <button type="button" onclick="const p = document.getElementById('panelTambahKelas'); p.classList.toggle('hidden'); p.classList.toggle('flex');" class="flex items-center gap-2 bg-brand-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-brand-700 transition-colors shadow-sm w-full sm:w-auto justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Tambah Kelas
                </button>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex items-center gap-4 overflow-hidden">
                <div class="w-12 h-12 bg-blue-50 text-accent-500 rounded-xl flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1 truncate">Total Kelas</div>
                    <div class="text-3xl font-bold text-ink num truncate">{{ number_format($stats['total'] ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>
            
            <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex items-center gap-4 overflow-hidden">
                <div class="w-12 h-12 bg-blue-50 text-accent-500 rounded-xl flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1 truncate">Pegawai Terklasifikasi</div>
                    <div class="text-3xl font-bold text-ink num truncate">{{ number_format($stats['classified_employees'] ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>

            <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex items-center gap-4 overflow-hidden">
                <div class="w-12 h-12 bg-blue-50 text-accent-500 rounded-xl flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1 truncate">Rentang Acuan</div>
                    <div class="text-2xl lg:text-xl xl:text-2xl font-bold text-ink num truncate">Rp{{ number_format($stats['min_salary'] ?? 0, 0, ',', '.') }} - Rp{{ number_format($stats['max_salary'] ?? 0, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 bg-surface p-3 sm:p-2 rounded-2xl border border-hairline shadow-sm">
            <div class="relative w-full sm:w-[320px]">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" placeholder="Cari kelas jabatan..." class="w-full bg-canvas sm:bg-transparent rounded-xl sm:rounded-none border-none py-2 pl-9 pr-3 text-sm focus:ring-0 outline-none text-ink placeholder-muted">
            </div>
            
            <div class="flex items-center justify-end gap-2 w-full sm:w-auto pt-2 sm:pt-0 border-t sm:border-t-0 border-hairline px-1 sm:px-0 mt-1 sm:mt-0">
                <span class="text-xs text-muted font-medium">Urutkan:</span>
                <div class="relative">
                    <select class="appearance-none bg-transparent py-1.5 pl-2 pr-6 text-sm focus:ring-0 outline-none text-ink font-semibold cursor-pointer">
                        <option value="level_asc">Level Terendah</option>
                        <option value="level_desc">Level Tertinggi</option>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-1 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-surface border border-hairline rounded-2xl flex-1 overflow-hidden flex flex-col shadow-sm">
            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left border-collapse min-w-[700px]">
                    <thead class="bg-canvas sticky top-0 z-10 border-b border-hairline">
                        <tr class="text-[11px] font-bold text-muted uppercase tracking-widest">
                            <th class="py-4 px-6">Kelas Jabatan</th>
                            <th class="py-4 px-6">Rentang Acuan Gaji</th>
                            <th class="py-4 px-6">Tunjangan Bawaan</th>
                            <th class="py-4 px-6">Jumlah Pegawai</th>
                            <th class="py-4 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-hairline">
                        @forelse ($jobClasses as $jobClass)
                            <tr class="hover:bg-canvas transition-colors">
                                <td class="py-4 px-6">
                                    <div class="font-bold text-ink text-base">{{ $jobClass->name }}</div>
                                    <div class="text-[11px] text-muted font-medium mt-0.5">{{ $jobClass->code }}</div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="font-medium text-ink num">Rp{{ number_format($jobClass->min_salary, 0, ',', '.') }} -</div>
                                    <div class="font-medium text-ink num mt-0.5">Rp{{ number_format($jobClass->max_salary, 0, ',', '.') }}</div>
                                </td>
                                <td class="py-4 px-6 text-ink">
                                    Rp{{ number_format($jobClass->default_allowance, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-1.5 text-muted">
                                        <span class="font-semibold text-ink num">{{ number_format($jobClass->employees_count, 0, ',', '.') }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <button type="button" 
                                            data-jobclass="{{ json_encode($jobClass) }}" 
                                            data-url="{{ route('hrd.job-classes.update', $jobClass) }}"
                                            data-delete-url="{{ route('hrd.job-classes.destroy', $jobClass) }}"
                                            onclick="openEditModal(this)"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-muted hover:bg-canvas border border-transparent hover:border-hairline hover:shadow-sm transition-all focus:outline-none focus:ring-2 focus:ring-brand-500/50">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"/><circle cx="12" cy="5" r="1"/><circle cx="12" cy="19" r="1"/></svg>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 px-6 text-center text-muted">Belum ada kelas jabatan.</td>
                            </tr>
                        @endforelse
</tbody>
                </table>
            </div>
            
            <div class="p-4 border-t border-hairline flex flex-col sm:flex-row items-center justify-between text-sm text-muted bg-surface gap-3 sm:gap-0">
                <span>Menampilkan {{ $jobClasses->count() }} dari {{ $jobClasses->count() }} entri</span>
                <div class="flex items-center gap-2">
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-canvas disabled:opacity-50" disabled>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                    </button>
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center bg-brand-600 text-white font-semibold shadow-sm">1</button>
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-canvas disabled:opacity-50" disabled>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Job Class Modal -->
    <div id="modal-edit-jobclass" class="fixed inset-0 z-50 hidden items-center justify-center opacity-0 transition-opacity duration-300">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-ink/50 backdrop-blur-sm" onclick="closeEditModal()"></div>
        
        <!-- Modal Content -->
        <div class="relative bg-surface rounded-2xl shadow-xl w-full max-w-lg mx-4 flex flex-col max-h-[90vh] overflow-hidden transform scale-95 transition-transform duration-300" id="modal-edit-content">
            
            <!-- Header -->
            <div class="px-6 py-4 border-b border-hairline flex items-center justify-between bg-surface shrink-0">
                <h3 class="text-lg font-bold text-ink">Edit Kelas Jabatan</h3>
                <button type="button" onclick="closeEditModal()" class="text-muted hover:text-ink p-1 rounded-lg hover:bg-canvas transition-colors focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>

            <form id="form-edit-jobclass" method="POST" action="" class="flex-1 overflow-y-auto">
                @csrf
                @method('PATCH')
                <input type="hidden" name="is_active" value="1">
                
                <!-- Body -->
                <div class="p-6 space-y-6">
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Nama Kelas</label>
                                <input type="text" id="edit_name" name="name" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Level / Kode</label>
                                <div class="relative">
                                    <select id="edit_code" name="code" class="appearance-none w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                                        <option value="L1">Level 1 (Staff)</option>
                                        <option value="L2">Level 2</option>
                                        <option value="L3">Level 3</option>
                                        <option value="L4">Level 4</option>
                                        <option value="L5">Level 5</option>
                                    </select>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-4 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Deskripsi</label>
                            <textarea id="edit_description" name="description" rows="2" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink resize-none"></textarea>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Acuan Min (Rp)</label>
                            <input type="number" id="edit_min_salary" name="min_salary" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Acuan Maks (Rp)</label>
                            <input type="number" id="edit_max_salary" name="max_salary" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Acuan Tunjangan (Rp)</label>
                        <input type="number" id="edit_default_allowance" name="default_allowance" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                    </div>
                </div>
            </form>

            <!-- Footer -->
            <div class="p-4 border-t border-hairline bg-surface flex items-center justify-between shrink-0">
                <!-- Delete Form -->
                <form id="form-delete-jobclass" method="POST" action="" onsubmit="return confirm('Nonaktifkan kelas jabatan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-danger hover:bg-red-50 hover:text-red-700 transition-colors focus:outline-none flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                        Nonaktifkan
                    </button>
                </form>

                <div class="flex items-center gap-3">
                    <button type="button" onclick="closeEditModal()" class="px-6 py-2.5 rounded-xl text-sm font-semibold text-muted hover:text-ink hover:bg-canvas transition-colors focus:outline-none">
                        Batal
                    </button>
                    <button type="submit" form="form-edit-jobclass" class="px-6 py-2.5 rounded-xl text-sm font-semibold bg-brand-600 text-white hover:bg-brand-700 shadow-sm transition-colors focus:outline-none focus:ring-2 focus:ring-brand-500/50">
                        Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Drawer Panel (Tambah Kelas Jabatan) -->
    <form id="panelTambahKelas" method="POST" action="{{ route('hrd.job-classes.store') }}" class="hidden w-full xl:w-[420px] shrink-0 bg-surface border border-hairline rounded-2xl shadow-sm flex-col h-auto xl:h-full overflow-hidden">
        @csrf
        <!-- Panel Header -->
        <div class="p-6 border-b border-hairline flex items-start justify-between bg-surface z-10 shrink-0">
            <div>
                <h2 class="text-xl font-bold text-ink mb-1">Tambah Kelas Jabatan</h2>
                <p class="text-[13px] text-muted leading-relaxed">Lengkapi struktur jabatan. Angka di sini menjadi acuan, bukan slip/payroll final.</p>
            </div>
            <button type="button" onclick="const p = document.getElementById('panelTambahKelas'); p.classList.add('hidden'); p.classList.remove('flex');" class="text-muted hover:text-ink p-1 -mr-2 transition-colors rounded-lg hover:bg-canvas">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>

        <!-- Panel Content -->
        <div class="flex-1 overflow-y-auto p-6 space-y-8 bg-surface">
            
            <!-- Section 1: Identitas Kelas -->
            <section class="space-y-4">
                <div class="flex items-center gap-2 mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-accent-500"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y2="16"/></svg>
                    <h3 class="text-sm font-bold text-accent-500">Identitas Kelas</h3>
                </div>
                
                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Nama Kelas</label>
                    <input type="text" name="name" placeholder="Contoh: Senior Manager" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink placeholder-muted">
                </div>

                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Level / Kode</label>
                    <div class="relative">
                        <select name="code" class="appearance-none w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                            <option value="" disabled selected>Pilih Level</option>
                            <option value="L1">Level 1 (Staff)</option>
                            <option value="L2">Level 2</option>
                            <option value="L3">Level 3</option>
                            <option value="L4">Level 4</option>
                            <option value="L5">Level 5</option>
                        </select>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-4 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Deskripsi</label>
                    <textarea name="description" placeholder="Jelaskan peran dan kualifikasi umum untuk kelas ini..." rows="3" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink placeholder-muted resize-none"></textarea>
                </div>
            </section>

            <!-- Section 2: Rentang Acuan Gaji -->
            <section class="space-y-4">
                <div class="flex items-center gap-2 mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-accent-500"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                    <h3 class="text-sm font-bold text-accent-500">Rentang Acuan Gaji</h3>
                </div>
                
                <div class="bg-blue-50/50 border border-blue-100 rounded-xl p-3 flex items-start gap-3">
                    <div class="text-accent-500 shrink-0 mt-0.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 16v-4"/><path d="M12 8h.01"/><path d="M22 12A10 10 0 1 1 12 2a10 10 0 0 1 10 10Z"/></svg>
                    </div>
                    <div class="text-xs text-accent-600 font-semibold leading-relaxed">
                        Sesuai soal, HRD mengelola kelas jabatan dan rentang/tunjangan. Gaji pokok payroll final tetap dikunci di modul Keuangan.
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Acuan Minimum (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-muted text-sm font-medium">Rp</span>
                            <input type="number" name="min_salary" placeholder="0" class="w-full bg-surface border border-hairline rounded-xl pl-10 pr-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink num">
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Acuan Maksimum (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-muted text-sm font-medium">Rp</span>
                            <input type="number" name="max_salary" placeholder="0" class="w-full bg-surface border border-hairline rounded-xl pl-10 pr-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink num">
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section 3: Tunjangan Bawaan -->
            <section class="space-y-4 pb-4">
                <div class="flex items-center gap-2 mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-accent-500"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    <h3 class="text-sm font-bold text-accent-500">Tunjangan Bawaan</h3>
                </div>

                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Acuan Tunjangan (Rp)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-muted text-sm font-medium">Rp</span>
                        <input type="number" name="default_allowance" value="0" min="0" class="w-full bg-surface border border-hairline rounded-xl pl-10 pr-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink num">
                    </div>
                    <p class="text-xs text-muted leading-relaxed">
                        Simpan angka acuan untuk kelas jabatan. Komponen potongan, honor lembur, dan take-home pay tetap dihitung oleh Keuangan.
                    </p>
                </div>
            </section>

        </div>

        <!-- Panel Footer -->
        <div class="p-6 border-t border-hairline bg-surface flex items-center justify-end gap-3 shrink-0">
            <button type="button" onclick="const p = document.getElementById('panelTambahKelas'); p.classList.add('hidden'); p.classList.remove('flex');" class="px-6 py-2.5 rounded-xl text-sm font-bold text-ink bg-surface border border-hairline hover:bg-canvas transition-colors w-full sm:w-auto">
                Batal
            </button>
            <input type="hidden" name="is_active" value="1">
            <button type="submit" class="px-6 py-2.5 rounded-xl text-sm font-bold bg-brand-600 text-white hover:bg-brand-700 shadow-sm transition-colors w-full sm:w-auto">
                Simpan Kelas
            </button>
        </div>
    </form>
</div>
</div>
<script>
    // JS Logic for Edit Job Class Modal
    function openEditModal(buttonEl) {
        const jobClass = JSON.parse(buttonEl.getAttribute('data-jobclass'));
        
        document.getElementById('form-edit-jobclass').action = buttonEl.getAttribute('data-url');
        document.getElementById('form-delete-jobclass').action = buttonEl.getAttribute('data-delete-url');
        
        document.getElementById('edit_name').value = jobClass.name || '';
        document.getElementById('edit_code').value = jobClass.code || '';
        document.getElementById('edit_description').value = jobClass.description || '';
        document.getElementById('edit_min_salary').value = jobClass.min_salary || 0;
        document.getElementById('edit_max_salary').value = jobClass.max_salary || 0;
        document.getElementById('edit_default_allowance').value = jobClass.default_allowance || 0;

        const modal = document.getElementById('modal-edit-jobclass');
        const content = document.getElementById('modal-edit-content');
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        // Trigger reflow
        void modal.offsetWidth;
        
        modal.classList.remove('opacity-0');
        content.classList.remove('scale-95');
        content.classList.add('scale-100');
    }

    function closeEditModal() {
        const modal = document.getElementById('modal-edit-jobclass');
        const content = document.getElementById('modal-edit-content');
        
        modal.classList.add('opacity-0');
        content.classList.remove('scale-100');
        content.classList.add('scale-95');
        
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 300);
    }
</script>
@endsection


