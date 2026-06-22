@extends('layouts.app')

@section('title', 'Pengaturan - SKN Superapp')

@section('content')
<div class="flex flex-col h-full gap-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-ink mb-1">Pengaturan Sistem</h1>
            <p class="text-muted">Konfigurasi operasional HRIS dan preferensi.</p>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="flex flex-col md:flex-row gap-8 flex-1 min-h-0">
        
        <!-- Sub Navigation (Left Sidebar) -->
        <div class="w-full md:w-56 shrink-0 md:sticky md:top-0 h-max space-y-1 bg-surface md:bg-transparent p-4 md:p-0 rounded-2xl md:rounded-none border border-hairline md:border-none shadow-sm md:shadow-none overflow-x-auto md:overflow-visible flex md:flex-col gap-2 md:gap-1">
            <a href="#profil" class="flex items-center gap-3 px-4 py-3 rounded-xl text-ink font-semibold bg-brand-50/50 hover:bg-brand-50 transition-colors whitespace-nowrap md:whitespace-normal">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-brand-600"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                Profil
            </a>
            <a href="#lokasi" class="flex items-center gap-3 px-4 py-3 rounded-xl text-muted hover:text-ink hover:bg-surface md:hover:bg-brand-50/50 transition-colors font-medium whitespace-nowrap md:whitespace-normal">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                Lokasi Kerja
            </a>
            <a href="#kehadiran" class="flex items-center gap-3 px-4 py-3 rounded-xl text-muted hover:text-ink hover:bg-surface md:hover:bg-brand-50/50 transition-colors font-medium whitespace-nowrap md:whitespace-normal">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Aturan Kehadiran
            </a>
            <a href="#wajah" class="flex items-center gap-3 px-4 py-3 rounded-xl text-muted hover:text-ink hover:bg-surface md:hover:bg-brand-50/50 transition-colors font-medium whitespace-nowrap md:whitespace-normal">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/><rect x="8" y="8" width="8" height="8" rx="2"/></svg>
                Verifikasi Wajah
            </a>
            <a href="#finance" class="flex items-center gap-3 px-4 py-3 rounded-xl text-muted/60 font-medium whitespace-nowrap md:whitespace-normal cursor-not-allowed">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="M8 14h.01"/><path d="M12 14h.01"/><path d="M16 14h.01"/><path d="M8 18h.01"/><path d="M12 18h.01"/><path d="M16 18h.01"/></svg>
                Finance Boundary
            </a>
        </div>

        <!-- Scrollable Settings Content -->
        <div class="flex-1 overflow-y-auto pb-12 space-y-6 md:space-y-8 pr-1">
            
            <!-- Profil Administrator Section -->
            <section id="profil" class="bg-surface border border-hairline rounded-3xl p-6 md:p-8 shadow-sm">
                <div class="flex items-start justify-between mb-8">
                    <h2 class="text-xl font-bold text-ink">Profil Administrator</h2>
                    <span class="px-3 py-1 bg-brand-50 text-brand-600 border border-brand-100 rounded-full text-xs font-bold uppercase tracking-widest">
                        HRD Role
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row gap-8">
                    <div class="shrink-0 relative self-center sm:self-start">
                        <img src="https://i.pravatar.cc/150?u=adminhrd" alt="Profile" class="w-28 h-28 rounded-full object-cover border-4 border-surface shadow-sm">
                        <button class="absolute bottom-0 right-0 w-8 h-8 bg-brand-600 text-white rounded-full flex items-center justify-center border-2 border-surface shadow-sm hover:bg-brand-700 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                        </button>
                    </div>
                    
                    <div class="flex-1 space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="space-y-1.5">
                                <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Nama Lengkap</label>
                                <input type="text" value="Admin HRD" class="w-full bg-canvas border border-hairline rounded-xl px-4 py-2.5 text-sm outline-none text-ink font-semibold">
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Email Perusahaan</label>
                                <input type="email" value="admin.hrd@skn.co.id" class="w-full bg-canvas border border-hairline rounded-xl px-4 py-2.5 text-sm outline-none text-ink font-semibold">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="space-y-1.5">
                                <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Jabatan</label>
                                <input type="text" value="Head of People & Culture" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink font-semibold">
                            </div>
                            <div class="space-y-1.5 flex flex-col justify-end">
                                <button class="w-full bg-surface border border-brand-200 text-brand-600 rounded-xl px-4 py-2.5 text-sm font-semibold flex items-center justify-center gap-2 hover:bg-brand-50 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg>
                                    Ganti Password
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex justify-end">
                    <button class="bg-brand-600 text-white px-6 py-2.5 rounded-xl font-bold text-sm hover:bg-brand-700 transition-colors shadow-sm w-full sm:w-auto">
                        Simpan
                    </button>
                </div>
            </section>

            <!-- Lokasi Kerja & Geofencing Section -->
            <section id="lokasi" class="bg-surface border border-hairline rounded-3xl p-6 md:p-8 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-ink mb-1">Lokasi Kerja & Geofencing</h2>
                        <p class="text-[13px] text-muted">Kelola area absensi resmi karyawan.</p>
                    </div>
                    <button class="bg-brand-600 text-white px-4 py-2 rounded-xl text-sm font-bold flex items-center justify-center gap-2 hover:bg-brand-700 transition-colors shadow-sm shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Tambah Lokasi
                    </button>
                </div>

                <div class="space-y-4">
                    <!-- Location 1 -->
                    <div class="border border-hairline rounded-2xl p-4 flex flex-col sm:flex-row gap-4 items-start sm:items-center hover:border-brand-300 transition-colors group">
                        <div class="w-14 h-14 bg-brand-50 rounded-xl overflow-hidden shrink-0 relative flex items-center justify-center">
                            <!-- Placeholder Map Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-brand-600"><polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21"/><line x1="9" y1="3" x2="9" y2="18"/><line x1="15" y1="6" x2="15" y2="21"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-ink text-base truncate">Kantor Pusat</h3>
                            <p class="text-xs text-muted truncate mt-0.5">JL. Sudirman No. 12, Jakarta Selatan</p>
                            <div class="flex flex-wrap items-center gap-3 mt-2">
                                <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md bg-canvas text-[11px] font-bold text-muted num">
                                    -6.2823, 106.8123
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md bg-brand-50 text-[11px] font-bold text-brand-600 num">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="2"/></svg>
                                    Radius: 100m
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <button class="p-2 text-muted hover:text-ink hover:bg-canvas rounded-lg transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                            </button>
                            <button class="p-2 text-muted hover:text-danger hover:bg-red-50 rounded-lg transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Location 2 -->
                    <div class="border border-hairline rounded-2xl p-4 flex flex-col sm:flex-row gap-4 items-start sm:items-center hover:border-brand-300 transition-colors group">
                        <div class="w-14 h-14 bg-ink/5 rounded-xl overflow-hidden shrink-0 relative flex items-center justify-center">
                            <!-- Placeholder Map Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-ink/60"><polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21"/><line x1="9" y1="3" x2="9" y2="18"/><line x1="15" y1="6" x2="15" y2="21"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-ink text-base truncate">Gudang Utama</h3>
                            <p class="text-xs text-muted truncate mt-0.5">Kawasan Industri Jababeka, Bekasi</p>
                            <div class="flex flex-wrap items-center gap-3 mt-2">
                                <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md bg-canvas text-[11px] font-bold text-muted num">
                                    -6.2854, 107.1206
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md bg-brand-50 text-[11px] font-bold text-brand-600 num">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="2"/></svg>
                                    Radius: 250m
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <button class="p-2 text-muted hover:text-ink hover:bg-canvas rounded-lg transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                            </button>
                            <button class="p-2 text-muted hover:text-danger hover:bg-red-50 rounded-lg transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button class="bg-brand-600 text-white px-6 py-2.5 rounded-xl font-bold text-sm hover:bg-brand-700 transition-colors shadow-sm w-full sm:w-auto">
                        Simpan Perubahan
                    </button>
                </div>
            </section>

            <!-- Aturan Kehadiran Section -->
            <section id="kehadiran" class="bg-surface border border-hairline rounded-3xl p-6 md:p-8 shadow-sm">
                <div class="mb-6">
                    <h2 class="text-xl font-bold text-ink mb-1">Aturan Kehadiran</h2>
                    <p class="text-[13px] text-muted">Parameter operasional jam kerja dan toleransi.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Ambang Keterlambatan (menit)</label>
                        <div class="relative">
                            <input type="number" value="15" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink font-semibold num">
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-muted text-sm font-medium pointer-events-none">menit</span>
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Jam Masuk</label>
                        <div class="relative">
                            <input type="text" value="08:00 AM" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 pl-4 pr-10 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink font-semibold num">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Jam Pulang</label>
                        <div class="relative">
                            <input type="text" value="05:00 PM" class="w-full bg-surface border border-hairline rounded-xl px-4 py-2.5 pl-4 pr-10 text-sm focus:ring-2 focus:ring-brand-500 outline-none text-ink font-semibold num">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        </div>
                    </div>
                </div>

                <div class="bg-brand-50/50 border border-brand-100 rounded-2xl p-5 mb-6">
                    <div class="flex items-center gap-2 mb-4 text-brand-700 font-bold">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3v3a2 2 0 0 1-2 2H3m18 0h-3a2 2 0 0 1-2-2V3m0 18v-3a2 2 0 0 1 2-2h3M3 16h3a2 2 0 0 1 2 2v3"/></svg>
                        Shift Kerja
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <div class="bg-surface px-4 py-2.5 rounded-xl border border-hairline shadow-sm flex items-center gap-3">
                            <span class="font-bold text-ink text-sm">Shift Pagi</span>
                            <span class="text-xs text-muted font-medium num">08:00 - 17:00</span>
                        </div>
                        <div class="bg-surface px-4 py-2.5 rounded-xl border border-hairline shadow-sm flex items-center gap-3">
                            <span class="font-bold text-ink text-sm">Shift Sore</span>
                            <span class="text-xs text-muted font-medium num">14:00 - 22:00</span>
                        </div>
                        <button class="bg-surface border border-brand-200 text-brand-600 px-4 py-2.5 rounded-xl text-sm font-semibold flex items-center gap-2 hover:bg-brand-50 transition-colors shadow-sm border-dashed">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            Atur Shift
                        </button>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button class="bg-brand-600 text-white px-6 py-2.5 rounded-xl font-bold text-sm hover:bg-brand-700 transition-colors shadow-sm w-full sm:w-auto">
                        Simpan
                    </button>
                </div>
            </section>

            <!-- Verifikasi Wajah Section -->
            <section id="wajah" class="bg-surface border border-hairline rounded-3xl p-6 md:p-8 shadow-sm">
                <div class="flex flex-col sm:flex-row justify-between items-start mb-6 gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-ink mb-1">Verifikasi Wajah (Face AI)</h2>
                        <p class="text-[13px] text-muted">Konfigurasi akurasi biometric recognition.</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 text-xs font-bold uppercase tracking-widest shrink-0 border border-emerald-100">
                        <div class="w-1.5 h-1.5 rounded-full bg-emerald-500"></div>
                        Aktif
                    </span>
                </div>

                <div class="mb-8">
                    <div class="flex justify-between items-end mb-4">
                        <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Threshold Kecocokan</label>
                        <span class="text-brand-600 font-bold text-lg num">0.40</span>
                    </div>
                    
                    <div class="relative w-full h-2 bg-canvas rounded-full mb-3 border border-hairline">
                        <div class="absolute top-0 left-0 h-full bg-brand-200 rounded-full" style="width: 40%;"></div>
                        <div class="absolute top-1/2 -translate-y-1/2 w-5 h-5 bg-brand-600 rounded-full shadow-sm cursor-pointer border-2 border-white" style="left: 40%; transform: translate(-50%, -50%);"></div>
                    </div>
                    
                    <div class="flex justify-between text-xs text-muted font-medium num">
                        <span>Lebih Longgar (0.35)</span>
                        <span>Lebih Ketat (0.50)</span>
                    </div>
                </div>

                <div class="bg-brand-50/50 border border-brand-100 rounded-xl p-4 flex gap-3 mb-6">
                    <div class="text-brand-600 shrink-0 mt-0.5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y2="16"/></svg>
                    </div>
                    <div class="text-xs text-brand-700 leading-relaxed font-medium italic">
                        "Nilai lebih rendah meningkatkan akurasi tapi lebih ketat dalam memverifikasi identitas pengguna."
                    </div>
                </div>

                <div class="flex justify-end">
                    <button class="bg-brand-600 text-white px-6 py-2.5 rounded-xl font-bold text-sm hover:bg-brand-700 transition-colors shadow-sm w-full sm:w-auto">
                        Simpan
                    </button>
                </div>
            </section>

            <!-- Finance Boundary Section (Disabled) -->
            <section id="finance" class="bg-canvas/50 border border-hairline rounded-3xl p-6 md:p-8 shadow-inner relative overflow-hidden">
                <!-- Overlay to make it look disabled -->
                <div class="absolute inset-0 bg-surface/40 z-10 pointer-events-none"></div>

                <div class="flex items-start gap-4 mb-6 opacity-60">
                    <div class="w-12 h-12 bg-canvas border border-hairline rounded-xl flex items-center justify-center shrink-0 text-muted">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-ink mb-1">Finance Boundary</h2>
                        <p class="text-[13px] text-muted">Akses Terbatas (ReadOnly)</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6 opacity-60">
                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Penggali Lembur</label>
                        <input type="text" value="1.5x (Default Peraturan Pemerintah)" disabled class="w-full bg-transparent border border-hairline rounded-xl px-4 py-2.5 text-sm text-ink font-semibold">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[11px] font-bold text-muted uppercase tracking-widest">Tarif Transportasi</label>
                        <input type="text" value="Rp 25.000 / hari" disabled class="w-full bg-transparent border border-hairline rounded-xl px-4 py-2.5 text-sm text-ink font-semibold">
                    </div>
                </div>

                <div class="bg-surface/50 border border-hairline rounded-xl p-3 text-center text-xs text-muted font-medium opacity-60">
                    Konfigurasi Keuangan (penggali lembur, tarif, potongan) diatur oleh role Keuangan.
                </div>
            </section>

        </div>
    </div>
</div>
@endsection
