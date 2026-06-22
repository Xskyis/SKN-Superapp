@extends('layouts.app')

@section('title', 'Absensi - SKN Superapp')

@section('content')
<div class="flex flex-col xl:flex-row h-full gap-4 md:gap-6">
    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-ink mb-1">Absensi</h1>
                <p class="text-muted">Rekap kehadiran & koreksi seluruh pegawai.</p>
            </div>
            <div class="flex items-center gap-3">
                <button class="flex items-center gap-2 bg-surface border border-hairline px-4 py-2.5 rounded-xl text-sm font-semibold text-ink hover:bg-canvas transition-colors shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-brand-600"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                    Hari Ini
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-muted ml-1"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <button class="flex items-center gap-2 bg-brand-50 border border-brand-100 px-4 py-2.5 rounded-xl text-sm font-semibold text-brand-700 hover:bg-brand-100 transition-colors shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                    Ekspor
                </button>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-4 mb-6">
            <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex flex-col justify-center">
                <div class="text-xs font-semibold text-muted mb-2 uppercase tracking-wide">Hadir</div>
                <div class="flex items-baseline gap-2">
                    <div class="text-4xl font-bold text-ink num">142</div>
                    <div class="bg-green-50 text-success text-[10px] font-bold px-1.5 py-0.5 rounded flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="mr-0.5"><path d="m18 15-6-6-6 6"/></svg>
                        4%
                    </div>
                </div>
            </div>
            <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex flex-col justify-center">
                <div class="text-xs font-semibold text-muted mb-2 uppercase tracking-wide">Tepat Waktu</div>
                <div class="text-4xl font-bold text-success num">120</div>
            </div>
            <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex flex-col justify-center">
                <div class="text-xs font-semibold text-muted mb-2 uppercase tracking-wide">Terlambat</div>
                <div class="text-4xl font-bold text-warning num">12</div>
            </div>
            <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex flex-col justify-center">
                <div class="text-xs font-semibold text-muted mb-2 uppercase tracking-wide">Tugas Luar</div>
                <div class="text-4xl font-bold text-info num">10</div>
            </div>
            <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex flex-col justify-center relative">
                <div class="text-xs font-semibold text-muted mb-2 uppercase tracking-wide">Tidak Hadir</div>
                <div class="text-4xl font-bold text-danger num">8</div>
                <div class="absolute right-3 bottom-3 flex items-center bg-red-50 text-danger text-[10px] font-bold px-2 py-1 rounded-full border border-red-100">
                    Anomali: 3
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-1"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="flex flex-col xl:flex-row xl:items-center gap-3 mb-6 bg-surface p-3 xl:p-2 rounded-2xl border border-hairline shadow-sm">
            <div class="relative flex-1 w-full xl:max-w-sm">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" placeholder="Cari nama / NIK..." class="w-full bg-canvas xl:bg-transparent rounded-xl xl:rounded-none border-none py-2 pl-9 pr-3 text-sm focus:ring-0 outline-none text-ink placeholder-muted">
            </div>
            <div class="hidden xl:block w-px h-6 bg-hairline mx-1"></div>
            
            <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 xl:gap-0 w-full xl:w-auto">
                <div class="relative flex-1 sm:flex-none bg-canvas xl:bg-transparent rounded-xl xl:rounded-none">
                    <select class="appearance-none w-full bg-transparent py-2 pl-3 pr-8 text-sm focus:ring-0 outline-none text-ink cursor-pointer font-medium">
                        <option value="">Departemen</option>
                        <option value="IT">Teknologi Informasi</option>
                        <option value="Ops">Operasional</option>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
                </div>
                <div class="hidden xl:block w-px h-6 bg-hairline mx-1"></div>
                <div class="relative flex-1 sm:flex-none bg-canvas xl:bg-transparent rounded-xl xl:rounded-none">
                    <select class="appearance-none w-full bg-transparent py-2 pl-3 pr-8 text-sm focus:ring-0 outline-none text-ink cursor-pointer font-medium">
                        <option value="">Status</option>
                        <option value="Tepat Waktu">Tepat Waktu</option>
                        <option value="Terlambat">Terlambat</option>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
                </div>
                <div class="hidden xl:block w-px h-6 bg-hairline mx-1"></div>
                <div class="relative flex-1 sm:flex-none bg-canvas xl:bg-transparent rounded-xl xl:rounded-none min-w-[120px]">
                    <select class="appearance-none w-full bg-transparent py-2 pl-3 pr-8 text-sm focus:ring-0 outline-none text-ink cursor-pointer font-medium">
                        <option value="">Lokasi</option>
                        <option value="HO">Head Office</option>
                        <option value="Pabrik">Pabrik</option>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
                </div>
            </div>
            
            <div class="xl:ml-auto flex items-center justify-between xl:justify-end gap-4 w-full xl:w-auto px-1 xl:px-0 pt-2 xl:pt-0 border-t xl:border-t-0 border-hairline mt-2 xl:mt-0 xl:pr-2">
                <label class="flex items-center gap-2 cursor-pointer">
                    <div class="relative">
                        <input type="checkbox" class="sr-only peer">
                        <div class="w-9 h-5 bg-hairline rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-brand-600"></div>
                    </div>
                    <span class="text-sm font-semibold text-ink">Hanya anomali</span>
                </label>
                <button class="text-sm font-medium text-muted hover:text-ink transition-colors">Reset</button>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-surface border border-hairline rounded-2xl flex-1 overflow-hidden flex flex-col shadow-sm">
            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-canvas sticky top-0 z-10 border-b border-hairline">
                        <tr class="text-[11px] font-bold text-muted uppercase tracking-widest">
                            <th class="py-4 px-5">Pegawai</th>
                            <th class="py-4 px-4">Tanggal</th>
                            <th class="py-4 px-4">Check-In</th>
                            <th class="py-4 px-4">Check-Out</th>
                            <th class="py-4 px-4">Lokasi</th>
                            <th class="py-4 px-4">Skor Wajah</th>
                            <th class="py-4 px-4">Status</th>
                            <th class="py-4 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-hairline">
                        <!-- Row 1: Budi Santoso -->
                        <tr class="hover:bg-canvas transition-colors cursor-pointer bg-brand-50/30">
                            <td class="py-3 px-5">
                                <div class="flex items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name=Budi+Santoso&background=1E2A32&color=fff" alt="Budi" class="w-10 h-10 rounded-full">
                                    <div>
                                        <div class="font-bold text-ink text-sm">Budi Santoso</div>
                                        <div class="text-[11px] text-muted flex items-center gap-1 mt-0.5">
                                            <span>NIK:</span>
                                            <span class="num">20230104</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-ink">24 Okt<br>2023</td>
                            <td class="py-3 px-4 font-semibold text-ink num">07:55</td>
                            <td class="py-3 px-4 font-semibold text-ink num">17:05</td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md bg-green-50 text-success text-[11px] font-bold">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                    Dalam radius
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-1.5 bg-hairline rounded-full overflow-hidden">
                                        <div class="h-full bg-success rounded-full" style="width: 94%"></div>
                                    </div>
                                    <span class="text-xs font-bold text-ink num">94%</span>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-green-50 text-success text-[10px] font-extrabold uppercase tracking-wider">Tepat Waktu</span>
                            </td>
                            <td class="py-3 px-5 text-right">
                                <!-- Action button if needed, empty in mockup row 1 -->
                            </td>
                        </tr>

                        <!-- Row 2: Sari Wijaya -->
                        <tr class="hover:bg-canvas transition-colors">
                            <td class="py-3 px-5">
                                <div class="flex items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name=Sari+Wijaya&background=random" alt="Sari" class="w-10 h-10 rounded-full border border-hairline">
                                    <div>
                                        <div class="font-bold text-ink text-sm">Sari Wijaya</div>
                                        <div class="text-[11px] text-muted flex items-center gap-1 mt-0.5">
                                            <span>NIK:</span>
                                            <span class="num">20230211</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-ink">24 Okt<br>2023</td>
                            <td class="py-3 px-4 font-semibold text-danger num">08:12</td>
                            <td class="py-3 px-4 font-semibold text-ink num">17:01</td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md bg-green-50 text-success text-[11px] font-bold">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                    Dalam radius
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-1.5 bg-hairline rounded-full overflow-hidden">
                                        <div class="h-full bg-success rounded-full" style="width: 87%"></div>
                                    </div>
                                    <span class="text-xs font-bold text-ink num">87%</span>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-orange-50 text-warning text-[10px] font-extrabold uppercase tracking-wider">Terlambat</span>
                            </td>
                            <td class="py-3 px-5 text-right"></td>
                        </tr>

                        <!-- Row 3: Agus Prayoga -->
                        <tr class="hover:bg-canvas transition-colors">
                            <td class="py-3 px-5">
                                <div class="flex items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name=Agus+Prayoga&background=random" alt="Agus" class="w-10 h-10 rounded-full border border-hairline">
                                    <div>
                                        <div class="font-bold text-ink text-sm">Agus Prayoga</div>
                                        <div class="text-[11px] text-muted flex items-center gap-1 mt-0.5">
                                            <span>NIK:</span>
                                            <span class="num">20220801</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-ink">24 Okt<br>2023</td>
                            <td class="py-3 px-4 font-semibold text-ink num">08:00</td>
                            <td class="py-3 px-4 font-semibold text-muted num">—</td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md bg-red-50 text-danger text-[11px] font-bold">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                    Luar radius
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2 text-danger">
                                    <div class="w-8 h-1.5 bg-hairline rounded-full overflow-hidden">
                                        <div class="h-full bg-danger rounded-full" style="width: 38%"></div>
                                    </div>
                                    <span class="text-xs font-bold num">38%</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex flex-col gap-1 items-start">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-red-50 text-danger text-[10px] font-extrabold uppercase tracking-wider">Anomali</span>
                                    <span class="text-[10px] text-danger font-medium leading-tight">Skor wajah<br>rendah</span>
                                </div>
                            </td>
                            <td class="py-3 px-5 text-right"></td>
                        </tr>

                        <!-- Row 4: Rendi Pratama -->
                        <tr class="hover:bg-canvas transition-colors">
                            <td class="py-3 px-5">
                                <div class="flex items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name=Rendi+Pratama&background=random" alt="Rendi" class="w-10 h-10 rounded-full border border-hairline">
                                    <div>
                                        <div class="font-bold text-ink text-sm">Rendi Pratama</div>
                                        <div class="text-[11px] text-muted flex items-center gap-1 mt-0.5">
                                            <span>NIK:</span>
                                            <span class="num">20230501</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-ink">24 Okt<br>2023</td>
                            <td class="py-3 px-4 font-semibold text-ink num">08:30</td>
                            <td class="py-3 px-4 font-semibold text-ink num">17:30</td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md bg-blue-50 text-info text-[11px] font-bold">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                                    Client Site
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-1.5 bg-hairline rounded-full overflow-hidden">
                                        <div class="h-full bg-success rounded-full" style="width: 91%"></div>
                                    </div>
                                    <span class="text-xs font-bold text-ink num">91%</span>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-blue-50 text-info text-[10px] font-extrabold uppercase tracking-wider">Tugas Luar</span>
                            </td>
                            <td class="py-3 px-5 text-right"></td>
                        </tr>
                        
                        <!-- Row 5: Dina Marlina -->
                        <tr class="hover:bg-canvas transition-colors">
                            <td class="py-3 px-5">
                                <div class="flex items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name=Dina+Marlina&background=random" alt="Dina" class="w-10 h-10 rounded-full border border-hairline">
                                    <div>
                                        <div class="font-bold text-ink text-sm">Dina Marlina</div>
                                        <div class="text-[11px] text-muted flex items-center gap-1 mt-0.5">
                                            <span>NIK:</span>
                                            <span class="num">20210745</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-ink">24 Okt<br>2023</td>
                            <td class="py-3 px-4 font-semibold text-ink num">07:42</td>
                            <td class="py-3 px-4 font-semibold text-ink num">17:15</td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md bg-green-50 text-success text-[11px] font-bold">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                    Dalam radius
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-1.5 bg-hairline rounded-full overflow-hidden">
                                        <div class="h-full bg-success rounded-full" style="width: 98%"></div>
                                    </div>
                                    <span class="text-xs font-bold text-ink num">98%</span>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-green-50 text-success text-[10px] font-extrabold uppercase tracking-wider">Tepat Waktu</span>
                            </td>
                            <td class="py-3 px-5 text-right"></td>
                        </tr>
                        
                        <!-- Row 6: Eko Kurniawan -->
                        <tr class="hover:bg-canvas transition-colors">
                            <td class="py-3 px-5">
                                <div class="flex items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name=Eko+Kurniawan&background=random" alt="Eko" class="w-10 h-10 rounded-full border border-hairline">
                                    <div>
                                        <div class="font-bold text-ink text-sm">Eko Kurniawan</div>
                                        <div class="text-[11px] text-muted flex items-center gap-1 mt-0.5">
                                            <span>NIK:</span>
                                            <span class="num">20230812</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-ink">24 Okt<br>2023</td>
                            <td class="py-3 px-4 font-semibold text-ink num">07:59</td>
                            <td class="py-3 px-4 font-semibold text-ink num">17:02</td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md bg-green-50 text-success text-[11px] font-bold">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                    Dalam radius
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-1.5 bg-hairline rounded-full overflow-hidden">
                                        <div class="h-full bg-success rounded-full" style="width: 89%"></div>
                                    </div>
                                    <span class="text-xs font-bold text-ink num">89%</span>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-green-50 text-success text-[10px] font-extrabold uppercase tracking-wider">Tepat Waktu</span>
                            </td>
                            <td class="py-3 px-5 text-right"></td>
                        </tr>
                        
                        <!-- Row 7: Siska Amelia -->
                        <tr class="hover:bg-canvas transition-colors">
                            <td class="py-3 px-5">
                                <div class="flex items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name=Siska+Amelia&background=random" alt="Siska" class="w-10 h-10 rounded-full border border-hairline">
                                    <div>
                                        <div class="font-bold text-ink text-sm">Siska Amelia</div>
                                        <div class="text-[11px] text-muted flex items-center gap-1 mt-0.5">
                                            <span>NIK:</span>
                                            <span class="num">20220315</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-ink">24 Okt<br>2023</td>
                            <td class="py-3 px-4 font-semibold text-danger num">08:05</td>
                            <td class="py-3 px-4 font-semibold text-ink num">17:00</td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md bg-green-50 text-success text-[11px] font-bold">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                    Dalam radius
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-1.5 bg-hairline rounded-full overflow-hidden">
                                        <div class="h-full bg-success rounded-full" style="width: 95%"></div>
                                    </div>
                                    <span class="text-xs font-bold text-ink num">95%</span>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-orange-50 text-warning text-[10px] font-extrabold uppercase tracking-wider">Terlambat</span>
                            </td>
                            <td class="py-3 px-5 text-right"></td>
                        </tr>

                    </tbody>
                </table>
            </div>
            
            <div class="p-4 border-t border-hairline flex items-center justify-between text-sm text-muted bg-surface">
                <span>Menampilkan 7 dari 150 data</span>
                <div class="flex items-center gap-2">
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-canvas disabled:opacity-50" disabled>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                    </button>
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center bg-brand-600 text-white font-semibold shadow-sm">1</button>
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-canvas font-medium">2</button>
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-canvas font-medium">3</button>
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-canvas">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Detail Panel (Budi Santoso) -->
    <div class="w-full xl:w-[340px] shrink-0 bg-surface border border-hairline rounded-2xl shadow-sm flex flex-col h-auto xl:h-full overflow-hidden">
        <!-- Panel Header -->
        <div class="p-6 border-b border-hairline flex items-start justify-between">
            <div class="flex items-center gap-3">
                <img src="https://ui-avatars.com/api/?name=Budi+Santoso&background=1E2A32&color=fff" alt="Budi" class="w-12 h-12 rounded-full shadow-sm">
                <div>
                    <div class="font-bold text-ink text-base">Budi Santoso</div>
                    <div class="text-[11px] text-muted flex items-center gap-1 mt-0.5">
                        <span>NIK: 20230104 • IT Operations</span>
                    </div>
                    <div class="mt-1.5">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-green-50 text-success text-[9px] font-extrabold uppercase tracking-wider border border-green-100">Tepat Waktu</span>
                    </div>
                </div>
            </div>
            <button class="text-muted hover:text-ink transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>

        <!-- Panel Content -->
        <div class="flex-1 overflow-y-auto p-6 space-y-6">
            
            <!-- Lokasi Check-in -->
            <section>
                <h3 class="text-[11px] font-bold text-muted uppercase tracking-widest mb-3">Lokasi Check-In</h3>
                
                <div class="w-full h-32 bg-blue-50/50 border border-blue-100 rounded-xl mb-3 relative overflow-hidden flex items-center justify-center">
                    <!-- Fake Map graphic -->
                    <div class="absolute w-full h-full opacity-20 pointer-events-none" style="background-image: radial-gradient(#3B82F6 1px, transparent 1px); background-size: 10px 10px;"></div>
                    
                    <!-- Radar circles -->
                    <div class="relative w-16 h-16 rounded-full border border-info/30 flex items-center justify-center">
                        <div class="w-10 h-10 rounded-full border border-info/40 bg-info/5 flex items-center justify-center">
                            <!-- Dot -->
                            <div class="w-2.5 h-2.5 bg-info rounded-full shadow-sm ring-4 ring-white"></div>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center gap-1.5 text-success font-semibold text-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                    Head Office Jakarta (Radius 50m)
                </div>
            </section>
            
            <hr class="border-hairline">
            
            <!-- Verifikasi Wajah -->
            <section>
                <h3 class="text-[11px] font-bold text-muted uppercase tracking-widest mb-3">Verifikasi Wajah</h3>
                
                <div class="flex gap-4">
                    <div class="w-36 h-36 rounded-xl bg-ink relative overflow-hidden shrink-0 shadow-sm">
                        <!-- Image with face -->
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&q=80" alt="Face verification" class="w-full h-full object-cover opacity-80 mix-blend-luminosity">
                        
                        <!-- AI bounding box overlay -->
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="w-16 h-20 border-2 border-success/80 rounded-lg relative">
                                <div class="absolute -top-1 -left-1 w-2 h-2 border-t-2 border-l-2 border-success"></div>
                                <div class="absolute -top-1 -right-1 w-2 h-2 border-t-2 border-r-2 border-success"></div>
                                <div class="absolute -bottom-1 -left-1 w-2 h-2 border-b-2 border-l-2 border-success"></div>
                                <div class="absolute -bottom-1 -right-1 w-2 h-2 border-b-2 border-r-2 border-success"></div>
                            </div>
                        </div>
                        
                        <!-- Similarity tag -->
                        <div class="absolute bottom-2 left-2 bg-surface/95 backdrop-blur-sm border border-white/20 rounded-full px-2.5 py-1 flex items-center gap-1.5 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-success"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                            <span class="text-[10px] font-bold text-ink">Similarity 87%</span>
                        </div>
                    </div>
                    
                    <div class="flex flex-col justify-between py-1">
                        <div>
                            <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-0.5">Jam Masuk</div>
                            <div class="text-xl font-bold text-ink num">07:55</div>
                        </div>
                        <div>
                            <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-0.5">Jam Keluar</div>
                            <div class="text-xl font-bold text-ink num">17:05</div>
                        </div>
                        <div>
                            <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-0.5">Durasi Kerja</div>
                            <div class="text-sm font-bold text-success num">9j 10m</div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Panel Footer -->
        <div class="p-6 border-t border-hairline bg-surface shrink-0">
            <button class="w-full flex items-center justify-center gap-2 bg-info text-white font-semibold py-3 rounded-xl hover:bg-blue-700 transition-colors shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3z"/><path d="M3 4h8s-.5 4.25-3 5.5S3 4 3 4z"/></svg>
                Koreksi Absensi
            </button>
        </div>
    </div>
</div>
@endsection
