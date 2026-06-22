@extends('layouts.finance')

@section('title', 'Komponen Gaji - SKN Superapp')

@section('content')
<div class="flex flex-col h-full gap-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 shrink-0">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-ink mb-1">Komponen Gaji</h1>
            <p class="text-muted text-sm">Atur komponen gaji per pegawai per periode.</p>
        </div>
        <div class="flex items-center gap-3">
            <button class="bg-surface border border-hairline hover:bg-canvas text-ink px-4 py-2 rounded-xl text-sm font-semibold transition-colors shadow-sm flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-muted"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                Okt 2023
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-muted ml-1"><path d="m6 9 6 6 6-6"/></svg>
            </button>
            <button class="bg-surface border border-hairline hover:bg-canvas text-ink px-4 py-2 rounded-xl text-sm font-semibold transition-colors shadow-sm flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-muted"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                Ekspor
            </button>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-surface border border-hairline rounded-2xl p-4 md:p-5 shadow-sm shrink-0">
        <div class="flex flex-col md:flex-row items-end gap-4">
            <div class="w-full md:w-auto flex-1">
                <label class="block text-[11px] font-bold text-muted uppercase tracking-widest mb-1.5">Cari Pegawai</label>
                <div class="relative">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" placeholder="Cari nama atau N..." class="w-full bg-canvas border border-hairline rounded-xl py-2.5 pl-10 pr-4 text-sm focus:ring-2 focus:ring-brand-500 outline-none transition-shadow text-ink placeholder-muted">
                </div>
            </div>
            <div class="w-full md:w-48">
                <label class="block text-[11px] font-bold text-muted uppercase tracking-widest mb-1.5">Departemen</label>
                <div class="relative">
                    <select class="w-full bg-canvas border border-hairline rounded-xl py-2.5 pl-4 pr-10 text-sm focus:ring-2 focus:ring-brand-500 outline-none transition-shadow text-ink appearance-none cursor-pointer">
                        <option>Semua Departemen</option>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
                </div>
            </div>
            <div class="w-full md:w-48">
                <label class="block text-[11px] font-bold text-muted uppercase tracking-widest mb-1.5">Kelas Jabatan</label>
                <div class="relative">
                    <select class="w-full bg-canvas border border-hairline rounded-xl py-2.5 pl-4 pr-10 text-sm focus:ring-2 focus:ring-brand-500 outline-none transition-shadow text-ink appearance-none cursor-pointer">
                        <option>Semua Kelas</option>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
                </div>
            </div>
            <div class="w-full md:w-48">
                <label class="block text-[11px] font-bold text-muted uppercase tracking-widest mb-1.5">Kelengkapan</label>
                <div class="relative">
                    <select class="w-full bg-canvas border border-hairline rounded-xl py-2.5 pl-4 pr-10 text-sm focus:ring-2 focus:ring-brand-500 outline-none transition-shadow text-ink appearance-none cursor-pointer">
                        <option>Semua Status</option>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
                </div>
            </div>
            <div class="w-full md:w-auto text-center md:text-left pt-2 md:pt-0">
                <button class="text-brand-600 hover:text-brand-700 font-semibold text-sm px-4 py-2.5 transition-colors">
                    Reset
                </button>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-surface border border-hairline rounded-2xl flex-1 overflow-hidden flex flex-col shadow-sm">
        <div class="overflow-x-auto flex-1">
            <table class="w-full text-left border-collapse min-w-[1000px]">
                <thead class="bg-canvas sticky top-0 z-10 border-b border-hairline">
                    <tr class="text-[11px] font-bold text-muted uppercase tracking-widest">
                        <th class="py-4 px-6">PEGAWAI</th>
                        <th class="py-4 px-6">KELAS JABATAN</th>
                        <th class="py-4 px-6">GAJI POKOK</th>
                        <th class="py-4 px-6">TUNJANGAN</th>
                        <th class="py-4 px-6">POTONGAN</th>
                        <th class="py-4 px-6">KELENGKAPAN</th>
                        <th class="py-4 px-6 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-hairline">
                    <!-- Row 1 -->
                    <tr class="hover:bg-canvas/50 transition-colors group">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <img src="https://i.pravatar.cc/150?u=budi2" alt="Budi" class="w-10 h-10 rounded-full border border-hairline object-cover">
                                <div>
                                    <div class="font-bold text-ink">Budi Santoso</div>
                                    <div class="text-xs text-muted font-medium mt-0.5">NIK: 2021040012</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <span class="inline-flex px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-widest bg-ink/5 text-muted">
                                MANAGERIAL
                            </span>
                        </td>
                        <td class="py-4 px-6 font-semibold text-ink num">Rp12.500.000</td>
                        <td class="py-4 px-6 font-semibold text-ink num">Rp3.200.000</td>
                        <td class="py-4 px-6 font-semibold text-danger num">Rp850.000</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest text-emerald-600 bg-emerald-50 border border-emerald-100">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                LENGKAP
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <button onclick="toggleDrawer()" class="text-brand-600 font-bold hover:text-brand-700 transition-colors text-sm">
                                Atur
                            </button>
                        </td>
                    </tr>
                    <!-- Row 2 -->
                    <tr class="hover:bg-canvas/50 transition-colors group">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <img src="https://i.pravatar.cc/150?u=siti" alt="Siti" class="w-10 h-10 rounded-full border border-hairline object-cover">
                                <div>
                                    <div class="font-bold text-ink">Siti Aminah</div>
                                    <div class="text-xs text-muted font-medium mt-0.5">NIK: 2021040085</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <span class="inline-flex px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-widest bg-ink/5 text-muted">
                                SENIOR SPECIALIST
                            </span>
                        </td>
                        <td class="py-4 px-6 font-semibold text-ink num">Rp8.750.000</td>
                        <td class="py-4 px-6 font-semibold text-ink num">Rp1.500.000</td>
                        <td class="py-4 px-6 font-semibold text-danger num">Rp420.000</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest text-amber-600 bg-amber-50 border border-amber-100">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                BELUM
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <button onclick="toggleDrawer()" class="text-brand-600 font-bold hover:text-brand-700 transition-colors text-sm">
                                Atur
                            </button>
                        </td>
                    </tr>
                    <!-- Row 3 -->
                    <tr class="hover:bg-canvas/50 transition-colors group">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <img src="https://i.pravatar.cc/150?u=aditya" alt="Aditya" class="w-10 h-10 rounded-full border border-hairline object-cover">
                                <div>
                                    <div class="font-bold text-ink">Aditya Wijaya</div>
                                    <div class="text-xs text-muted font-medium mt-0.5">NIK: 2022010112</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <span class="inline-flex px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-widest bg-ink/5 text-muted">
                                JUNIOR STAFF
                            </span>
                        </td>
                        <td class="py-4 px-6 font-semibold text-ink num">Rp5.200.000</td>
                        <td class="py-4 px-6 font-semibold text-ink num">Rp750.000</td>
                        <td class="py-4 px-6 font-semibold text-danger num">Rp310.000</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest text-emerald-600 bg-emerald-50 border border-emerald-100">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                LENGKAP
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <button onclick="toggleDrawer()" class="text-brand-600 font-bold hover:text-brand-700 transition-colors text-sm">
                                Atur
                            </button>
                        </td>
                    </tr>
                    <!-- Row 4 -->
                    <tr class="hover:bg-canvas/50 transition-colors group">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <img src="https://i.pravatar.cc/150?u=dian" alt="Dian" class="w-10 h-10 rounded-full border border-hairline object-cover">
                                <div>
                                    <div class="font-bold text-ink">Dian Kusuma</div>
                                    <div class="text-xs text-muted font-medium mt-0.5">NIK: 2021050221</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <span class="inline-flex px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-widest bg-ink/5 text-muted">
                                MANAGERIAL
                            </span>
                        </td>
                        <td class="py-4 px-6 font-semibold text-ink num">Rp11.200.000</td>
                        <td class="py-4 px-6 font-semibold text-ink num">Rp2.800.000</td>
                        <td class="py-4 px-6 font-semibold text-danger num">Rp780.000</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest text-emerald-600 bg-emerald-50 border border-emerald-100">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                LENGKAP
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <button onclick="toggleDrawer()" class="text-brand-600 font-bold hover:text-brand-700 transition-colors text-sm">
                                Atur
                            </button>
                        </td>
                    </tr>
                    <!-- Row 5 -->
                    <tr class="hover:bg-canvas/50 transition-colors group">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <img src="https://i.pravatar.cc/150?u=rizky" alt="Rizky" class="w-10 h-10 rounded-full border border-hairline object-cover">
                                <div>
                                    <div class="font-bold text-ink">Rizky Pratama</div>
                                    <div class="text-xs text-muted font-medium mt-0.5">NIK: 2023020045</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <span class="inline-flex px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-widest bg-ink/5 text-muted">
                                JUNIOR STAFF
                            </span>
                        </td>
                        <td class="py-4 px-6 font-semibold text-ink num">Rp4.800.000</td>
                        <td class="py-4 px-6 font-semibold text-ink num">Rp500.000</td>
                        <td class="py-4 px-6 font-semibold text-danger num">Rp280.000</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest text-amber-600 bg-amber-50 border border-amber-100">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                BELUM
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <button onclick="toggleDrawer()" class="text-brand-600 font-bold hover:text-brand-700 transition-colors text-sm">
                                Atur
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Right Drawer -->
<div id="drawerOverlay" class="fixed inset-0 bg-ink/50 backdrop-blur-sm z-50 hidden transition-opacity" onclick="toggleDrawer()"></div>

