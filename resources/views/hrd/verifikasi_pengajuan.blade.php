@extends('layouts.app')

@section('title', 'Verifikasi Pengajuan - SKN Superapp')

@section('content')
<div class="flex flex-col xl:flex-row h-full gap-4 md:gap-6">
    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-ink mb-1">Verifikasi Pengajuan</h1>
                <p class="text-muted">Setujui atau tolak pengajuan pegawai secara efisien.</p>
            </div>
            <div>
                <button class="flex items-center gap-2 bg-brand-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-brand-700 transition-colors shadow-sm w-full sm:w-auto justify-center">
                    Semua
                </button>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex items-center gap-4 overflow-hidden">
                <div class="w-12 h-12 bg-amber-50 text-amber-500 rounded-xl flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1 truncate">Menunggu</div>
                    <div class="text-3xl font-bold text-amber-500 num truncate">8</div>
                </div>
            </div>
            
            <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex items-center gap-4 overflow-hidden">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-500 rounded-xl flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1 truncate">Disetujui Hari Ini</div>
                    <div class="text-3xl font-bold text-emerald-500 num truncate">14</div>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3 mb-6 bg-surface p-3 sm:p-2 rounded-2xl border border-hairline shadow-sm">
            <div class="flex flex-col sm:flex-row flex-1 gap-3 w-full">
                <div class="relative flex-1 sm:max-w-[320px]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" placeholder="Cari nama / NIK..." class="w-full bg-canvas sm:bg-transparent rounded-xl sm:rounded-none border-none py-2 pl-9 pr-3 text-sm focus:ring-0 outline-none text-ink placeholder-muted">
                </div>
                
                <div class="relative border-t sm:border-t-0 sm:border-l border-hairline pt-2 sm:pt-0 sm:pl-3">
                    <select class="appearance-none bg-transparent py-2 pl-3 pr-8 text-sm focus:ring-0 outline-none text-ink font-semibold cursor-pointer w-full sm:w-auto">
                        <option value="">Semua Jenis</option>
                        <option value="cuti">Cuti</option>
                        <option value="sakit">Sakit</option>
                        <option value="lembur">Lembur</option>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted pointer-events-none sm:top-1/2 sm:-translate-y-1/2"><path d="m6 9 6 6 6-6"/></svg>
                </div>

                <div class="relative border-t sm:border-t-0 sm:border-l border-hairline pt-2 sm:pt-0 sm:pl-3">
                    <select class="appearance-none bg-transparent py-2 pl-3 pr-8 text-sm focus:ring-0 outline-none text-ink font-semibold cursor-pointer w-full sm:w-auto">
                        <option value="">Departemen</option>
                        <option value="finance">Finance</option>
                        <option value="it">IT</option>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted pointer-events-none sm:top-1/2 sm:-translate-y-1/2"><path d="m6 9 6 6 6-6"/></svg>
                </div>
                
                <div class="pt-2 sm:pt-0 sm:pl-3 border-t sm:border-t-0 sm:border-l border-hairline flex items-center">
                    <button class="text-sm font-semibold text-brand-600 hover:text-brand-700 transition-colors w-full sm:w-auto text-center py-2 sm:py-0 px-3">
                        Reset
                    </button>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-surface border border-hairline rounded-2xl flex-1 overflow-hidden flex flex-col shadow-sm">
            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left border-collapse min-w-[800px]">
                    <thead class="bg-canvas sticky top-0 z-10 border-b border-hairline">
                        <tr class="text-[11px] font-bold text-muted uppercase tracking-widest">
                            <th class="py-4 px-6">Pegawai</th>
                            <th class="py-4 px-6">Jenis</th>
                            <th class="py-4 px-6">Detail</th>
                            <th class="py-4 px-6">Lampiran</th>
                            <th class="py-4 px-6">Diajukan</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-hairline">
                        <!-- Row 1 -->
                        <tr class="hover:bg-canvas transition-colors cursor-pointer" onclick="const p = document.getElementById('panelDetailPengajuan'); p.classList.remove('hidden'); p.classList.add('flex');">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-brand-50 text-brand-600 font-bold flex items-center justify-center shrink-0">BS</div>
                                    <div>
                                        <div class="font-bold text-ink">Budi Santoso</div>
                                        <div class="text-[11px] text-muted font-medium mt-0.5">Operasional & Logistik</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-widest bg-blue-50 text-blue-600">
                                    Cuti
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="text-ink font-semibold">12-14 Okt (3 hari)</div>
                                <div class="text-muted text-xs mt-0.5">Cuti Tahunan</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="text-muted flex items-center gap-1.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-muted text-sm">
                                20 Okt
                            </td>
                        </tr>

                        <!-- Row 2 (Active Demo Row) -->
                        <tr class="bg-brand-50/30 hover:bg-brand-50/50 transition-colors cursor-pointer" onclick="const p = document.getElementById('panelDetailPengajuan'); p.classList.remove('hidden'); p.classList.add('flex');">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <img src="https://i.pravatar.cc/150?u=siti" alt="Siti Aminah" class="w-10 h-10 rounded-full object-cover border border-hairline">
                                    <div>
                                        <div class="font-bold text-ink">Siti Aminah</div>
                                        <div class="text-[11px] text-muted font-medium mt-0.5">Finance & Accounting</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-widest bg-amber-50 text-amber-600">
                                    Sakit
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="text-ink font-semibold">24 Okt (1 hari)</div>
                                <div class="text-muted text-xs mt-0.5">Demam tinggi</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="text-brand-600 flex items-center gap-1.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-muted text-sm">
                                24 Okt
                            </td>
                        </tr>

                        <!-- Row 3 -->
                        <tr class="hover:bg-canvas transition-colors cursor-pointer" onclick="const p = document.getElementById('panelDetailPengajuan'); p.classList.remove('hidden'); p.classList.add('flex');">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-indigo-50 text-indigo-600 font-bold flex items-center justify-center shrink-0">DK</div>
                                    <div>
                                        <div class="font-bold text-ink">Dedi Kusnandar</div>
                                        <div class="text-[11px] text-muted font-medium mt-0.5">IT Infrastructure</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-widest bg-indigo-50 text-indigo-600">
                                    Lembur
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="text-ink font-semibold">24 Okt • 18:00-21:00</div>
                                <div class="text-muted text-xs mt-0.5">Maintenance Server</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="text-muted/50 flex items-center gap-1.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="4.93" x2="19.07" y1="4.93" y2="19.07"/></svg>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-muted text-sm">
                                24 Okt
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
            
            <div class="p-4 border-t border-hairline flex flex-col sm:flex-row items-center justify-between text-sm text-muted bg-surface gap-3 sm:gap-0">
                <span>Menampilkan 3 dari 12 entri</span>
                <div class="flex items-center gap-2">
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-canvas disabled:opacity-50" disabled>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                    </button>
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center bg-brand-600 text-white font-semibold shadow-sm">1</button>
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-canvas">2</button>
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-canvas">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Drawer Panel (Detail Pengajuan) -->
    <div id="panelDetailPengajuan" class="hidden w-full xl:w-[460px] shrink-0 bg-surface border border-hairline rounded-2xl shadow-sm flex-col h-auto xl:h-full overflow-hidden">
        <!-- Panel Header -->
        <div class="p-6 border-b border-hairline flex items-center justify-between bg-surface z-10 shrink-0">
            <h2 class="text-xl font-bold text-ink">Detail Pengajuan</h2>
            <button onclick="const p = document.getElementById('panelDetailPengajuan'); p.classList.add('hidden'); p.classList.remove('flex');" class="text-muted hover:text-ink p-1.5 -mr-2 transition-colors rounded-lg hover:bg-canvas">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>

        <!-- Panel Content -->
        <div class="flex-1 overflow-y-auto bg-surface">
            <!-- Profile Section -->
            <div class="p-6 pb-4">
                <div class="flex items-center gap-4 mb-4">
                    <img src="https://i.pravatar.cc/150?u=siti" alt="Siti Aminah" class="w-14 h-14 rounded-full object-cover border border-hairline shadow-sm">
                    <div>
                        <div class="font-bold text-lg text-ink">Siti Aminah</div>
                        <div class="text-xs text-muted font-medium mt-0.5">Finance & Accounting · NIK: 10293847</div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-widest bg-amber-50 text-amber-600">
                        Sakit
                    </span>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-widest bg-amber-50 text-amber-600">
                        Menunggu Persetujuan
                    </span>
                </div>
            </div>

            <hr class="border-hairline border-t">

            <!-- Detail Info -->
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1.5">Tanggal</div>
                        <div class="font-semibold text-ink text-sm">24 Oktober 2023</div>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1.5">Durasi</div>
                        <div class="font-semibold text-ink text-sm">1 Hari (Full-day)</div>
                    </div>
                </div>

                <div>
                    <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1.5">Alasan</div>
                    <div class="text-sm text-ink leading-relaxed">
                        Mengalami demam tinggi dan pusing sejak semalam. Berdasarkan anjuran dokter harus istirahat total selama minimal 24 jam.
                    </div>
                </div>

                <div>
                    <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-2">Lampiran Dokumen</div>
                    <div class="rounded-xl border border-hairline overflow-hidden mb-2 relative group cursor-pointer">
                        <div class="h-32 bg-canvas relative">
                            <!-- Placeholder image for medical certificate -->
                            <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&q=80&w=600&h=300" alt="Surat Dokter" class="w-full h-full object-cover opacity-80">
                            <div class="absolute inset-0 bg-ink/0 group-hover:bg-ink/10 transition-colors flex items-center justify-center">
                                <button class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm opacity-0 group-hover:opacity-100 transition-opacity transform scale-95 group-hover:scale-100 text-ink">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="text-xs text-muted flex items-center justify-between">
                        <span class="truncate">Surat_Keterangan_Dokit_SitiA.pdf</span>
                        <span class="shrink-0 ml-2">(1.2 MB)</span>
                    </div>
                </div>

                <!-- Info Alert -->
                <div class="bg-brand-50/50 border border-brand-100 rounded-xl p-4 flex gap-3">
                    <div class="text-brand-600 shrink-0 mt-0.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y2="16"/></svg>
                    </div>
                    <div class="text-xs text-brand-700 leading-relaxed font-medium">
                        Jika disetujui, jam ini dihitung sebagai pemotongan jatah cuti tahunan atau sesuai kebijakan HR terkait sakit dengan surat dokter.
                    </div>
                </div>
            </div>

            <hr class="border-hairline border-t">

            <!-- Timeline -->
            <div class="p-6">
                <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-4">Timeline Pengajuan</div>
                <div class="relative pl-6 space-y-6">
                    <!-- Vertical Line -->
                    <div class="absolute left-[11px] top-2 bottom-2 w-px bg-hairline"></div>
                    
                    <!-- Item 1 -->
                    <div class="relative">
                        <div class="absolute -left-[29px] top-1 w-5 h-5 rounded-full bg-emerald-500 flex items-center justify-center ring-4 ring-surface">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        </div>
                        <div>
                            <div class="font-bold text-sm text-ink mb-0.5">Diajukan oleh Siti Aminah</div>
                            <div class="text-[11px] text-muted">24 Okt 2023 • 07:15 WIB</div>
                        </div>
                    </div>

                    <!-- Item 2 -->
                    <div class="relative">
                        <div class="absolute -left-[29px] top-1 w-5 h-5 rounded-full bg-surface border-2 border-amber-500 flex items-center justify-center ring-4 ring-surface">
                            <div class="w-1.5 h-1.5 bg-amber-500 rounded-full"></div>
                        </div>
                        <div>
                            <div class="font-bold text-sm text-ink mb-0.5">Menunggu Keputusan HRD</div>
                            <div class="text-[11px] text-muted">Sedang diproses</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel Footer -->
        <div class="p-6 border-t border-hairline bg-surface flex items-center justify-end gap-3 shrink-0">
            <button class="px-6 py-2.5 rounded-xl text-sm font-bold text-danger bg-surface border border-danger/30 hover:bg-red-50 hover:border-danger transition-colors w-full sm:w-auto text-center">
                Tolak Pengajuan
            </button>
            <button class="px-6 py-2.5 rounded-xl text-sm font-bold bg-emerald-500 text-white hover:bg-emerald-600 shadow-sm transition-colors w-full sm:w-auto text-center flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                Setujui
            </button>
        </div>
    </div>
</div>
@endsection
