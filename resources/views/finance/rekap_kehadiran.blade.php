@extends('layouts.finance')

@section('title', 'Rekap Kehadiran - SKN Superapp')

@section('content')
<div class="flex flex-col h-full gap-6">
    <!-- Header -->
    <div class="flex flex-col xl:flex-row xl:items-start justify-between gap-4 shrink-0">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-ink mb-1">Rekap Kehadiran</h1>
            <p class="text-muted text-sm">Ringkasan kehadiran periode Okt 2023 — dasar perhitungan potongan.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <span class="bg-ink/5 text-muted italic px-3 py-2 rounded-xl text-xs font-medium border border-hairline hidden md:inline-block">
                Read-only • Koreksi absensi dikelola HRD
            </span>
            <button class="bg-surface border border-brand-200 hover:bg-brand-50 text-brand-700 px-4 py-2 rounded-xl text-sm font-bold transition-colors shadow-sm flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                Ekspor Rekap
            </button>
            <div class="relative">
                <select class="bg-surface border border-hairline rounded-xl py-2 pl-4 pr-10 text-sm font-semibold focus:ring-2 focus:ring-brand-500 outline-none transition-shadow text-ink appearance-none cursor-pointer">
                    <option>Okt 2023</option>
                    <option>Sep 2023</option>
                </select>
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
            </div>
            <div class="relative">
                <select class="bg-surface border border-hairline rounded-xl py-2 pl-4 pr-10 text-sm font-semibold focus:ring-2 focus:ring-brand-500 outline-none transition-shadow text-ink appearance-none cursor-pointer">
                    <option>Semua Departemen</option>
                </select>
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
            </div>
        </div>
    </div>

    <!-- Scrollable Content Area -->
    <div class="flex-1 overflow-y-auto pb-8 space-y-6 pr-1">
        
        <!-- Summary Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            <!-- Total Hadir -->
            <div class="bg-surface border border-hairline rounded-3xl p-5 shadow-sm flex flex-col justify-between aspect-[4/3] lg:aspect-auto lg:h-32">
                <div class="flex items-start justify-between mb-2">
                    <span class="text-xs font-medium text-muted">Total Hadir</span>
                    <div class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </div>
                </div>
                <div>
                    <div class="text-2xl font-bold text-ink num">1.142</div>
                    <div class="flex items-center gap-1 text-emerald-600 text-[10px] font-bold mt-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 7-7 7 7"/><path d="M12 19V5"/></svg>
                        4.2% bln ini
                    </div>
                </div>
            </div>

            <!-- Terlambat -->
            <div class="bg-surface border border-hairline rounded-3xl p-5 shadow-sm flex flex-col justify-between aspect-[4/3] lg:aspect-auto lg:h-32">
                <div class="flex items-start justify-between mb-2">
                    <span class="text-xs font-medium text-muted">Terlambat</span>
                    <div class="w-8 h-8 rounded-full bg-red-50 text-danger flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                </div>
                <div>
                    <div class="text-2xl font-bold text-ink num">214</div>
                    <div class="flex items-center gap-1 text-danger text-[10px] font-bold mt-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m19 12-7 7-7-7"/><path d="M12 5v14"/></svg>
                        12% bln ini
                    </div>
                </div>
            </div>

            <!-- Tugas Luar -->
            <div class="bg-surface border border-hairline rounded-3xl p-5 shadow-sm flex flex-col justify-between aspect-[4/3] lg:aspect-auto lg:h-32">
                <div class="flex items-start justify-between mb-2">
                    <span class="text-xs font-medium text-muted">Tugas Luar</span>
                    <div class="w-8 h-8 rounded-full bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                </div>
                <div>
                    <div class="text-2xl font-bold text-ink num">68</div>
                    <div class="flex items-center gap-1 text-brand-600 text-[10px] font-bold mt-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        Stabil
                    </div>
                </div>
            </div>

            <!-- Izin/Cuti/Sakit -->
            <div class="bg-surface border border-hairline rounded-3xl p-5 shadow-sm flex flex-col justify-between aspect-[4/3] lg:aspect-auto lg:h-32">
                <div class="flex items-start justify-between mb-2">
                    <span class="text-xs font-medium text-muted">Izin/Cuti/Sakit</span>
                    <div class="w-8 h-8 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    </div>
                </div>
                <div>
                    <div class="text-2xl font-bold text-ink num">96</div>
                    <div class="flex items-center gap-1 text-amber-600 text-[10px] font-bold mt-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        Total hari kalender
                    </div>
                </div>
            </div>

            <!-- Total Potongan Telat (Callout) -->
            <div class="bg-brand-50 border border-brand-200 rounded-3xl p-5 shadow-inner flex flex-col justify-between aspect-[4/3] lg:aspect-auto lg:h-32 col-span-2 lg:col-span-1 relative overflow-hidden">
                <div class="flex items-start justify-between mb-2 relative z-10">
                    <span class="text-xs font-bold text-brand-700">Total Potongan Telat</span>
                    <div class="w-8 h-8 rounded-full bg-white text-danger flex items-center justify-center shrink-0 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                    </div>
                </div>
                <div class="relative z-10">
                    <div class="text-danger font-black text-xs mb-0.5">-</div>
                    <div class="text-2xl font-black text-danger num tracking-tight">Rp95.300.000</div>
                    <div class="flex items-center gap-1 text-brand-600 text-[10px] font-bold mt-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        masuk ke Payroll
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Tren Kehadiran -->
            <div class="bg-surface border border-hairline rounded-3xl p-6 shadow-sm lg:col-span-2 flex flex-col h-[300px]">
                <div class="flex items-center justify-between mb-6 shrink-0">
                    <h3 class="font-bold text-ink text-base">Tren Kehadiran</h3>
                    <div class="flex items-center gap-4 text-[10px] font-semibold text-muted">
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-brand-500"></span> Hadir
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-red-400"></span> Terlambat
                        </div>
                    </div>
                </div>
                <!-- CSS Bar Chart Mockup -->
                <div class="flex-1 flex items-end justify-between px-2 gap-4 pb-2 relative">
                    <!-- Grid Lines -->
                    <div class="absolute inset-x-0 bottom-0 top-0 flex flex-col justify-between pointer-events-none z-0">
                        <div class="border-t border-hairline w-full h-0"></div>
                        <div class="border-t border-hairline w-full h-0"></div>
                        <div class="border-t border-hairline w-full h-0"></div>
                        <div class="border-t border-hairline w-full h-0"></div>
                        <div class="border-t border-ink/20 w-full h-0"></div>
                    </div>
                    
                    <!-- Bars -->
                    <div class="w-full max-w-[40px] flex flex-col justify-end items-center gap-1 z-10 h-full">
                        <div class="w-full bg-red-200 rounded-t-md" style="height: 5%"></div>
                        <div class="w-full bg-brand-200 rounded-b-md" style="height: 60%"></div>
                        <span class="text-[10px] font-medium text-muted mt-2 absolute -bottom-6">Mei</span>
                    </div>
                    <div class="w-full max-w-[40px] flex flex-col justify-end items-center gap-1 z-10 h-full">
                        <div class="w-full bg-red-200 rounded-t-md" style="height: 6%"></div>
                        <div class="w-full bg-brand-200 rounded-b-md" style="height: 70%"></div>
                        <span class="text-[10px] font-medium text-muted mt-2 absolute -bottom-6">Jun</span>
                    </div>
                    <div class="w-full max-w-[40px] flex flex-col justify-end items-center gap-1 z-10 h-full">
                        <div class="w-full bg-red-300 rounded-t-md" style="height: 8%"></div>
                        <div class="w-full bg-brand-300 rounded-b-md" style="height: 55%"></div>
                        <span class="text-[10px] font-medium text-muted mt-2 absolute -bottom-6">Jul</span>
                    </div>
                    <div class="w-full max-w-[40px] flex flex-col justify-end items-center gap-1 z-10 h-full">
                        <div class="w-full bg-red-400 rounded-t-md" style="height: 4%"></div>
                        <div class="w-full bg-brand-400 rounded-b-md" style="height: 85%"></div>
                        <span class="text-[10px] font-medium text-muted mt-2 absolute -bottom-6">Agt</span>
                    </div>
                    <div class="w-full max-w-[40px] flex flex-col justify-end items-center gap-1 z-10 h-full">
                        <div class="w-full bg-red-400 rounded-t-md" style="height: 10%"></div>
                        <div class="w-full bg-brand-500 rounded-b-md" style="height: 75%"></div>
                        <span class="text-[10px] font-medium text-muted mt-2 absolute -bottom-6">Sep</span>
                    </div>
                    <div class="w-full max-w-[40px] flex flex-col justify-end items-center gap-1 z-10 h-full">
                        <div class="w-full bg-danger rounded-t-md" style="height: 2%"></div>
                        <div class="w-full bg-brand-600 rounded-b-md" style="height: 95%"></div>
                        <span class="text-[10px] font-bold text-ink mt-2 absolute -bottom-6">Okt</span>
                    </div>
                </div>
            </div>

            <!-- Komposisi Status -->
            <div class="bg-surface border border-hairline rounded-3xl p-6 shadow-sm flex flex-col h-[300px]">
                <h3 class="font-bold text-ink text-base mb-4 shrink-0">Komposisi Status (Okt)</h3>
                
                <div class="flex-1 flex flex-col items-center justify-center relative">
                    <!-- Donut Chart Mockup using SVG -->
                    <div class="relative w-32 h-32 mb-4">
                        <svg viewBox="0 0 36 36" class="w-full h-full transform -rotate-90">
                            <!-- Background Circle -->
                            <path class="text-canvas" stroke-width="4" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            <!-- Izin/Sakit/Cuti (10.8%) -->
                            <path class="text-amber-500" stroke-width="4" stroke-dasharray="10.8, 100" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            <!-- Terlambat (14.1%) -->
                            <path class="text-danger" stroke-width="4" stroke-dasharray="14.1, 100" stroke-dashoffset="-10.8" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            <!-- Hadir Tepat Waktu (75.1%) -->
                            <path class="text-emerald-500" stroke-width="4" stroke-dasharray="75.1, 100" stroke-dashoffset="-24.9" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-xl font-bold text-ink num">1.520</span>
                            <span class="text-[9px] text-muted font-medium uppercase">Total Entri</span>
                        </div>
                    </div>

                    <div class="w-full space-y-2 mt-auto">
                        <div class="flex justify-between items-center text-xs">
                            <div class="flex items-center gap-2 text-ink font-medium">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                Hadir Tepat Waktu
                            </div>
                            <span class="font-bold text-ink">75.1%</span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <div class="flex items-center gap-2 text-ink font-medium">
                                <span class="w-2 h-2 rounded-full bg-danger"></span>
                                Terlambat
                            </div>
                            <span class="font-bold text-ink">14.1%</span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <div class="flex items-center gap-2 text-ink font-medium">
                                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                Izin/Sakit/Cuti
                            </div>
                            <span class="font-bold text-ink">10.8%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Table -->
        <div class="bg-surface border border-hairline rounded-3xl overflow-hidden shadow-sm flex flex-col">
            <div class="px-6 py-5 border-b border-hairline flex flex-col sm:flex-row sm:items-center justify-between gap-4 shrink-0 bg-surface">
                <h2 class="text-lg font-bold text-ink">Detail Rekap per Pegawai</h2>
                <div class="flex items-center gap-3 text-muted">
                    <button class="hover:text-ink transition-colors p-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="21" y1="4" x2="14" y2="4"/><line x1="10" y1="4" x2="3" y2="4"/><line x1="21" y1="12" x2="12" y2="12"/><line x1="8" y1="12" x2="3" y2="12"/><line x1="21" y1="20" x2="16" y2="20"/><line x1="12" y1="20" x2="3" y2="20"/><line x1="14" y1="2" x2="14" y2="6"/><line x1="8" y1="10" x2="8" y2="14"/><line x1="16" y1="18" x2="16" y2="22"/></svg>
                    </button>
                    <button class="hover:text-ink transition-colors p-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="2" y1="14" x2="6" y2="14"/><line x1="10" y1="8" x2="14" y2="8"/><line x1="18" y1="16" x2="22" y2="16"/></svg>
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[1000px]">
                    <thead class="bg-brand-50/30 sticky top-0 z-10 border-b border-hairline">
                        <tr class="text-[10px] font-bold text-muted uppercase tracking-widest">
                            <th class="py-4 px-6">PEGAWAI</th>
                            <th class="py-4 px-6 text-center">DEPARTEMEN</th>
                            <th class="py-4 px-6 text-center">HADIR</th>
                            <th class="py-4 px-6 text-center">TERLAMBAT<br><span class="text-[9px] lowercase font-medium">(MNT)</span></th>
                            <th class="py-4 px-6 text-center text-brand-600">TUGAS<br>LUAR</th>
                            <th class="py-4 px-6 text-center text-amber-600">IZIN/SAKIT</th>
                            <th class="py-4 px-6 text-right">POTONGAN<br>TELAT</th>
                            <th class="py-4 px-6 text-right w-12"></th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-hairline">
                        <!-- Row 1 -->
                        <tr class="hover:bg-canvas/50 transition-colors group cursor-pointer">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <img src="https://i.pravatar.cc/150?u=budi2" alt="Budi" class="w-10 h-10 rounded-full border border-hairline object-cover">
                                    <div>
                                        <div class="font-bold text-ink">Budi Santoso</div>
                                        <div class="text-[10px] text-muted font-medium mt-0.5">NIK: 20210042</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="inline-flex px-2 py-1 rounded-md text-[10px] font-semibold bg-ink/5 text-ink">
                                    IT (Produksi)
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center text-ink font-semibold num text-base">21</td>
                            <td class="py-4 px-6 text-center text-danger font-semibold num">
                                3 <span class="text-xs text-muted font-medium ml-1">(142 mnt)</span>
                            </td>
                            <td class="py-4 px-6 text-center text-ink font-semibold num">1</td>
                            <td class="py-4 px-6 text-center text-ink font-semibold num">0</td>
                            <td class="py-4 px-6 text-right font-bold text-danger num text-base">
                                <span class="text-[10px] align-top mr-0.5">-</span>Rp100.000
                            </td>
                            <td class="py-4 px-6 text-right text-muted group-hover:text-brand-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                            </td>
                        </tr>
                        <!-- Row 2 -->
                        <tr class="hover:bg-canvas/50 transition-colors group cursor-pointer">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <img src="https://i.pravatar.cc/150?u=siti" alt="Siti" class="w-10 h-10 rounded-full border border-hairline object-cover">
                                    <div>
                                        <div class="font-bold text-ink">Siti Aminah</div>
                                        <div class="text-[10px] text-muted font-medium mt-0.5">NIK: 20220115</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="inline-flex px-2 py-1 rounded-md text-[10px] font-semibold bg-ink/5 text-ink">
                                    HRD (Kantoran)
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center text-ink font-semibold num text-base">22</td>
                            <td class="py-4 px-6 text-center text-muted font-semibold num">
                                0
                            </td>
                            <td class="py-4 px-6 text-center text-ink font-semibold num">0</td>
                            <td class="py-4 px-6 text-center text-amber-500 font-bold num">1</td>
                            <td class="py-4 px-6 text-right font-semibold text-ink num text-base">
                                Rp0
                            </td>
                            <td class="py-4 px-6 text-right text-muted group-hover:text-brand-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                            </td>
                        </tr>
                        <!-- Row 3 -->
                        <tr class="hover:bg-canvas/50 transition-colors group cursor-pointer">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <img src="https://i.pravatar.cc/150?u=aditya" alt="Aditya" class="w-10 h-10 rounded-full border border-hairline object-cover">
                                    <div>
                                        <div class="font-bold text-ink">Aditya Wijaya</div>
                                        <div class="text-[10px] text-muted font-medium mt-0.5">NIK: 20230008</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="inline-flex flex-col px-2 py-1 rounded-md text-[10px] font-semibold bg-brand-50 text-brand-700 border border-brand-100">
                                    <span>Finance</span>
                                    <span class="text-[8px] opacity-70 font-normal">(Kantoran)</span>
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center text-ink font-semibold num text-base">20</td>
                            <td class="py-4 px-6 text-center text-danger font-semibold num">
                                2 <span class="text-xs text-muted font-medium ml-1">(65 mnt)</span>
                            </td>
                            <td class="py-4 px-6 text-center text-ink font-semibold num">0</td>
                            <td class="py-4 px-6 text-center text-ink font-semibold num">0</td>
                            <td class="py-4 px-6 text-right font-bold text-danger num text-base">
                                <span class="text-[10px] align-top mr-0.5">-</span>Rp200.000
                            </td>
                            <td class="py-4 px-6 text-right text-muted group-hover:text-brand-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                            </td>
                        </tr>
                        <!-- Row 4 -->
                        <tr class="hover:bg-canvas/50 transition-colors group cursor-pointer">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <img src="https://i.pravatar.cc/150?u=dedi" alt="Dedi" class="w-10 h-10 rounded-full border border-hairline object-cover">
                                    <div>
                                        <div class="font-bold text-ink">Dedi Kusnandar</div>
                                        <div class="text-[10px] text-muted font-medium mt-0.5">NIK: 20180091</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="inline-flex flex-col px-2 py-1 rounded-md text-[10px] font-semibold bg-ink/5 text-ink">
                                    <span>Maintenance</span>
                                    <span class="text-[8px] text-muted font-normal">(Produksi)</span>
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center text-ink font-semibold num text-base">18</td>
                            <td class="py-4 px-6 text-center text-danger font-semibold num">
                                5 <span class="text-xs text-muted font-medium ml-1">(310 mnt)</span>
                            </td>
                            <td class="py-4 px-6 text-center text-ink font-semibold num">0</td>
                            <td class="py-4 px-6 text-center text-amber-500 font-bold num">2</td>
                            <td class="py-4 px-6 text-right font-bold text-danger num text-base">
                                <span class="text-[10px] align-top mr-0.5">-</span>Rp500.000
                            </td>
                            <td class="py-4 px-6 text-right text-muted group-hover:text-brand-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination Footer -->
            <div class="px-6 py-4 border-t border-hairline flex items-center justify-between bg-surface shrink-0">
                <span class="text-xs text-muted font-medium">Menampilkan 4 dari 52 pegawai</span>
                <div class="flex items-center gap-1">
                    <button class="px-3 h-8 flex items-center justify-center rounded-lg border border-hairline text-muted hover:bg-canvas transition-colors text-xs font-semibold">
                        Sebelumnya
                    </button>
                    <button class="w-8 h-8 flex items-center justify-center rounded-lg bg-brand-600 text-white font-bold text-xs shadow-sm">
                        1
                    </button>
                    <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-hairline text-muted hover:bg-canvas hover:text-ink transition-colors font-semibold text-xs">
                        2
                    </button>
                    <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-hairline text-muted hover:bg-canvas hover:text-ink transition-colors font-semibold text-xs">
                        3
                    </button>
                    <button class="px-3 h-8 flex items-center justify-center rounded-lg border border-hairline text-muted hover:bg-canvas hover:text-ink transition-colors text-xs font-semibold">
                        Selanjutnya
                    </button>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
