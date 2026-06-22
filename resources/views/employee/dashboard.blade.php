@extends('layouts.employee')

@section('title', 'Dashboard Pegawai - SKN Superapp')

@section('content')
<div class="flex flex-col gap-6 h-full min-h-0">
    
    <!-- Quick Access Cards (Top Row) -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 shrink-0">
        <a href="/employee/absensi" class="bg-surface border border-hairline rounded-2xl p-5 shadow-sm flex flex-col items-center justify-center gap-3 hover:border-brand-300 hover:shadow-md transition-all group">
            <div class="w-12 h-12 bg-brand-50 text-brand-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="M8 14h.01"/><path d="M12 14h.01"/><path d="M16 14h.01"/><path d="M8 18h.01"/><path d="M12 18h.01"/><path d="M16 18h.01"/></svg>
            </div>
            <span class="font-bold text-ink text-sm">Absensi</span>
        </a>
        <a href="/employee/pengajuan" class="bg-surface border border-hairline rounded-2xl p-5 shadow-sm flex flex-col items-center justify-center gap-3 hover:border-brand-300 hover:shadow-md transition-all group">
            <div class="w-12 h-12 bg-brand-50 text-brand-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><circle cx="10" cy="13" r="2"/><path d="m14 17-4-4"/></svg>
            </div>
            <span class="font-bold text-ink text-sm">Pengajuan</span>
        </a>
        <a href="/employee/slip-gaji" class="bg-surface border border-hairline rounded-2xl p-5 shadow-sm flex flex-col items-center justify-center gap-3 hover:border-brand-300 hover:shadow-md transition-all group">
            <div class="w-12 h-12 bg-brand-50 text-brand-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/></svg>
            </div>
            <span class="font-bold text-ink text-sm">Slip Gaji</span>
        </a>
        <a href="/employee/penugasan" class="bg-surface border border-hairline rounded-2xl p-5 shadow-sm flex flex-col items-center justify-center gap-3 hover:border-brand-300 hover:shadow-md transition-all group">
            <div class="w-12 h-12 bg-brand-50 text-brand-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M9 15h6"/><path d="M9 11h6"/></svg>
            </div>
            <span class="font-bold text-ink text-sm">Penugasan</span>
        </a>
        <a href="/employee/pengumuman" class="bg-surface border border-hairline rounded-2xl p-5 shadow-sm flex flex-col items-center justify-center gap-3 hover:border-brand-300 hover:shadow-md transition-all group">
            <div class="w-12 h-12 bg-brand-50 text-brand-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/><line x1="10" x2="8" y1="9" y2="9"/></svg>
            </div>
            <span class="font-bold text-ink text-sm">Pengumuman</span>
        </a>
    </div>

    <!-- Main Dashboard Grids -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 flex-1 overflow-y-auto pb-4 pr-1">
        
        <!-- Left Column: Absensi & Pengajuan -->
        <div class="xl:col-span-2 space-y-6">
            
            <!-- Absensi Hari Ini -->
            <div class="bg-surface border border-hairline rounded-3xl p-6 shadow-sm">
                <div class="flex items-start justify-between mb-2">
                    <div>
                        <h2 class="text-xl font-bold text-ink mb-1">Absensi Hari Ini</h2>
                        <p class="text-sm text-muted">Senin, 24 Mei 2024</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 text-xs font-bold uppercase tracking-widest border border-emerald-100">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        Tepat Waktu
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6">
                    <div class="bg-canvas border border-hairline rounded-2xl p-4 flex gap-4 items-center">
                        <div class="w-10 h-10 bg-surface rounded-xl border border-hairline flex items-center justify-center shrink-0 text-brand-600 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" x2="3" y1="12" y2="12"/></svg>
                        </div>
                        <div>
                            <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-0.5">Check In</div>
                            <div class="font-bold text-ink flex items-baseline gap-1">
                                <span class="text-lg num">08:24</span>
                                <span class="text-xs text-muted font-medium">(HQ - Jakarta)</span>
                            </div>
                        </div>
                    </div>
                    
                    <a href="#" class="bg-brand-50/50 border border-brand-100 border-dashed rounded-2xl p-4 flex gap-4 items-center hover:bg-brand-50 transition-colors group cursor-pointer">
                        <div class="w-10 h-10 bg-surface rounded-xl border border-hairline flex items-center justify-center shrink-0 text-muted group-hover:text-brand-600 shadow-sm transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                        </div>
                        <div>
                            <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-0.5">Check Out</div>
                            <div class="font-bold text-brand-600 flex items-center gap-1">
                                Set Check Out 
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="group-hover:translate-x-1 transition-transform"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="mt-8">
                    <div class="flex justify-between items-end mb-2">
                        <div class="text-sm font-bold text-ink">Jam Kerja Hari Ini</div>
                        <div class="text-xs font-semibold text-muted num">7j 36m / 8j 00m</div>
                    </div>
                    <div class="w-full bg-canvas rounded-full h-2.5 mb-2 overflow-hidden border border-hairline">
                        <div class="bg-brand-600 h-2.5 rounded-full" style="width: 95%"></div>
                    </div>
                    <div class="flex items-center gap-1.5 text-xs text-muted mt-3 font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/><rect x="8" y="8" width="8" height="8" rx="2"/></svg>
                        Kemiripan Wajah: <span class="text-emerald-500 font-bold num">87%</span>
                    </div>
                </div>
            </div>

            <!-- Pengajuan Saya -->
            <div class="bg-surface border border-hairline rounded-3xl p-6 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-ink">Pengajuan Saya</h2>
                    <a href="/employee/pengajuan" class="text-sm font-bold text-brand-600 hover:text-brand-700 transition-colors">Lihat Semua</a>
                </div>

                <div class="space-y-4">
                    <!-- Item 1 -->
                    <div class="flex items-center justify-between py-2 group">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="m9 16 2 2 4-4"/></svg>
                            </div>
                            <div>
                                <div class="font-bold text-ink group-hover:text-brand-600 transition-colors">Cuti Tahunan</div>
                                <div class="text-xs text-muted font-medium mt-0.5">15 - 16 Mei (2 Hari)</div>
                            </div>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-widest bg-emerald-50 text-emerald-600">
                            Disetujui
                        </span>
                    </div>
                    <hr class="border-hairline">
                    
                    <!-- Item 2 -->
                    <div class="flex items-center justify-between py-2 group">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-amber-50 text-amber-500 flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.5 20.4a2 2 0 0 0 2.98 0l1.83-2.03a2 2 0 0 1 2.98 0l1.83 2.03a2 2 0 0 0 2.98 0L21 18.5V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12.5l2.08 1.83Z"/><path d="M9 10h6"/><path d="M12 7v6"/></svg>
                            </div>
                            <div>
                                <div class="font-bold text-ink group-hover:text-brand-600 transition-colors">Sakit</div>
                                <div class="text-xs text-muted font-medium mt-0.5">20 Mei (1 Hari)</div>
                            </div>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-widest bg-amber-50 text-amber-600">
                            Menunggu
                        </span>
                    </div>
                    <hr class="border-hairline">

                    <!-- Item 3 -->
                    <div class="flex items-center justify-between py-2 group">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-danger/10 text-danger flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/><path d="m15 9-6 6"/></svg>
                            </div>
                            <div>
                                <div class="font-bold text-ink group-hover:text-brand-600 transition-colors">Lembur Weekend</div>
                                <div class="text-xs text-muted font-medium mt-0.5">22 Mei (5 Jam)</div>
                            </div>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-widest bg-danger/10 text-danger">
                            Ditolak
                        </span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Column: THP, Cuti, Pengumuman -->
        <div class="space-y-6">
            
            <!-- THP Card -->
            <div class="bg-[#0F2A54] rounded-3xl p-6 shadow-md relative overflow-hidden text-white flex flex-col h-auto min-h-[300px]">
                <!-- Decorative background elements -->
                <svg xmlns="http://www.w3.org/2000/svg" width="160" height="160" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="absolute -right-8 -top-8 text-white/5 pointer-events-none"><rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/></svg>

                <div class="flex items-start justify-between mb-4 relative z-10">
                    <div class="text-sm font-medium text-white/80">Total THP (Mei)</div>
                    <div class="p-1.5 bg-white/10 rounded-lg text-white/80">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                    </div>
                </div>

                <div class="text-3xl font-bold mb-6 num relative z-10">Rp10.450.000</div>

                <div class="space-y-3 flex-1 border-t border-white/10 pt-4 relative z-10">
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-white/70">Gaji Pokok</span>
                        <span class="font-bold num">Rp8.500.000</span>
                    </div>
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-white/70">Honor Lembur</span>
                        <span class="font-bold num">Rp2.150.000</span>
                    </div>
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-white/70">Tunjangan</span>
                        <span class="font-bold num">Rp1.800.000</span>
                    </div>
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-white/70">Potongan</span>
                        <span class="font-bold text-red-400 num">-Rp2.000.000</span>
                    </div>
                </div>

                <div class="mt-6 pt-4 relative z-10">
                    <button class="w-full bg-white/10 hover:bg-white/20 text-white border border-white/20 px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors flex items-center justify-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                        Unduh Slip
                    </button>
                </div>
            </div>

            <!-- Sisa Cuti -->
            <div class="bg-surface border border-hairline rounded-3xl p-6 shadow-sm">
                <h2 class="font-bold text-ink mb-6">Sisa Cuti</h2>
                
                <div class="flex items-center gap-6">
                    <!-- Circular Chart representation -->
                    <div class="relative w-20 h-20 shrink-0">
                        <svg class="w-20 h-20 transform -rotate-90" viewBox="0 0 36 36">
                            <!-- Background Circle -->
                            <path class="stroke-canvas" stroke-width="4" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            <!-- Progress Circle (50%) -->
                            <path class="stroke-brand-600" stroke-width="4" stroke-linecap="round" stroke-dasharray="50, 100" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-xl font-bold text-ink num leading-none">6</span>
                            <span class="text-[8px] font-bold text-muted uppercase tracking-widest mt-0.5">Hari</span>
                        </div>
                    </div>

                    <div>
                        <div class="font-bold text-ink text-sm mb-1 num">6/12 Hari</div>
                        <p class="text-xs text-muted leading-relaxed">Sisa kuota cuti tahunan siklus 2024.</p>
                    </div>
                </div>
            </div>

            <!-- Pengumuman Terbaru -->
            <div class="bg-surface border border-hairline rounded-3xl p-6 shadow-sm">
                <h2 class="font-bold text-ink mb-5">Pengumuman Terbaru</h2>
                
                <div class="space-y-4">
                    <div class="group cursor-pointer">
                        <h3 class="text-sm font-bold text-ink group-hover:text-brand-600 transition-colors mb-1 leading-tight">Kebijakan WFH Baru Juni 2024</h3>
                        <p class="text-[11px] text-muted font-medium">2 jam yang lalu • HR Internal</p>
                    </div>
                    <hr class="border-hairline">
                    <div class="group cursor-pointer">
                        <h3 class="text-sm font-bold text-ink group-hover:text-brand-600 transition-colors mb-1 leading-tight">Maintenance SKN Portal Minggu Ini</h3>
                        <p class="text-[11px] text-muted font-medium">Kemarin • IT Support</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
