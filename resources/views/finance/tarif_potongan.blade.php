@extends('layouts.finance')

@section('title', 'Tarif & Potongan - SKN Superapp')

@section('content')
<div class="flex flex-col h-full gap-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 shrink-0">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-ink mb-1">Tarif & Potongan</h1>
            <p class="text-muted text-sm">Konfigurasi tarif lembur & aturan potongan.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-brand-200 bg-brand-50 text-brand-700 text-sm font-semibold">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                Periode Aktif: <span class="font-bold">Oktober 2023</span>
            </span>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="flex flex-col md:flex-row gap-8 flex-1 min-h-0">
        
        <!-- Left Sub-Navigation -->
        <div class="w-full md:w-64 shrink-0 h-max space-y-4">
            <div class="bg-surface md:bg-transparent p-2 md:p-0 rounded-2xl md:rounded-none border border-hairline md:border-none shadow-sm md:shadow-none flex md:flex-col gap-1 overflow-x-auto md:overflow-visible">
                <a href="#lembur" class="flex items-center gap-3 px-4 py-3 rounded-xl text-brand-600 font-bold bg-brand-50/50 hover:bg-brand-50 transition-colors border-l-4 border-brand-600 whitespace-nowrap">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    Konfigurasi Lembur
                </a>
                <a href="#keterlambatan" class="flex items-center gap-3 px-4 py-3 rounded-xl text-muted hover:text-ink hover:bg-surface md:hover:bg-canvas transition-colors font-medium border-l-4 border-transparent whitespace-nowrap">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    Potongan Kehadiran
                </a>
                <a href="#tetap" class="flex items-center gap-3 px-4 py-3 rounded-xl text-muted hover:text-ink hover:bg-surface md:hover:bg-canvas transition-colors font-medium border-l-4 border-transparent whitespace-nowrap">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="M8 14h.01"/><path d="M12 14h.01"/><path d="M16 14h.01"/><path d="M8 18h.01"/><path d="M12 18h.01"/><path d="M16 18h.01"/></svg>
                    Potongan Tetap
                </a>
            </div>

            <!-- Help Box -->
            <div class="hidden md:block bg-[#0F2A54] rounded-2xl p-5 text-white shadow-sm relative overflow-hidden">
                <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="absolute -right-6 -bottom-6 text-white/5 pointer-events-none"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>
                <div class="relative z-10">
                    <h3 class="font-bold text-white mb-2">Butuh Bantuan?</h3>
                    <p class="text-xs text-white/80 leading-relaxed mb-4">Pelajari aturan PPh21 terbaru sesuai regulasi pemerintah 2023.</p>
                    <button class="w-full bg-white/10 hover:bg-white/20 border border-white/20 text-white rounded-xl py-2 text-xs font-semibold transition-colors">
                        Lihat Panduan
                    </button>
                </div>
            </div>
        </div>

        <!-- Scrollable Content -->
        <div class="flex-1 overflow-y-auto pb-12 space-y-6 md:space-y-8 pr-1">
            
            <!-- Konfigurasi Lembur -->
            <section id="lembur" class="bg-surface border border-hairline rounded-3xl p-6 md:p-8 shadow-sm">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-full bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <h2 class="text-lg md:text-xl font-bold text-ink">Konfigurasi Lembur</h2>
                </div>

                <div class="flex flex-col md:flex-row gap-8">
                    <!-- Inputs -->
                    <div class="flex-1 space-y-5">
                        <div class="space-y-1.5">
                            <label class="block text-xs font-medium text-muted mb-1">Pengali Default (Jam Kerja)</label>
                            <div class="relative">
                                <input type="number" step="0.1" value="1.5" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brand-500 font-semibold text-ink num appearance-none">
                                <div class="absolute right-3 top-1/2 -translate-y-1/2 flex flex-col pointer-events-none text-muted">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                                </div>
                            </div>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-medium text-muted mb-1">Pengali Hari Libur</label>
                            <div class="relative">
                                <input type="number" step="0.1" value="2.0" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brand-500 font-semibold text-ink num appearance-none">
                                <div class="absolute right-3 top-1/2 -translate-y-1/2 flex flex-col pointer-events-none text-muted">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Rumus Info -->
                    <div class="flex-1 bg-brand-50 border border-brand-100 rounded-2xl p-5">
                        <div class="flex items-center gap-2 text-brand-600 mb-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                            <span class="text-xs font-bold uppercase tracking-widest">Rumus Perhitungan</span>
                        </div>
                        <p class="text-sm font-semibold text-brand-800 leading-relaxed mb-4">
                            Upah per jam = (1/173) × gaji bulanan
                        </p>
                        <p class="text-xs text-brand-700 italic font-medium">
                            Misal: Gaji Rp5.000.000 → Rp28.902/jam
                        </p>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button class="bg-brand-600 text-white px-6 py-2.5 rounded-xl font-bold text-sm hover:bg-brand-700 transition-colors shadow-sm w-full sm:w-auto">
                        Simpan Konfigurasi
                    </button>
                </div>
            </section>

            <!-- Potongan Keterlambatan -->
            <section id="keterlambatan" class="bg-surface border border-hairline rounded-3xl p-6 md:p-8 shadow-sm">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    </div>
                    <h2 class="text-lg md:text-xl font-bold text-ink">Potongan Keterlambatan</h2>
                </div>

                <div class="flex flex-col lg:flex-row gap-8">
                    <!-- Inputs -->
                    <div class="flex-1 space-y-5">
                        <div class="space-y-1.5">
                            <label class="block text-[11px] font-bold text-muted uppercase tracking-widest mb-1.5">Model Potongan</label>
                            <div class="relative">
                                <select class="w-full bg-surface border border-hairline rounded-xl py-2.5 pl-4 pr-10 text-sm focus:ring-2 focus:ring-brand-500 outline-none transition-shadow text-ink appearance-none cursor-pointer font-semibold">
                                    <option>Per Episode</option>
                                    <option>Menit Kumulatif</option>
                                </select>
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-4 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
                            </div>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-[11px] font-bold text-muted uppercase tracking-widest mb-1.5">Toleransi (menit)</label>
                            <div class="relative">
                                <input type="number" value="5" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brand-500 font-semibold text-ink num appearance-none">
                                <div class="absolute right-3 top-1/2 -translate-y-1/2 flex flex-col pointer-events-none text-muted">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tiering Table -->
                    <div class="flex-1 space-y-1.5">
                        <label class="block text-xs font-medium text-muted mb-2">Tiering Potongan</label>
                        <div class="bg-canvas border border-hairline rounded-2xl overflow-hidden shadow-sm">
                            <div class="flex justify-between items-center px-4 py-3 bg-surface border-b border-hairline">
                                <span class="text-xs font-bold text-muted">Durasi</span>
                                <span class="text-xs font-bold text-muted">Potongan</span>
                            </div>
                            <div class="divide-y divide-hairline">
                                <div class="flex justify-between items-center px-4 py-3 bg-surface hover:bg-canvas transition-colors">
                                    <span class="text-sm font-semibold text-ink num">1 - 15 mnt</span>
                                    <span class="text-sm font-bold text-danger num">Rp25.000</span>
                                </div>
                                <div class="flex justify-between items-center px-4 py-3 bg-surface hover:bg-canvas transition-colors">
                                    <span class="text-sm font-semibold text-ink num">16 - 30 mnt</span>
                                    <span class="text-sm font-bold text-danger num">Rp50.000</span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <button class="text-brand-600 hover:text-brand-700 font-semibold text-xs px-2 py-1 transition-colors flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                Tambah Baris
                            </button>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button class="bg-brand-600 text-white px-6 py-2.5 rounded-xl font-bold text-sm hover:bg-brand-700 transition-colors shadow-sm w-full sm:w-auto">
                        Simpan Aturan
                    </button>
                </div>
            </section>

            <!-- Potongan Tetap (Statutory) -->
            <section id="tetap" class="bg-surface border border-hairline rounded-3xl p-6 md:p-8 shadow-sm">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="M8 14h.01"/><path d="M12 14h.01"/><path d="M16 14h.01"/><path d="M8 18h.01"/><path d="M12 18h.01"/><path d="M16 18h.01"/></svg>
                    </div>
                    <h2 class="text-lg md:text-xl font-bold text-ink">Potongan Tetap (Statutory)</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div class="space-y-1.5">
                        <label class="block text-[11px] font-bold text-muted uppercase tracking-widest mb-1.5">BPJS Kesehatan (%)</label>
                        <div class="relative">
                            <input type="number" step="0.1" value="1.0" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brand-500 font-semibold text-ink num appearance-none">
                            <div class="absolute right-8 top-1/2 -translate-y-1/2 flex flex-col pointer-events-none text-muted">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                            </div>
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-muted text-sm font-semibold pointer-events-none">%</span>
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-[11px] font-bold text-muted uppercase tracking-widest mb-1.5">BPJS TK (JKK, JKM, JHT) (%)</label>
                        <div class="relative">
                            <input type="number" step="0.1" value="3.0" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-brand-500 font-semibold text-ink num appearance-none">
                            <div class="absolute right-8 top-1/2 -translate-y-1/2 flex flex-col pointer-events-none text-muted">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                            </div>
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-muted text-sm font-semibold pointer-events-none">%</span>
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-[11px] font-bold text-muted uppercase tracking-widest mb-1.5">PPh21 (Pajak Penghasilan)</label>
                        <div class="bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm flex justify-between items-center shadow-sm">
                            <span class="font-semibold text-ink">Auto TER</span>
                            <!-- Toggle -->
                            <div class="relative inline-block w-10 mr-2 align-middle select-none transition duration-200 ease-in cursor-pointer">
                                <input type="checkbox" name="toggle" id="toggle" checked class="toggle-checkbox absolute block w-5 h-5 rounded-full bg-white border-4 border-brand-600 appearance-none cursor-pointer transition-transform duration-200 transform translate-x-5 z-10"/>
                                <label for="toggle" class="toggle-label block overflow-hidden h-5 rounded-full bg-brand-600 cursor-pointer"></label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button class="bg-brand-600 text-white px-6 py-2.5 rounded-xl font-bold text-sm hover:bg-brand-700 transition-colors shadow-sm w-full sm:w-auto">
                        Update Tarif
                    </button>
                </div>
            </section>

            <!-- Preview Dampak Perubahan -->
            <section class="bg-canvas/50 border border-hairline rounded-3xl p-6 shadow-inner relative overflow-hidden">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2 text-ink">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-brand-600"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        <h2 class="font-bold">Preview Dampak Perubahan</h2>
                    </div>
                    <span class="text-xs font-medium text-muted">Simulasi berdasarkan data terupdate</span>
                </div>

                <div class="bg-surface border border-hairline rounded-2xl p-5 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
                    <!-- User Profile -->
                    <div class="flex items-center gap-3 w-full md:w-auto">
                        <img src="https://i.pravatar.cc/150?u=budi" alt="Budi" class="w-12 h-12 rounded-full border border-hairline object-cover shrink-0">
                        <div>
                            <div class="font-bold text-ink">Budi Santoso</div>
                            <div class="text-xs text-muted font-medium mt-0.5">Gaji Pokok: Rp5.000.000</div>
                        </div>
                    </div>

                    <!-- Impact Details -->
                    <div class="flex flex-wrap items-center gap-4 w-full md:w-auto md:flex-1 md:justify-center">
                        <div class="bg-brand-50 border border-brand-100 rounded-xl px-4 py-2 text-center shrink-0">
                            <div class="text-[9px] font-bold text-brand-600 uppercase tracking-widest mb-0.5">Lembur (2 Jam)</div>
                            <div class="font-bold text-brand-600 num text-sm">+Rp86.706</div>
                        </div>
                        <div class="bg-red-50 border border-red-100 rounded-xl px-4 py-2 text-center shrink-0">
                            <div class="text-[9px] font-bold text-danger uppercase tracking-widest mb-0.5">Telat (1X)</div>
                            <div class="font-bold text-danger num text-sm">-Rp25.000</div>
                        </div>
                        <div class="bg-surface border border-hairline rounded-xl px-4 py-2 text-center shrink-0">
                            <div class="text-[9px] font-bold text-muted uppercase tracking-widest mb-0.5">Estimasi THP</div>
                            <div class="font-bold text-ink num text-sm">Rp5.061.706</div>
                        </div>
                    </div>

                    <!-- Action Link -->
                    <div class="w-full md:w-auto text-right">
                        <a href="#" class="text-brand-600 hover:text-brand-700 font-bold text-sm inline-flex items-center gap-1">
                            Detail
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                        </a>
                    </div>
                </div>
            </section>

        </div>
    </div>
</div>

<style>
    /* Basic styling for the custom toggle */
    .toggle-checkbox:checked {
        right: 0;
        border-color: #1E50F0;
    }
    .toggle-checkbox:checked + .toggle-label {
        background-color: #EDF2FE;
    }
</style>
@endsection
