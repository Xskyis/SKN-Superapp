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
                <p class="text-muted">Struktur jenjang & rentang gaji pokok.</p>
            </div>
            <div>
                <button onclick="const p = document.getElementById('panelTambahKelas'); p.classList.toggle('hidden'); p.classList.toggle('flex');" class="flex items-center gap-2 bg-brand-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-brand-700 transition-colors shadow-sm w-full sm:w-auto justify-center">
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
                    <div class="text-3xl font-bold text-ink num truncate">6</div>
                </div>
            </div>
            
            <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex items-center gap-4 overflow-hidden">
                <div class="w-12 h-12 bg-blue-50 text-accent-500 rounded-xl flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1 truncate">Pegawai Terklasifikasi</div>
                    <div class="text-3xl font-bold text-ink num truncate">150</div>
                </div>
            </div>

            <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex items-center gap-4 overflow-hidden">
                <div class="w-12 h-12 bg-blue-50 text-accent-500 rounded-xl flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1 truncate">Rentang Gaji</div>
                    <div class="text-2xl lg:text-xl xl:text-2xl font-bold text-ink num truncate">Rp3,5jt - Rp25jt</div>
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
                            <th class="py-4 px-6">Gaji Pokok</th>
                            <th class="py-4 px-6">Tunjangan</th>
                            <th class="py-4 px-6">Jumlah Pegawai</th>
                            <th class="py-4 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-hairline">
                        <!-- Row 1 -->
                        <tr class="hover:bg-canvas transition-colors">
                            <td class="py-4 px-6">
                                <div class="font-bold text-ink text-base">Staff</div>
                                <div class="text-[11px] text-muted font-medium mt-0.5">Level 1</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-ink num">Rp3.500.000 -</div>
                                <div class="font-medium text-ink num mt-0.5">Rp4.500.000</div>
                            </td>
                            <td class="py-4 px-6 text-ink">
                                Makan, Transport
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-1.5 text-muted">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                    <span class="font-semibold text-ink num">82</span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-end gap-3 text-muted">
                                    <button class="hover:text-brand-600 transition-colors"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg></button>
                                    <button class="hover:text-danger transition-colors"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg></button>
                                </div>
                            </td>
                        </tr>

                        <!-- Row 2 -->
                        <tr class="hover:bg-canvas transition-colors">
                            <td class="py-4 px-6">
                                <div class="font-bold text-ink text-base">Senior Staff</div>
                                <div class="text-[11px] text-muted font-medium mt-0.5">Level 2</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-ink num">Rp4.500.000 -</div>
                                <div class="font-medium text-ink num mt-0.5">Rp6.000.000</div>
                            </td>
                            <td class="py-4 px-6 text-ink">
                                Makan, Transport, Pulsa
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-1.5 text-muted">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                    <span class="font-semibold text-ink num">45</span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-end gap-3 text-muted">
                                    <button class="hover:text-brand-600 transition-colors"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg></button>
                                    <button class="hover:text-danger transition-colors"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg></button>
                                </div>
                            </td>
                        </tr>
                        
                        <!-- Row 3 -->
                        <tr class="hover:bg-canvas transition-colors">
                            <td class="py-4 px-6">
                                <div class="font-bold text-ink text-base">Supervisor</div>
                                <div class="text-[11px] text-muted font-medium mt-0.5">Level 3</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-ink num">Rp6.500.000 -</div>
                                <div class="font-medium text-ink num mt-0.5">Rp9.000.000</div>
                            </td>
                            <td class="py-4 px-6 text-ink max-w-[200px] truncate" title="Makan, Transport, Komunikasi">
                                Makan, Transport, Komunikasi
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-1.5 text-muted">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                    <span class="font-semibold text-ink num">12</span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-end gap-3 text-muted">
                                    <button class="hover:text-brand-600 transition-colors"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg></button>
                                    <button class="hover:text-danger transition-colors"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg></button>
                                </div>
                            </td>
                        </tr>

                        <!-- Row 4 -->
                        <tr class="hover:bg-canvas transition-colors">
                            <td class="py-4 px-6">
                                <div class="font-bold text-ink text-base">Manager</div>
                                <div class="text-[11px] text-muted font-medium mt-0.5">Level 4</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-ink num">Rp10.000.000 -</div>
                                <div class="font-medium text-ink num mt-0.5">Rp15.000.000</div>
                            </td>
                            <td class="py-4 px-6 text-ink">
                                All-in, Kendaraan
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-1.5 text-muted">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                    <span class="font-semibold text-ink num">8</span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-end gap-3 text-muted">
                                    <button class="hover:text-brand-600 transition-colors"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg></button>
                                    <button class="hover:text-danger transition-colors"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg></button>
                                </div>
                            </td>
                        </tr>

                        <!-- Row 5 -->
                        <tr class="hover:bg-canvas transition-colors">
                            <td class="py-4 px-6">
                                <div class="font-bold text-ink text-base">Senior Manager</div>
                                <div class="text-[11px] text-muted font-medium mt-0.5">Level 5</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-ink num">Rp16.000.000 -</div>
                                <div class="font-medium text-ink num mt-0.5">Rp22.000.000</div>
                            </td>
                            <td class="py-4 px-6 text-ink">
                                All-in, Parkir VIP
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-1.5 text-muted">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                    <span class="font-semibold text-ink num">2</span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-end gap-3 text-muted">
                                    <button class="hover:text-brand-600 transition-colors"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg></button>
                                    <button class="hover:text-danger transition-colors"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg></button>
                                </div>
                            </td>
                        </tr>

                        <!-- Row 6 -->
                        <tr class="hover:bg-canvas transition-colors">
                            <td class="py-4 px-6">
                                <div class="font-bold text-ink text-base">Director</div>
                                <div class="text-[11px] text-muted font-medium mt-0.5">Level 6</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-ink num">Rp25.000.000 -</div>
                                <div class="font-medium text-ink num mt-0.5">Rp35.000.000</div>
                            </td>
                            <td class="py-4 px-6 text-ink">
                                All-in, Executive Health
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-1.5 text-muted">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                    <span class="font-semibold text-ink num">1</span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-end gap-3 text-muted">
                                    <button class="hover:text-brand-600 transition-colors"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg></button>
                                    <button class="hover:text-danger transition-colors"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg></button>
                                </div>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
            
            <div class="p-4 border-t border-hairline flex flex-col sm:flex-row items-center justify-between text-sm text-muted bg-surface gap-3 sm:gap-0">
                <span>Menampilkan 6 dari 6 entri</span>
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

    <!-- Right Drawer Panel (Tambah Kelas Jabatan) -->
    <div id="panelTambahKelas" class="hidden w-full xl:w-[420px] shrink-0 bg-surface border border-hairline rounded-2xl shadow-sm flex-col h-auto xl:h-full overflow-hidden">
        <!-- Panel Header -->
        <div class="p-6 border-b border-hairline flex items-start justify-between bg-surface z-10 shrink-0">
            <div>
                <h2 class="text-xl font-bold text-ink mb-1">Tambah Kelas Jabatan</h2>
                <p class="text-[13px] text-muted leading-relaxed">Lengkapi detail hierarki dan kompensasi.</p>
            </div>
            <button onclick="const p = document.getElementById('panelTambahKelas'); p.classList.add('hidden'); p.classList.remove('flex');" class="text-muted hover:text-ink p-1 -mr-2 transition-colors rounded-lg hover:bg-canvas">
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
                    <input type="text" placeholder="Contoh: Senior Manager" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink placeholder-muted">
                </div>

                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Level / Kode</label>
                    <div class="relative">
                        <select class="appearance-none w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                            <option value="" disabled selected>Pilih Level</option>
                            <option value="1">Level 1 (Staff)</option>
                            <option value="2">Level 2</option>
                            <option value="3">Level 3</option>
                        </select>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-4 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Deskripsi</label>
                    <textarea placeholder="Jelaskan peran dan kualifikasi umum untuk kelas ini..." rows="3" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink placeholder-muted resize-none"></textarea>
                </div>
            </section>

            <!-- Section 2: Rentang Gaji Pokok -->
            <section class="space-y-4">
                <div class="flex items-center gap-2 mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-accent-500"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                    <h3 class="text-sm font-bold text-accent-500">Rentang Gaji Pokok</h3>
                </div>
                
                <div class="bg-blue-50/50 border border-blue-100 rounded-xl p-3 flex items-start gap-3">
                    <div class="text-accent-500 shrink-0 mt-0.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 16v-4"/><path d="M12 8h.01"/><path d="M22 12A10 10 0 1 1 12 2a10 10 0 0 1 10 10Z"/></svg>
                    </div>
                    <div class="text-xs text-accent-600 font-semibold leading-relaxed">
                        Rentang ini menjadi acuan gaji pokok pegawai pada kelas ini.
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Minimum (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-muted text-sm font-medium">Rp</span>
                            <input type="text" placeholder="0" class="w-full bg-surface border border-hairline rounded-xl pl-10 pr-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink num">
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Maksimum (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-muted text-sm font-medium">Rp</span>
                            <input type="text" placeholder="0" class="w-full bg-surface border border-hairline rounded-xl pl-10 pr-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink num">
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section 3: Tunjangan -->
            <section class="space-y-4 pb-4">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-accent-500"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                        <h3 class="text-sm font-bold text-accent-500">Tunjangan</h3>
                    </div>
                    <button class="text-xs font-bold text-brand-600 flex items-center gap-1 hover:text-brand-700 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Tambah tunjangan
                    </button>
                </div>
                
                <!-- Dynamic List -->
                <div class="space-y-3">
                    <div class="flex items-end gap-3">
                        <div class="flex-1 space-y-1.5">
                            <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Nama Tunjangan</label>
                            <input type="text" value="Uang Makan" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                        </div>
                        <div class="w-[140px] space-y-1.5">
                            <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Nilai (Rp)</label>
                            <input type="text" value="500000" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink num">
                        </div>
                        <button class="p-2.5 text-muted hover:text-danger hover:bg-red-50 rounded-xl transition-colors border border-transparent">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                        </button>
                    </div>

                    <div class="flex items-end gap-3">
                        <div class="flex-1 space-y-1.5">
                            <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Nama Tunjangan</label>
                            <input type="text" value="Transport" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                        </div>
                        <div class="w-[140px] space-y-1.5">
                            <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Nilai (Rp)</label>
                            <input type="text" value="300000" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink num">
                        </div>
                        <button class="p-2.5 text-muted hover:text-danger hover:bg-red-50 rounded-xl transition-colors border border-transparent">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-4 mt-2 border-t border-hairline">
                    <span class="text-sm font-bold text-ink">Subtotal Tunjangan</span>
                    <span class="text-lg font-bold text-accent-500 num">Rp 800.000</span>
                </div>
            </section>

        </div>

        <!-- Panel Footer -->
        <div class="p-6 border-t border-hairline bg-surface flex items-center justify-end gap-3 shrink-0">
            <button onclick="const p = document.getElementById('panelTambahKelas'); p.classList.add('hidden'); p.classList.remove('flex');" class="px-6 py-2.5 rounded-xl text-sm font-bold text-ink bg-surface border border-hairline hover:bg-canvas transition-colors w-full sm:w-auto">
                Batal
            </button>
            <button class="px-6 py-2.5 rounded-xl text-sm font-bold bg-brand-600 text-white hover:bg-brand-700 shadow-sm transition-colors w-full sm:w-auto">
                Simpan Kelas
            </button>
        </div>
    </div>
</div>
@endsection
