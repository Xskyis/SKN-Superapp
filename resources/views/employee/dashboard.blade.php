@extends('layouts.mobile_employee')

@section('title', 'Beranda - SKN Superapp')

@section('content')

{{-- ═══ HERO SECTION ═══ --}}
<div class="hero-gradient relative overflow-hidden">
    <!-- Decorative BG circles -->
    <div class="absolute -right-16 -top-16 w-56 h-56 rounded-full bg-white/5 pointer-events-none"></div>
    <div class="absolute right-8 top-12 w-28 h-28 rounded-full bg-brand-600/20 pointer-events-none blur-xl"></div>
    <div class="absolute -left-8 bottom-0 w-40 h-40 rounded-full bg-white/5 pointer-events-none"></div>

    <div class="px-5 pt-6 pb-10 relative z-10">
        <!-- Greeting Row -->
        <div class="flex items-start justify-between mb-6">
            <div>
                <p class="text-white/60 text-xs font-semibold uppercase tracking-widest mb-1">Selamat Pagi 👋</p>
                <h1 class="text-2xl font-black text-white leading-tight">Budi Santoso</h1>
                <p class="text-white/60 text-xs font-medium mt-0.5">Senior HR Specialist • IT (Produksi)</p>
            </div>
            <div class="text-right">
                <div class="text-white/60 text-[10px] font-semibold uppercase tracking-wide">Senin</div>
                <div class="text-white font-bold text-lg leading-tight num">24 Jun</div>
                <div class="text-white/50 text-[10px] font-medium num" id="live-clock">08:24:05</div>
            </div>
        </div>

        <!-- Absensi Status Card (Hero) -->
        <div class="glass-dark rounded-3xl p-5">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></div>
                    <span class="text-xs font-bold text-white/90 uppercase tracking-widest">Absensi Hari Ini</span>
                </div>
                <span class="text-[10px] font-bold px-2.5 py-1 rounded-full bg-emerald-400/20 text-emerald-300 border border-emerald-400/30">
                    ✓ Tepat Waktu
                </span>
            </div>

            <div class="grid grid-cols-2 gap-3 mb-4">
                <!-- Check In -->
                <div class="bg-white/10 rounded-2xl p-3.5">
                    <div class="text-[9px] text-white/50 font-bold uppercase tracking-widest mb-1.5 flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" x2="3" y1="12" y2="12"/></svg>
                        Check In
                    </div>
                    <div class="text-2xl font-black text-white num">08:24</div>
                    <div class="text-[10px] text-white/50 font-medium mt-0.5">HQ – Jakarta</div>
                </div>
                <!-- Check Out -->
                <div class="bg-white/5 border border-white/10 border-dashed rounded-2xl p-3.5 flex flex-col justify-center items-center text-center cursor-pointer hover:bg-white/10 transition-colors active:scale-95" onclick="alert('Check Out')">
                    <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                    </div>
                    <div class="text-xs font-bold text-white/70">Set Check Out</div>
                </div>
            </div>

            <!-- Work Hours Bar -->
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <span class="text-[10px] text-white/60 font-semibold">Jam Kerja</span>
                    <span class="text-[10px] text-white/90 font-bold num">7j 36m / 8j 00m</span>
                </div>
                <div class="w-full bg-white/10 rounded-full h-1.5 overflow-hidden">
                    <div class="bg-gradient-to-r from-brand-600 to-emerald-400 h-1.5 rounded-full" style="width:95%; transition: width 1s ease"></div>
                </div>
                <div class="flex items-center gap-1.5 mt-2 text-[10px] text-white/50 font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="8" y="8" width="8" height="8" rx="2"/><path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/></svg>
                    Face AI: <span class="text-emerald-400 font-bold">87% Match</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ═══ SCROLLABLE BODY ═══ --}}
