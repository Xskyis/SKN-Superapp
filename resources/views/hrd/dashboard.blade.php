@extends('layouts.app')

@section('title', 'Dashboard HRD - SKN Superapp')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    
    <!-- Header Area -->
    <div class="flex items-end justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-ink mb-1">Dashboard HRD</h1>
            <p class="text-muted">Ringkasan kondisi organisasi & status tenaga kerja.</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="flex items-center gap-2 bg-surface border border-hairline px-4 py-2.5 rounded-xl text-sm font-medium text-ink shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-muted"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                24 Okt 2023
            </div>
            <button class="flex items-center gap-2 bg-surface border border-brand-600 text-brand-600 px-4 py-2.5 rounded-xl text-sm font-medium hover:bg-brand-50 transition-colors shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                Ekspor Laporan
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-4 gap-6">
        <!-- Total Pegawai -->
        <div class="bg-surface rounded-2xl p-6 shadow-sm border border-hairline flex flex-col justify-between h-40">
            <div class="flex items-start justify-between">
                <div class="w-12 h-12 rounded-xl bg-brand-50 flex items-center justify-center text-brand-600">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div class="flex items-center gap-1 text-success text-sm font-semibold">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
                    +2.4%
                </div>
            </div>
            <div>
                <p class="text-sm font-medium text-muted mb-1">Total Pegawai</p>
                <p class="text-4xl font-bold text-ink num">150</p>
            </div>
        </div>

        <!-- Hadir Hari Ini -->
        <div class="bg-surface rounded-2xl p-6 shadow-sm border border-hairline flex flex-col justify-between h-40">
            <div class="flex items-start justify-between">
                <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center text-success">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/></svg>
                </div>
                <span class="px-2.5 py-1 bg-green-50 text-success text-xs font-bold rounded border border-green-100">AKTIF</span>
            </div>
            <div>
                <p class="text-sm font-medium text-muted mb-1">Hadir Hari Ini</p>
                <p class="text-4xl font-bold text-ink num">142</p>
            </div>
        </div>

        <!-- Cuti/Izin -->
        <div class="bg-surface rounded-2xl p-6 shadow-sm border border-hairline flex flex-col justify-between h-40">
            <div class="flex items-start justify-between">
                <div class="w-12 h-12 rounded-xl bg-yellow-50 flex items-center justify-center text-warning">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="m9 16 2 2 4-4"/></svg>
                </div>
                <span class="px-2.5 py-1 bg-yellow-50 text-warning text-xs font-bold rounded border border-yellow-100">TIDAK BERTUGAS</span>
            </div>
            <div>
                <p class="text-sm font-medium text-muted mb-1">Cuti/Izin</p>
                <p class="text-4xl font-bold text-ink num">5</p>
            </div>
        </div>

        <!-- Pengajuan Menunggu -->
        <div class="bg-surface rounded-2xl p-6 shadow-sm border border-hairline flex flex-col justify-between h-40 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-red-50 rounded-full blur-3xl -translate-y-1/2 translate-x-1/4"></div>
            <div class="flex items-start justify-between relative z-10">
                <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center text-danger border border-red-100">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><line x1="12" x2="12" y1="14" y2="18"/><line x1="12" x2="12" y1="12" y2="12.01"/></svg>
                </div>
                <span class="px-2.5 py-1 bg-red-50 text-danger text-xs font-bold rounded border border-red-100">PERLU TINDAKAN</span>
            </div>
            <div class="relative z-10">
                <p class="text-sm font-medium text-muted mb-1">Pengajuan Menunggu</p>
                <div class="flex items-center gap-3">
                    <p class="text-4xl font-bold text-ink num">3</p>
                    <span class="px-2 py-0.5 bg-danger text-white text-[10px] font-bold rounded-full">Baru</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Middle Section: Chart & Table -->
    <div class="grid grid-cols-12 gap-6">
        
        <!-- Chart Area -->
        <div class="col-span-4 bg-surface rounded-2xl p-6 shadow-sm border border-hairline">
            <div class="flex items-center justify-between mb-8">
                <h3 class="font-bold text-ink text-lg">Ringkasan Kehadiran</h3>
                <button class="text-muted hover:text-ink"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"/><circle cx="12" cy="5" r="1"/><circle cx="12" cy="19" r="1"/></svg></button>
            </div>
            
            <div class="flex justify-center mb-8 relative">
                <!-- Circular Chart Mockup -->
                <div class="w-48 h-48 rounded-full border-[16px] border-hairline relative">
                    <!-- Segment 1: Tepat Waktu (Green) - ~85% -->
                    <div class="absolute inset-[-16px] rounded-full border-[16px] border-transparent border-t-success border-r-success border-b-success transform rotate-45"></div>
                    <!-- Segment 2: Terlambat (Yellow) - ~10% -->
                    <div class="absolute inset-[-16px] rounded-full border-[16px] border-transparent border-l-warning transform -rotate-45" style="clip-path: polygon(0 0, 50% 0, 50% 50%, 0 50%);"></div>
                    <!-- Segment 3: Tugas Luar (Blue) - ~5% -->
                    <div class="absolute inset-[-16px] rounded-full border-[16px] border-transparent border-l-info transform -rotate-[75deg]" style="clip-path: polygon(0 0, 50% 0, 50% 50%, 0 50%);"></div>
                    
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-4xl font-bold text-ink num">142</span>
                        <span class="text-sm font-medium text-muted">Hadir</span>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-2.5 h-2.5 rounded-full bg-success"></div>
                        <span class="text-sm font-medium text-muted">Tepat Waktu</span>
                    </div>
                    <span class="font-bold text-ink num">120</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-2.5 h-2.5 rounded-full bg-warning"></div>
                        <span class="text-sm font-medium text-muted">Terlambat</span>
                    </div>
                    <span class="font-bold text-ink num">12</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-2.5 h-2.5 rounded-full bg-info"></div>
                        <span class="text-sm font-medium text-muted">Tugas Luar</span>
                    </div>
                    <span class="font-bold text-ink num">10</span>
                </div>
            </div>
        </div>

        <!-- Table Area -->
        <div class="col-span-8 bg-surface rounded-2xl p-0 shadow-sm border border-hairline flex flex-col">
            <div class="flex items-center justify-between p-6 border-b border-hairline">
                <h3 class="font-bold text-ink text-lg">Antrian Verifikasi</h3>
                <a href="#" class="text-sm font-semibold text-brand-600 hover:text-brand-700">Lihat Semua</a>
            </div>
            
            <div class="flex-1 overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-xs font-semibold text-muted border-b border-hairline uppercase tracking-wider">
                            <th class="py-4 px-6 font-semibold">Pegawai</th>
                            <th class="py-4 px-6 font-semibold">Jenis</th>
                            <th class="py-4 px-6 font-semibold">Tanggal</th>
                            <th class="py-4 px-6 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <!-- Row 1 -->
                        <tr class="border-b border-hairline last:border-0 hover:bg-canvas transition-colors">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name=Ahmad+Subarjo&background=random" alt="Ahmad" class="w-10 h-10 rounded-lg">
                                    <div>
                                        <div class="font-semibold text-ink">Ahmad Subarjo</div>
                                        <div class="text-xs text-muted">Dept. Teknik</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-50 text-warning">Sakit</span>
                            </td>
                            <td class="py-4 px-6 text-muted font-medium num">24 Okt 2023</td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button class="px-4 py-1.5 bg-green-50 text-success text-xs font-semibold rounded-lg hover:bg-green-100 transition-colors">Setujui</button>
                                    <button class="px-4 py-1.5 bg-white border border-danger text-danger text-xs font-semibold rounded-lg hover:bg-red-50 transition-colors">Tolak</button>
                                </div>
                            </td>
                        </tr>
                        <!-- Row 2 -->
                        <tr class="border-b border-hairline last:border-0 hover:bg-canvas transition-colors">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name=Siti+Aminah&background=random" alt="Siti" class="w-10 h-10 rounded-lg">
                                    <div>
                                        <div class="font-semibold text-ink">Siti Aminah</div>
                                        <div class="text-xs text-muted">Desain Produk</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-info">Tugas Luar</span>
                            </td>
                            <td class="py-4 px-6 text-muted font-medium num">25 Okt 2023</td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button class="px-4 py-1.5 bg-green-50 text-success text-xs font-semibold rounded-lg hover:bg-green-100 transition-colors">Setujui</button>
                                    <button class="px-4 py-1.5 bg-white border border-danger text-danger text-xs font-semibold rounded-lg hover:bg-red-50 transition-colors">Tolak</button>
                                </div>
                            </td>
                        </tr>
                        <!-- Row 3 -->
                        <tr class="border-b border-hairline last:border-0 hover:bg-canvas transition-colors">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name=Budi+Santoso&background=random" alt="Budi" class="w-10 h-10 rounded-lg">
                                    <div>
                                        <div class="font-semibold text-ink">Budi Santoso</div>
                                        <div class="text-xs text-muted">Umum</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-indigo-50 text-indigo-600">Koreksi</span>
                            </td>
                            <td class="py-4 px-6 text-muted font-medium num">24 Okt 2023</td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <button class="px-4 py-1.5 bg-green-50 text-success text-xs font-semibold rounded-lg hover:bg-green-100 transition-colors">Setujui</button>
                                    <button class="px-4 py-1.5 bg-white border border-danger text-danger text-xs font-semibold rounded-lg hover:bg-red-50 transition-colors">Tolak</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Bottom Action Cards -->
    <div class="grid grid-cols-6 gap-4">
        <button class="bg-surface border border-hairline rounded-2xl p-6 flex flex-col items-center justify-center gap-3 hover:bg-canvas hover:border-brand-200 transition-all group">
            <div class="text-muted group-hover:text-brand-600 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/></svg>
            </div>
            <span class="text-sm font-semibold text-ink text-center">Tambah<br>Pegawai</span>
        </button>

        <button class="bg-surface border border-hairline rounded-2xl p-6 flex flex-col items-center justify-center gap-3 hover:bg-canvas hover:border-brand-200 transition-all group">
            <div class="text-muted group-hover:text-brand-600 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m12 22-7-3.5v-6c0-4.3 3.6-7.5 7-10 3.4 2.5 7 5.7 7 10v6z"/><path d="m9 12 2 2 4-4"/></svg>
            </div>
            <span class="text-sm font-semibold text-ink text-center">Verifikasi</span>
        </button>

        <button class="bg-surface border border-hairline rounded-2xl p-6 flex flex-col items-center justify-center gap-3 hover:bg-canvas hover:border-brand-200 transition-all group">
            <div class="text-muted group-hover:text-brand-600 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/><line x1="10" x2="8" y1="9" y2="9"/></svg>
            </div>
            <span class="text-sm font-semibold text-ink text-center">Penugasan</span>
        </button>

        <button class="bg-surface border border-hairline rounded-2xl p-6 flex flex-col items-center justify-center gap-3 hover:bg-canvas hover:border-brand-200 transition-all group">
            <div class="text-muted group-hover:text-brand-600 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M11.692 8.718a2.5 2.5 0 0 1 3.585-2.653l6.545 3.09c.81.383.81 1.542 0 1.926l-6.545 3.09a2.5 2.5 0 0 1-3.585-2.653V8.718Z"/><path d="M5 8h4v8H5z"/><path d="M7 16v4"/></svg>
            </div>
            <span class="text-sm font-semibold text-ink text-center">Pengumuman</span>
        </button>

        <button class="bg-surface border border-hairline rounded-2xl p-6 flex flex-col items-center justify-center gap-3 hover:bg-canvas hover:border-brand-200 transition-all group">
            <div class="text-muted group-hover:text-brand-600 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="m9 16 2 2 4-4"/></svg>
            </div>
            <span class="text-sm font-semibold text-ink text-center">Rekap<br>Kehadiran</span>
        </button>

        <button class="bg-surface border border-hairline rounded-2xl p-6 flex flex-col items-center justify-center gap-3 hover:bg-canvas hover:border-brand-200 transition-all group">
            <div class="text-muted group-hover:text-brand-600 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" x2="12.01" y1="17" y2="17"/></svg>
            </div>
            <span class="text-sm font-semibold text-ink text-center">Pusat Bantuan</span>
        </button>
    </div>

</div>
@endsection
