@extends('layouts.mobile_employee')

@section('title', 'Dashboard Pegawai - SKN Superapp')

@php
    $statusLabels = [
        'present' => 'Hadir',
        'late' => 'Terlambat',
        'permission' => 'Izin',
        'leave' => 'Cuti',
        'sick' => 'Sakit',
        'field_duty' => 'Tugas Luar',
        'absent' => 'Tidak Hadir',
        'rejected_face' => 'Ditolak Wajah',
        'rejected_location' => 'Ditolak Lokasi',
    ];
    $payroll = $latestPayroll;
@endphp

@section('content')
<div class="hero-gradient px-5 pt-6 pb-8 text-white">
    <div class="flex items-start justify-between gap-4">
        <div class="min-w-0">
            <p class="text-white/60 text-xs font-semibold uppercase tracking-widest mb-1">Dashboard Pegawai</p>
            <h1 class="text-2xl font-black leading-tight truncate">{{ $employee->name }}</h1>
            <p class="text-white/60 text-xs font-medium mt-1 truncate">{{ $employee->jobClass?->name ?? 'Pegawai' }} - {{ $employee->department?->name ?? 'Departemen' }}</p>
        </div>
        <div class="text-right shrink-0">
            <div class="text-white/60 text-[10px] font-semibold uppercase tracking-wide">{{ now()->translatedFormat('l') }}</div>
            <div class="text-white font-bold text-lg leading-tight num">{{ now()->translatedFormat('d M') }}</div>
            <div class="text-white/50 text-[10px] font-medium num" id="live-clock">{{ now()->format('H:i:s') }}</div>
        </div>
    </div>

    <div class="mt-6 glass-dark rounded-3xl p-5">
        <div class="flex items-center justify-between mb-4">
            <span class="text-xs font-bold text-white/90 uppercase tracking-widest">Absensi Hari Ini</span>
            <span class="rounded-full border border-white/10 bg-white/10 px-2.5 py-1 text-[10px] font-bold">
                {{ $todayAttendance ? ($statusLabels[$todayAttendance->status] ?? $todayAttendance->status) : 'Belum Absen' }}
            </span>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div class="rounded-2xl bg-white/10 p-3.5">
                <div class="text-[9px] text-white/50 font-bold uppercase tracking-widest mb-1.5">Check In</div>
                <div class="text-2xl font-black num">{{ $todayAttendance?->check_in_at?->format('H:i') ?? '--:--' }}</div>
                <div class="text-[10px] text-white/50 font-medium mt-0.5">{{ $employee->workLocation?->name ?? 'Lokasi kerja' }}</div>
            </div>
            <a href="{{ route('pegawai.absen') }}" class="rounded-2xl border border-white/10 border-dashed bg-white/5 p-3.5 flex flex-col justify-center items-center text-center active:scale-95">
                <div class="text-xs font-bold text-white/80">Absen Wajah</div>
                <div class="text-[10px] text-white/50 mt-1">Face AI 70%</div>
            </a>
        </div>
    </div>
</div>

