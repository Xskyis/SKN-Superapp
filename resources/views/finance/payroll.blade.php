@extends('layouts.finance')

@section('title', 'Payroll - SKN Superapp')

@section('content')
<div class="flex flex-col h-full gap-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-start justify-between gap-4 shrink-0">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-ink mb-1">Payroll</h1>
            <p class="text-muted text-sm">Proses & finalisasi penggajian periode Okt 2023.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <div class="relative">
                <select class="bg-surface border border-hairline rounded-xl py-2 pl-4 pr-10 text-sm font-semibold focus:ring-2 focus:ring-brand-500 outline-none transition-shadow text-ink appearance-none cursor-pointer">
                    <option>Okt 2023</option>
                    <option>Sep 2023</option>
                </select>
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
            </div>
            <button class="bg-surface border border-brand-200 hover:bg-brand-50 text-brand-700 px-4 py-2 rounded-xl text-sm font-bold transition-colors shadow-sm flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                Ekspor Laporan
            </button>
            <button class="bg-[#0F2A54] hover:bg-[#0F2A54]/90 text-white px-5 py-2 rounded-xl text-sm font-bold transition-colors shadow-sm flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                Finalisasi Massal
            </button>
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="flex flex-col lg:flex-row items-center gap-2 lg:gap-4 shrink-0">
        <div class="bg-surface border border-hairline rounded-2xl p-5 flex-1 w-full shadow-sm">
            <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1">TOTAL GAJI POKOK</div>
            <div class="flex items-end gap-3">
                <div class="text-2xl font-bold text-ink num">Rp1.240,5jt</div>
                <div class="flex items-center gap-1 text-emerald-600 text-xs font-bold mb-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 7-7 7 7"/><path d="M12 19V5"/></svg>
                    2,4%
                </div>
            </div>
        </div>
        
        <div class="hidden lg:flex items-center justify-center text-muted shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
        </div>

        <div class="bg-surface border border-hairline rounded-2xl p-5 flex-1 w-full shadow-sm relative overflow-hidden">
            <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1">TOTAL HONOR LEMBUR</div>
            <div class="flex items-end gap-3 mb-1">
                <div class="text-2xl font-bold text-ink num">Rp158,2jt</div>
                <div class="flex items-center gap-1 text-emerald-600 text-xs font-bold mb-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 7-7 7 7"/><path d="M12 19V5"/></svg>
                    12,1%
                </div>
            </div>
            <div class="text-[10px] text-muted italic">hanya pengajuan disetujui</div>
        </div>

        <div class="hidden lg:flex items-center justify-center text-muted shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/></svg>
        </div>

        <div class="bg-surface border border-hairline rounded-2xl p-5 flex-1 w-full shadow-sm">
            <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1">TOTAL POTONGAN</div>
            <div class="flex items-end gap-3">
                <div class="text-2xl font-bold text-danger num">Rp95,3jt</div>
                <div class="flex items-center gap-1 text-emerald-600 text-xs font-bold mb-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m19 12-7 7-7-7"/><path d="M12 5v14"/></svg>
                    1,2%
                </div>
            </div>
        </div>

        <div class="hidden lg:flex items-center justify-center text-muted shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" x2="19" y1="9" y2="9"/><line x1="5" x2="19" y1="15" y2="15"/></svg>
        </div>

        <div class="bg-[#0F2A54] border border-[#0F2A54] rounded-2xl p-5 flex-1 w-full shadow-md text-white relative overflow-hidden">
            <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="absolute -right-6 -bottom-6 text-white/5 pointer-events-none"><rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/></svg>
            <div class="text-[10px] font-bold text-white/70 uppercase tracking-widest mb-1 relative z-10">TOTAL THP</div>
            <div class="text-2xl font-bold num relative z-10">Rp1.303,4jt</div>
        </div>
    </div>

    <!-- Payroll Table -->
    <div class="bg-surface border border-hairline rounded-2xl flex-1 overflow-hidden flex flex-col shadow-sm min-h-[400px]">
        <div class="px-6 py-5 border-b border-hairline flex flex-col sm:flex-row sm:items-center justify-between gap-4 shrink-0">
            <h2 class="text-lg font-bold text-ink">Pemrosesan Payroll</h2>
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-brand-50 border border-brand-100 text-brand-700 text-xs font-bold">
                <span class="w-2 h-2 rounded-full bg-brand-600"></span>
                Otomatisasi Aktif
            </div>
        </div>

        <div class="overflow-x-auto flex-1">
            <table class="w-full text-left border-collapse min-w-[1000px]">
                <thead class="bg-canvas sticky top-0 z-10 border-b border-hairline">
                    <tr class="text-[11px] font-bold text-muted uppercase tracking-widest">
                        <th class="py-4 px-6">PEGAWAI</th>
                        <th class="py-4 px-6 text-center">GAJI POKOK</th>
                        <th class="py-4 px-6 text-center">LEMBUR</th>
                        <th class="py-4 px-6 text-center">POTONGAN</th>
                        <th class="py-4 px-6 text-center">THP</th>
                        <th class="py-4 px-6 text-center">STATUS</th>
                        <th class="py-4 px-6 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-hairline">
                    <!-- Row 1 -->
                    <tr class="hover:bg-canvas/50 transition-colors group">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-brand-100 text-brand-700 flex items-center justify-center font-bold text-sm shrink-0">
                                    BS
                                </div>
                                <div>
                                    <div class="font-semibold text-ink">Budi Santoso</div>
                                    <div class="text-[11px] text-muted mt-0.5">Staff IT</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-center text-ink font-medium num">5.000.000</td>
                        <td class="py-4 px-6 text-center text-brand-600 font-medium num">+500.000</td>
                        <td class="py-4 px-6 text-center text-danger font-medium num">-100.000</td>
                        <td class="py-4 px-6 text-center text-ink font-bold num">5.400.000</td>
                        <td class="py-4 px-6 text-center">
                            <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest bg-ink/10 text-muted">
                                DRAFT
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <button class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-1.5 rounded-lg text-xs font-bold transition-colors shadow-sm">
                                Finalisasi
                            </button>
                        </td>
                    </tr>
                    <!-- Row 2 -->
                    <tr class="hover:bg-canvas/50 transition-colors group">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-brand-100 text-brand-700 flex items-center justify-center font-bold text-sm shrink-0">
                                    SA
                                </div>
                                <div>
                                    <div class="font-semibold text-ink">Siti Aminah</div>
                                    <div class="text-[11px] text-muted mt-0.5">HR Specialist</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-center text-ink font-medium num">7.000.000</td>
                        <td class="py-4 px-6 text-center text-brand-600 font-medium num">+200.000</td>
                        <td class="py-4 px-6 text-center text-ink font-medium num">0</td>
                        <td class="py-4 px-6 text-center text-ink font-bold num">7.200.000</td>
                        <td class="py-4 px-6 text-center">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest bg-emerald-50 text-emerald-600 border border-emerald-100">
                                FINAL
                                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <button class="text-muted hover:text-brand-600 transition-colors p-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                            </button>
                        </td>
                    </tr>
                    <!-- Row 3 -->
                    <tr class="hover:bg-canvas/50 transition-colors group">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-sm shrink-0">
                                    AW
                                </div>
                                <div>
                                    <div class="font-semibold text-ink">Aditya Wijaya</div>
                                    <div class="text-[11px] text-muted mt-0.5">Finance</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-center text-ink font-medium num">6.500.000</td>
                        <td class="py-4 px-6 text-center text-brand-600 font-medium num">+800.000</td>
                        <td class="py-4 px-6 text-center text-danger font-medium num">-200.000</td>
                        <td class="py-4 px-6 text-center text-ink font-bold num">7.100.000</td>
                        <td class="py-4 px-6 text-center">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest bg-emerald-50 text-emerald-600 border border-emerald-100">
                                FINAL
                                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <button class="text-muted hover:text-brand-600 transition-colors p-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                            </button>
                        </td>
                    </tr>
                    <!-- Row 4 -->
                    <tr class="hover:bg-canvas/50 transition-colors group">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-red-100 text-red-700 flex items-center justify-center font-bold text-sm shrink-0">
                                    DK
                                </div>
                                <div>
                                    <div class="font-semibold text-ink">Dedi Kusnandar</div>
                                    <div class="text-[11px] text-muted mt-0.5">Maintenance</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-center text-ink font-medium num">4.500.000</td>
                        <td class="py-4 px-6 text-center text-brand-600 font-medium num">+1.000.000</td>
                        <td class="py-4 px-6 text-center text-danger font-medium num">-500.000</td>
                        <td class="py-4 px-6 text-center text-ink font-bold num">5.000.000</td>
                        <td class="py-4 px-6 text-center">
                            <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest bg-ink/10 text-muted">
                                DRAFT
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <button class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-1.5 rounded-lg text-xs font-bold transition-colors shadow-sm">
                                Finalisasi
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination Footer -->
        <div class="px-6 py-4 border-t border-hairline flex items-center justify-between bg-surface shrink-0">
            <span class="text-sm text-muted">Menampilkan <span class="font-bold text-ink">4</span> dari <span class="font-bold text-ink">128</span> pegawai</span>
            <div class="flex items-center gap-1">
                <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-hairline text-muted hover:bg-canvas transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                </button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg bg-brand-600 text-white font-semibold text-sm shadow-sm">
                    1
                </button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-hairline text-muted hover:bg-canvas hover:text-ink transition-colors font-semibold text-sm">
                    2
                </button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-hairline text-muted hover:bg-canvas hover:text-ink transition-colors font-semibold text-sm">
                    3
                </button>
                <span class="px-1 text-muted text-sm">...</span>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-hairline text-muted hover:bg-canvas hover:text-ink transition-colors font-semibold text-sm">
                    32
                </button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-hairline text-muted hover:bg-canvas transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
