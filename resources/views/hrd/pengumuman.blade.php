@extends('layouts.app')

@section('title', 'Pengumuman - SKN Superapp')

@section('content')
<div class="flex flex-col h-full">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-ink mb-1">Pengumuman</h1>
            <p class="text-muted">Sampaikan informasi ke pegawai.</p>
        </div>
        <div>
            <button onclick="const p = document.getElementById('panelBuatPengumuman'); p.classList.remove('hidden'); p.classList.add('flex');" class="flex items-center gap-2 bg-brand-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-brand-700 transition-colors shadow-sm w-full sm:w-auto justify-center">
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
                <div class="text-3xl font-bold text-ink num truncate">18</div>
            </div>
        </div>
        
        <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex items-center gap-4 overflow-hidden">
            <div class="w-12 h-12 bg-brand-50 text-brand-600 rounded-xl flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1 truncate">Terjadwal</div>
                <div class="text-3xl font-bold text-ink num truncate">2</div>
            </div>
        </div>

        <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex items-center gap-4 overflow-hidden">
            <div class="w-12 h-12 bg-canvas text-muted rounded-xl flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M3 15h6"/><path d="M3 19h6"/><path d="M8 12l1 1 3-3"/></svg>
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1 truncate">Draft</div>
                <div class="text-3xl font-bold text-ink num truncate">4</div>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3 mb-6 bg-surface p-3 sm:p-2 rounded-2xl border border-hairline shadow-sm">
        <div class="flex flex-col sm:flex-row flex-1 gap-3 w-full flex-wrap xl:flex-nowrap">
            <div class="relative w-full sm:w-[280px] shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" placeholder="Cari pengumuman..." class="w-full bg-canvas sm:bg-transparent rounded-xl sm:rounded-none border-none py-2 pl-9 pr-3 text-sm focus:ring-0 outline-none text-ink placeholder-muted">
            </div>
            
            <div class="relative border-t sm:border-t-0 sm:border-l border-hairline pt-2 sm:pt-0 sm:pl-3 w-full sm:w-auto flex-1 xl:flex-none">
                <select class="appearance-none bg-transparent py-2 pl-3 pr-8 text-sm focus:ring-0 outline-none text-ink font-semibold cursor-pointer w-full sm:w-auto">
                    <option value="">Audiens</option>
                </select>
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted pointer-events-none sm:top-1/2 sm:-translate-y-1/2"><path d="m6 9 6 6 6-6"/></svg>
            </div>

            <div class="relative border-t sm:border-t-0 sm:border-l border-hairline pt-2 sm:pt-0 sm:pl-3 w-full sm:w-auto flex-1 xl:flex-none">
                <select class="appearance-none bg-transparent py-2 pl-3 pr-8 text-sm focus:ring-0 outline-none text-ink font-semibold cursor-pointer w-full sm:w-auto">
                    <option value="">Status</option>
                </select>
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted pointer-events-none sm:top-1/2 sm:-translate-y-1/2"><path d="m6 9 6 6 6-6"/></svg>
            </div>

            <div class="relative border-t sm:border-t-0 sm:border-l border-hairline pt-2 sm:pt-0 sm:pl-3 w-full sm:w-auto shrink-0 flex items-center">
                <button class="flex items-center gap-2 text-sm text-muted font-medium hover:text-ink transition-colors w-full sm:w-auto py-2 sm:py-0 px-3 bg-canvas rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                    Pilih tanggal
                </button>
            </div>
        </div>
        <div class="pt-2 xl:pt-0 border-t xl:border-t-0 border-hairline w-full xl:w-auto text-center xl:text-left">
            <button class="text-sm font-semibold text-brand-600 hover:text-brand-700 transition-colors px-3 py-2 xl:py-0">
                Reset
            </button>
        </div>
    </div>

    <!-- Announcement List -->
    <div class="flex-1 overflow-y-auto space-y-4 pb-4">
        
        <!-- Pinned Card -->
        <div class="bg-[#0F2A54] rounded-2xl p-6 flex flex-col sm:flex-row gap-5 relative overflow-hidden group cursor-pointer shadow-md">
            <!-- Background Icon Decoration -->
            <svg xmlns="http://www.w3.org/2000/svg" width="160" height="160" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="absolute -right-6 -bottom-6 text-white/5 pointer-events-none"><path d="M11 18l-8.5-8.5a1.5 1.5 0 0 1 0-2l6-6a1.5 1.5 0 0 1 2 0L19 10"/><path d="M22 22l-6-6"/><path d="M16 16l-4-4"/></svg>

            <div class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center shrink-0 z-10 text-white">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="17" x2="12" y2="22"/><path d="M5 17h14v-1.76a2 2 0 0 0-1.11-1.79l-1.78-.9A2 2 0 0 1 15 10.68V6a3 3 0 0 0-3-3v0a3 3 0 0 0-3 3v4.68a2 2 0 0 1-1.11 1.87l-1.78.9A2 2 0 0 0 5 15.24Z"/></svg>
            </div>
            <div class="flex-1 z-10">
                <div class="flex items-center gap-2 mb-3">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold tracking-widest bg-white/20 text-white">
                        PENTING
                    </span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold tracking-widest bg-emerald-500/20 text-emerald-400">
                        TERBIT
                    </span>
                </div>
                <h3 class="text-lg font-bold text-white mb-2 group-hover:text-brand-50 transition-colors">Kebijakan Baru: Penyesuaian Jam Kerja Selama Ramadhan 1445H</h3>
                <p class="text-sm text-white/70 leading-relaxed mb-4 max-w-3xl">
                    Sesuai dengan keputusan direksi, jam operasional kantor akan disesuaikan mulai 12 Maret 2024. Harap seluruh departemen menyesuaikan jadwal shift...
                </p>
                <div class="flex flex-wrap items-center gap-y-2 gap-x-5 text-xs text-white/60 font-medium">
                    <div class="flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        Semua Pegawai
                    </div>
                    <div class="flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                        Diterbitkan: 01 Maret 2024
                    </div>
                    <div class="flex items-center gap-2">
                        <img src="https://i.pravatar.cc/150?u=admin" class="w-5 h-5 rounded-full object-cover">
                        Oleh: Admin HRD
                    </div>
                </div>
            </div>
        </div>

        <!-- Standard Card 1 -->
        <div class="bg-surface border border-hairline rounded-2xl p-6 flex flex-col sm:flex-row gap-5 hover:border-brand-300 hover:shadow-md transition-all cursor-pointer group">
            <div class="w-12 h-12 bg-brand-50 rounded-xl flex items-center justify-center shrink-0 text-brand-600">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
            </div>
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-2">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold tracking-widest bg-brand-50 text-brand-600 uppercase">
                        Terjadwal
                    </span>
                </div>
                <h3 class="text-base font-bold text-ink mb-1.5 group-hover:text-brand-600 transition-colors">Jadwal Outing Departemen 2024 - Batch 1 (Bandung)</h3>
                <p class="text-sm text-muted leading-relaxed mb-4 max-w-3xl">
                    Konfirmasi kehadiran paling lambat tanggal 15 Maret. Silakan mengisi formulir preferensi kaos dan pantangan makanan melalui link terlampir.
                </p>
                <div class="flex flex-wrap items-center gap-y-2 gap-x-5 text-xs text-muted font-medium">
                    <div class="flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M3 15h6"/><path d="M3 19h6"/><path d="M8 12l1 1 3-3"/></svg>
                        Dept. IT, Product, Ops
                    </div>
                    <div class="flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        Dijadwalkan: 20 Maret 2024
                    </div>
                    <div class="flex items-center gap-2">
                        Oleh: Admin HRD
                    </div>
                </div>
            </div>
        </div>

        <!-- Standard Card 2 -->
        <div class="bg-surface border border-hairline rounded-2xl p-6 flex flex-col sm:flex-row gap-5 hover:border-brand-300 hover:shadow-md transition-all cursor-pointer group">
            <div class="w-12 h-12 bg-brand-50 rounded-xl flex items-center justify-center shrink-0 text-brand-600">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-2">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold tracking-widest bg-emerald-50 text-emerald-600 uppercase">
                        Terbit
                    </span>
                </div>
                <h3 class="text-base font-bold text-ink mb-1.5 group-hover:text-brand-600 transition-colors">Rapat Koordinasi HR Bulanan (Maret 2024)</h3>
                <p class="text-sm text-muted leading-relaxed mb-4 max-w-3xl">
                    Agenda utama: Review KPI Q1 dan persiapan rekrutmen massal untuk posisi Frontliner. Wajib hadir bagi seluruh staf HRD.
                </p>
                <div class="flex flex-wrap items-center gap-y-2 gap-x-5 text-xs text-muted font-medium">
                    <div class="flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        Role: Manager & Staff HR
                    </div>
                    <div class="flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                        Diterbitkan: 28 Feb 2024
                    </div>
                    <div class="flex items-center gap-2">
                        Oleh: Budi Santoso
                    </div>
                </div>
            </div>
        </div>

        <!-- Standard Card 3 -->
        <div class="bg-surface border border-hairline rounded-2xl p-6 flex flex-col sm:flex-row gap-5 hover:border-brand-300 hover:shadow-md transition-all cursor-pointer group">
            <div class="w-12 h-12 bg-brand-50 rounded-xl flex items-center justify-center shrink-0 text-brand-600">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12a10.06 10.06 0 0 0-20 0Z"/><path d="M12 12v8l4.5-4.5"/><path d="M2 12h20"/></svg>
            </div>
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-2">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold tracking-widest bg-emerald-50 text-emerald-600 uppercase">
                        Terbit
                    </span>
                </div>
                <h3 class="text-base font-bold text-ink mb-1.5 group-hover:text-brand-600 transition-colors">Pemberitahuan Hari Libur Nasional Wafat Yesus Kristus</h3>
                <p class="text-sm text-muted leading-relaxed mb-4 max-w-3xl">
                    Kantor akan tutup pada hari Jumat, 29 Maret 2024. Aktivitas operasional akan kembali normal pada hari Senin, 01 April 2024.
                </p>
                <div class="flex flex-wrap items-center gap-y-2 gap-x-5 text-xs text-muted font-medium">
                    <div class="flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        Semua Pegawai
                    </div>
                    <div class="flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                        Diterbitkan: 25 Feb 2024
                    </div>
                    <div class="flex items-center gap-2">
                        Oleh: Admin HRD
                    </div>
                </div>
            </div>
        </div>

        <!-- Standard Card 4 -->
        <div class="bg-surface border border-hairline rounded-2xl p-6 flex flex-col sm:flex-row gap-5 hover:border-brand-300 hover:shadow-md transition-all cursor-pointer group">
            <div class="w-12 h-12 bg-canvas rounded-xl flex items-center justify-center shrink-0 text-muted">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/><line x1="10" x2="8" y1="9" y2="9"/></svg>
            </div>
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-2">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold tracking-widest bg-canvas text-muted uppercase">
                        Draft
                    </span>
                </div>
                <h3 class="text-base font-bold text-ink mb-1.5 group-hover:text-brand-600 transition-colors">Pengumuman Internal: Rekrutmen Program Management Trainee 2024</h3>
                <p class="text-sm text-muted leading-relaxed mb-4 max-w-3xl">
                    Draft detail kualifikasi dan linimasa proses seleksi Management Trainee untuk tahun fiskal 2024. Perlu review dari Direktur sebelum rilis.
                </p>
                <div class="flex flex-wrap items-center gap-y-2 gap-x-5 text-xs text-muted font-medium">
                    <div class="flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        Internal HRD
                    </div>
                    <div class="flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                        Terakhir diubah: 1 jam yang lalu
                    </div>
                    <div class="flex items-center gap-2">
                        Oleh: Admin HRD
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Pagination -->
        <div class="py-4 flex flex-col sm:flex-row items-center justify-between text-sm text-muted gap-3 sm:gap-0 mt-4 border-t border-hairline">
            <span>Menampilkan 1-5 dari 24</span>
            <div class="flex items-center gap-2">
                <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-surface border border-hairline disabled:opacity-50 shadow-sm" disabled>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                </button>
                <button class="w-8 h-8 rounded-lg flex items-center justify-center bg-brand-600 text-white font-semibold shadow-sm">1</button>
                <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-surface border border-transparent hover:border-hairline transition-colors">2</button>
                <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-surface border border-transparent hover:border-hairline transition-colors">3</button>
                <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-surface border border-hairline shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                </button>
            </div>
        </div>

    </div>

    <!-- Right Drawer Panel (Buat Pengumuman) -->
    <!-- Position absolute or fixed to overlay properly over the content since the parent is flex-col -->
    <div id="panelBuatPengumuman" class="fixed inset-y-0 right-0 z-50 hidden w-full sm:w-[460px] bg-surface border-l border-hairline shadow-2xl flex-col h-full overflow-hidden transform transition-transform">
        <!-- Panel Header -->
        <div class="p-6 border-b border-hairline flex items-start justify-between bg-surface z-10 shrink-0">
            <div>
                <h2 class="text-xl font-bold text-ink mb-1">Buat Pengumuman</h2>
                <p class="text-[13px] text-muted leading-relaxed">Sebarkan informasi penting ke audiens target.</p>
            </div>
            <button onclick="const p = document.getElementById('panelBuatPengumuman'); p.classList.add('hidden'); p.classList.remove('flex');" class="text-muted hover:text-ink p-1 -mr-2 transition-colors rounded-lg hover:bg-canvas">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>

        <!-- Panel Content -->
        <div class="flex-1 overflow-y-auto p-6 space-y-6 bg-surface">
            
            <div class="space-y-1.5">
                <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Judul Pengumuman</label>
                <input type="text" placeholder="Masukkan judul..." class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink placeholder-muted">
            </div>

            <div class="space-y-1.5">
                <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Isi Pengumuman</label>
                <textarea placeholder="Tuliskan pesan Anda di sini..." rows="6" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink placeholder-muted resize-none"></textarea>
            </div>

            <div class="space-y-1.5">
                <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Target Audiens</label>
                <div class="relative">
                    <select class="appearance-none w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink">
                        <option value="" disabled selected>Pilih target audiens</option>
                        <option value="all">Semua Pegawai</option>
                        <option value="dept">Departemen Tertentu</option>
                        <option value="role">Role Tertentu</option>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-4 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
                </div>
            </div>

            <div class="space-y-1.5">
                <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Status / Waktu Rilis</label>
                <div class="flex bg-canvas p-1 rounded-xl">
                    <button class="flex-1 py-1.5 text-sm font-bold bg-surface text-brand-600 rounded-lg shadow-sm">
                        Terbitkan
                    </button>
                    <button class="flex-1 py-1.5 text-sm font-medium text-muted hover:text-ink rounded-lg transition-colors">
                        Jadwalkan
                    </button>
                    <button class="flex-1 py-1.5 text-sm font-medium text-muted hover:text-ink rounded-lg transition-colors">
                        Simpan Draft
                    </button>
                </div>
            </div>
            
            <!-- Toggle Checkbox -->
            <label class="flex items-start gap-3 cursor-pointer group mt-2">
                <div class="relative flex items-start mt-0.5">
                    <input type="checkbox" class="peer sr-only">
                    <div class="w-5 h-5 rounded border border-hairline bg-surface peer-checked:bg-brand-600 peer-checked:border-brand-600 transition-colors"></div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 opacity-0 peer-checked:opacity-100 transition-opacity"><path d="M20 6 9 17l-5-5"/></svg>
                </div>
                <div>
                    <div class="text-sm font-bold text-ink group-hover:text-brand-600 transition-colors">Tandai sebagai Penting</div>
                    <div class="text-xs text-muted mt-0.5">Pengumuman akan disematkan di paling atas.</div>
                </div>
            </label>

        </div>

        <!-- Panel Footer -->
        <div class="p-6 border-t border-hairline bg-surface flex items-center justify-end gap-3 shrink-0">
            <button onclick="const p = document.getElementById('panelBuatPengumuman'); p.classList.add('hidden'); p.classList.remove('flex');" class="px-6 py-2.5 rounded-xl text-sm font-bold text-ink bg-surface border border-hairline hover:bg-canvas transition-colors w-full sm:w-auto">
                Batal
            </button>
            <button class="px-6 py-2.5 rounded-xl text-sm font-bold bg-brand-600 text-white hover:bg-brand-700 shadow-sm transition-colors w-full sm:w-auto flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2 11 13"/><path d="M22 2 15 22 11 13 2 9 22 2z"/></svg>
                Terbitkan
            </button>
        </div>
    </div>
</div>
@endsection