<div id="drawer" class="fixed inset-y-0 right-0 w-full max-w-md bg-surface shadow-2xl z-50 transform translate-x-full transition-transform duration-300 flex flex-col border-l border-hairline">
    <!-- Drawer Header -->
    <div class="flex items-center justify-between p-6 border-b border-hairline shrink-0">
        <div>
            <h2 class="text-xl font-bold text-ink">Atur Komponen Gaji</h2>
            <p class="text-sm text-muted mt-1">Aditya Wijaya • Junior Staff • <span class="text-brand-600 font-bold">Okt 2023</span></p>
        </div>
        <button onclick="toggleDrawer()" class="p-2 text-muted hover:text-ink hover:bg-canvas rounded-lg transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
    </div>

    <!-- Drawer Content -->
    <div class="flex-1 overflow-y-auto p-6 space-y-8">
        
        <!-- Section: Gaji Pokok -->
        <section>
            <div class="flex items-center gap-2 mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-brand-600"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                <h3 class="font-bold text-ink">Gaji Pokok</h3>
            </div>
            <div class="bg-brand-50 border border-brand-100 rounded-xl p-3 flex items-start gap-2 mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-brand-600 mt-0.5 shrink-0"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y2="16"/></svg>
                <div class="text-xs font-medium text-brand-700 num">Rentang kelas: Rp4.500.000 - Rp6.000.000</div>
            </div>
            <div>
                <label class="block text-xs font-medium text-muted mb-1.5">Nominal Pokok (Rp)</label>
                <input type="text" value="5.200.000" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brand-500 font-semibold text-ink num">
            </div>
        </section>

        <!-- Section: Tunjangan -->
        <section>
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-brand-600"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                    <h3 class="font-bold text-ink">Tunjangan</h3>
                </div>
                <div class="text-xs text-muted font-medium">
                    Total: <span class="font-bold text-ink num">Rp750.000</span>
                </div>
            </div>

            <div class="space-y-3 mb-4">
                <div class="flex items-center gap-3">
                    <input type="text" value="Tunjangan Makan" class="flex-1 bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brand-500 font-semibold text-ink">
                    <input type="text" value="450.000" class="w-32 bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brand-500 font-semibold text-ink num text-right">
                    <button class="p-2 text-muted hover:text-danger hover:bg-red-50 rounded-lg transition-colors shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                    </button>
                </div>
                <div class="flex items-center gap-3">
                    <input type="text" value="Tunjangan Transport" class="flex-1 bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brand-500 font-semibold text-ink">
                    <input type="text" value="300.000" class="w-32 bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brand-500 font-semibold text-ink num text-right">
                    <button class="p-2 text-muted hover:text-danger hover:bg-red-50 rounded-lg transition-colors shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                    </button>
                </div>
            </div>
            <button class="w-full bg-brand-50/50 border border-brand-200 border-dashed text-brand-600 rounded-xl py-2.5 text-sm font-semibold hover:bg-brand-50 transition-colors flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambah Tunjangan
            </button>
        </section>

        <!-- Section: Potongan -->
        <section>
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-danger"><circle cx="12" cy="12" r="10"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                    <h3 class="font-bold text-ink">Potongan</h3>
                </div>
                <div class="text-xs text-muted font-medium">
                    Total: <span class="font-bold text-danger num">Rp310.000</span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-muted mb-1.5">BPJS Kesehatan</label>
                    <input type="text" value="52.000" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brand-500 font-semibold text-ink num text-right">
                </div>
                <div>
                    <label class="block text-xs font-medium text-muted mb-1.5">BPJS TK</label>
                    <input type="text" value="158.000" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brand-500 font-semibold text-ink num text-right">
                </div>
            </div>
        </section>

        <!-- Section: Formula THP -->
        <section class="bg-[#0F2A54] rounded-2xl p-5 text-white shadow-md relative overflow-hidden">
            <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="absolute -right-6 -bottom-6 text-white/5 pointer-events-none"><rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/></svg>

            <div class="flex justify-between items-start mb-2 relative z-10">
                <div class="text-xs font-bold tracking-widest text-white/70 uppercase">FORMULA THP</div>
                <div class="text-xs font-medium text-white/90">Oktober 2023</div>
            </div>
            <div class="flex justify-between items-end relative z-10">
                <div>
                    <div class="text-sm font-medium text-white/80 mb-2">Pokok + Tunjangan - Potongan</div>
                    <div class="text-[11px] text-brand-200">Estimasi Take Home Pay</div>
                </div>
                <div class="text-2xl font-bold num">Rp5.640.000</div>
            </div>
        </section>

    </div>

    <!-- Drawer Footer -->
    <div class="p-6 border-t border-hairline bg-surface shrink-0 flex items-center justify-end gap-3">
        <button onclick="toggleDrawer()" class="px-6 py-2.5 border border-hairline hover:bg-canvas text-ink rounded-xl text-sm font-semibold transition-colors">
            Batal
        </button>
        <button class="bg-brand-600 hover:bg-brand-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold transition-colors shadow-sm">
            Simpan Komponen
        </button>
    </div>
</div>

<script>
    function toggleDrawer() {
        const drawer = document.getElementById('drawer');
        const overlay = document.getElementById('drawerOverlay');
        drawer.classList.toggle('translate-x-full');
        overlay.classList.toggle('hidden');
    }
</script>
@endsection