<div class="px-4 mt-5 space-y-5">

    {{-- Quick Access Grid --}}
    <div class="glass-card rounded-3xl p-4 shadow-sm">
        <div class="grid grid-cols-4 gap-3">
            <a href="/employee/pengajuan" class="flex flex-col items-center gap-2 group">
                <div class="w-14 h-14 bg-brand-50 rounded-2xl flex items-center justify-center text-brand-600 group-active:scale-90 transition-transform shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><circle cx="10" cy="13" r="2"/><path d="m14 17-4-4"/></svg>
                </div>
                <span class="text-[10px] font-bold text-ink text-center leading-tight">Pengajuan</span>
            </a>
            <a href="/employee/slip-gaji" class="flex flex-col items-center gap-2 group">
                <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 group-active:scale-90 transition-transform shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/></svg>
                </div>
                <span class="text-[10px] font-bold text-ink text-center leading-tight">Slip Gaji</span>
            </a>
            <a href="/employee/penugasan" class="flex flex-col items-center gap-2 group">
                <div class="w-14 h-14 bg-amber-50 rounded-2xl flex items-center justify-center text-amber-600 group-active:scale-90 transition-transform shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M9 15h6"/><path d="M9 11h6"/></svg>
                </div>
                <span class="text-[10px] font-bold text-ink text-center leading-tight">Penugasan</span>
            </a>
            <a href="/employee/pengumuman" class="flex flex-col items-center gap-2 group">
                <div class="w-14 h-14 bg-purple-50 rounded-2xl flex items-center justify-center text-purple-600 group-active:scale-90 transition-transform shadow-sm relative">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/></svg>
                    <span class="absolute top-1.5 right-1.5 w-4 h-4 rounded-full bg-brand-600 text-white text-[8px] font-black flex items-center justify-center">2</span>
                </div>
                <span class="text-[10px] font-bold text-ink text-center leading-tight">Pengumuman</span>
            </a>
        </div>
    </div>

    {{-- THP Card --}}
    <div class="bg-ink rounded-3xl p-5 shadow-md relative overflow-hidden text-white">
        <div class="absolute -right-10 -top-10 w-40 h-40 rounded-full bg-brand-600/20 blur-2xl pointer-events-none"></div>
        <div class="absolute -left-6 bottom-0 w-28 h-28 rounded-full bg-white/5 pointer-events-none"></div>

        <div class="relative z-10">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <div class="text-[10px] text-white/50 font-bold uppercase tracking-widest">Total THP</div>
                    <div class="text-[10px] text-white/40 font-medium">Periode Mei 2024</div>
                </div>
                <div class="w-8 h-8 rounded-xl bg-white/10 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                </div>
            </div>
            <div class="text-3xl font-black num mb-4">Rp10.450.000</div>
            <div class="space-y-2 border-t border-white/10 pt-4">
                <div class="flex justify-between text-xs"><span class="text-white/60">Gaji Pokok</span><span class="font-bold num">Rp8.500.000</span></div>
                <div class="flex justify-between text-xs"><span class="text-white/60">Honor Lembur</span><span class="font-bold num">Rp2.150.000</span></div>
                <div class="flex justify-between text-xs"><span class="text-white/60">Tunjangan</span><span class="font-bold num">Rp1.800.000</span></div>
                <div class="flex justify-between text-xs"><span class="text-white/60">Potongan</span><span class="font-bold text-red-400 num">-Rp2.000.000</span></div>
            </div>
            <button class="mt-4 w-full bg-white/10 hover:bg-white/20 border border-white/20 rounded-xl py-2.5 text-xs font-bold text-white transition-colors flex items-center justify-center gap-2 active:scale-95">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                Unduh Slip Gaji
            </button>
        </div>
    </div>

    {{-- Pengajuan Saya --}}
    <div class="bg-surface rounded-3xl p-5 border border-hairline shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-ink">Pengajuan Saya</h2>
            <a href="/employee/pengajuan" class="text-xs font-bold text-brand-600">Lihat Semua</a>
        </div>
        <div class="space-y-3">
            <!-- Cuti Tahunan -->
            <div class="flex items-center justify-between py-1">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="m9 16 2 2 4-4"/></svg>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-ink">Cuti Tahunan</div>
                        <div class="text-[11px] text-muted font-medium">15–16 Mei (2 Hari)</div>
                    </div>
                </div>
                <span class="text-[10px] font-bold px-2 py-1 rounded-lg bg-emerald-50 text-emerald-700">Disetujui</span>
            </div>
            <div class="border-t border-hairline"></div>
            <!-- Sakit -->
            <div class="flex items-center justify-between py-1">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.5 20.4a2 2 0 0 0 2.98 0l1.83-2.03a2 2 0 0 1 2.98 0l1.83 2.03a2 2 0 0 0 2.98 0L21 18.5V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12.5l2.08 1.83Z"/><path d="M9 10h6"/><path d="M12 7v6"/></svg>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-ink">Sakit</div>
                        <div class="text-[11px] text-muted font-medium">20 Mei (1 Hari)</div>
                    </div>
                </div>
                <span class="text-[10px] font-bold px-2 py-1 rounded-lg bg-amber-50 text-amber-700">Menunggu</span>
            </div>
            <div class="border-t border-hairline"></div>
            <!-- Lembur -->
            <div class="flex items-center justify-between py-1">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-2xl bg-red-50 text-danger flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/><path d="m15 9-6 6"/></svg>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-ink">Lembur Weekend</div>
                        <div class="text-[11px] text-muted font-medium">22 Mei (5 Jam)</div>
                    </div>
                </div>
                <span class="text-[10px] font-bold px-2 py-1 rounded-lg bg-red-50 text-danger">Ditolak</span>
            </div>
        </div>
    </div>

    {{-- Bottom Row: Sisa Cuti + Pengumuman --}}
    <div class="grid grid-cols-2 gap-4">
        <!-- Sisa Cuti -->
        <div class="bg-surface rounded-3xl p-4 border border-hairline shadow-sm flex flex-col">
            <div class="text-xs font-bold text-ink mb-3">Sisa Cuti</div>
            <div class="flex flex-col items-center justify-center flex-1">
                <div class="relative w-20 h-20 mb-2">
                    <svg class="w-20 h-20 -rotate-90" viewBox="0 0 36 36">
                        <path stroke="#E3E8EC" stroke-width="3.5" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                        <path stroke="#1E50F0" stroke-width="3.5" stroke-linecap="round" stroke-dasharray="50, 100" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-xl font-black text-ink num">6</span>
                        <span class="text-[8px] text-muted font-bold uppercase">Hari</span>
                    </div>
                </div>
                <span class="text-[10px] text-muted font-medium text-center leading-snug">6 dari 12 hari tersisa</span>
            </div>
        </div>

        <!-- Pengumuman -->
        <div class="bg-surface rounded-3xl p-4 border border-hairline shadow-sm flex flex-col">
            <div class="flex items-center justify-between mb-3">
                <div class="text-xs font-bold text-ink">Pengumuman</div>
                <span class="w-5 h-5 rounded-full bg-brand-600 text-white text-[9px] font-black flex items-center justify-center">2</span>
            </div>
            <div class="space-y-2.5 flex-1">
                <div class="cursor-pointer group">
                    <p class="text-[11px] font-bold text-ink group-hover:text-brand-600 transition-colors leading-snug">Kebijakan WFH Baru Juni 2024</p>
                    <p class="text-[9px] text-muted mt-0.5">2 jam lalu • HR</p>
                </div>
                <div class="border-t border-hairline"></div>
                <div class="cursor-pointer group">
                    <p class="text-[11px] font-bold text-ink group-hover:text-brand-600 transition-colors leading-snug">Maintenance SKN Portal</p>
                    <p class="text-[9px] text-muted mt-0.5">Kemarin • IT</p>
                </div>
            </div>
        </div>
    </div>

</div>{{-- end .px-4 --}}

<script>
    // Live Clock
    function updateClock() {
        const now = new Date();
        const h = String(now.getHours()).padStart(2,'0');
        const m = String(now.getMinutes()).padStart(2,'0');
        const s = String(now.getSeconds()).padStart(2,'0');
        const el = document.getElementById('live-clock');
        if (el) el.textContent = `${h}:${m}:${s}`;
    }
    updateClock();
    setInterval(updateClock, 1000);
</script>
@endsection