<div class="px-4 mt-5 space-y-5">
    <section class="grid grid-cols-3 gap-3">
        <div class="bg-surface rounded-3xl p-4 border border-hairline shadow-sm text-center">
            <div class="text-2xl font-black text-ink num">{{ $recentAttendances->count() }}</div>
            <div class="text-[10px] text-muted font-bold uppercase mt-1">Riwayat</div>
        </div>
        <div class="bg-surface rounded-3xl p-4 border border-hairline shadow-sm text-center">
            <div class="text-2xl font-black text-ink num">{{ $leaveRequests->where('status', 'pending')->count() + $overtimeRequests->where('status', 'pending')->count() }}</div>
            <div class="text-[10px] text-muted font-bold uppercase mt-1">Pending</div>
        </div>
        <div class="bg-surface rounded-3xl p-4 border border-hairline shadow-sm text-center">
            <div class="text-2xl font-black text-ink num">{{ $announcements->count() }}</div>
            <div class="text-[10px] text-muted font-bold uppercase mt-1">Info</div>
        </div>
    </section>

    <section class="bg-surface rounded-3xl p-5 border border-hairline shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-ink">Komponen Gaji Terakhir</h2>
            <span class="text-xs font-bold text-muted">Keuangan</span>
        </div>
        <div class="text-3xl font-black text-ink num mb-4">Rp{{ number_format($payroll?->take_home_pay ?? 0, 0, ',', '.') }}</div>
        <div class="space-y-2">
            <div class="flex justify-between text-xs"><span class="text-muted">Gaji Pokok</span><span class="font-bold num">Rp{{ number_format($payroll?->base_salary ?? 0, 0, ',', '.') }}</span></div>
            <div class="flex justify-between text-xs"><span class="text-muted">Honor Lembur</span><span class="font-bold num">Rp{{ number_format($payroll?->overtime_pay ?? 0, 0, ',', '.') }}</span></div>
            <div class="flex justify-between text-xs"><span class="text-muted">Potongan</span><span class="font-bold text-danger num">-Rp{{ number_format($payroll?->total_deductions ?? 0, 0, ',', '.') }}</span></div>
        </div>
    </section>

    <section class="bg-surface rounded-3xl p-5 border border-hairline shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-ink">Status Pengajuan</h2>
            <span class="text-xs font-bold text-brand-600">Terbaru</span>
        </div>
        <div class="space-y-3">
            @foreach ($leaveRequests as $request)
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <div class="text-sm font-bold text-ink">{{ ['leave' => 'Cuti', 'sick' => 'Sakit', 'permission' => 'Izin'][$request->type] ?? ucfirst($request->type) }}</div>
                        <div class="text-[11px] text-muted">{{ $request->start_date?->translatedFormat('d M') }} - {{ $request->end_date?->translatedFormat('d M') }}</div>
                    </div>
                    <span class="rounded-lg bg-canvas px-2 py-1 text-[10px] font-bold text-ink">{{ ucfirst($request->status) }}</span>
                </div>
            @endforeach
            @foreach ($overtimeRequests as $request)
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <div class="text-sm font-bold text-ink">Lembur</div>
                        <div class="text-[11px] text-muted">{{ $request->overtime_date?->translatedFormat('d M') }} - {{ number_format($request->hours, 2, ',', '.') }} jam</div>
                    </div>
                    <span class="rounded-lg bg-canvas px-2 py-1 text-[10px] font-bold text-ink">{{ ucfirst($request->status) }}</span>
                </div>
            @endforeach
            @if ($leaveRequests->isEmpty() && $overtimeRequests->isEmpty())
                <p class="text-sm text-muted">Belum ada pengajuan.</p>
            @endif
        </div>
    </section>

    <section class="bg-surface rounded-3xl p-5 border border-hairline shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-ink">Pengumuman</h2>
            <span class="text-xs font-bold text-muted">{{ $announcements->count() }} terbaru</span>
        </div>
        <div class="space-y-3">
            @forelse ($announcements as $announcement)
                <div>
                    <p class="text-sm font-bold text-ink leading-snug">{{ $announcement->title }}</p>
                    <p class="text-[11px] text-muted mt-1">{{ $announcement->published_at?->diffForHumans() ?? $announcement->created_at?->diffForHumans() }}</p>
                </div>
                <div class="border-t border-hairline"></div>
            @empty
                <p class="text-sm text-muted">Belum ada pengumuman aktif.</p>
            @endforelse
        </div>
    </section>
</div>

<script>
    function updateClock() {
        const now = new Date();
        const el = document.getElementById('live-clock');
        if (el) el.textContent = `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}:${String(now.getSeconds()).padStart(2, '0')}`;
    }
    updateClock();
    setInterval(updateClock, 1000);
</script>
@endsection
