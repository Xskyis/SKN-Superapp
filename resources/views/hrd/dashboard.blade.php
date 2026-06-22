@extends('layouts.app')

@section('title', 'Dashboard HRD - SKN Superapp')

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
        'outside_radius' => 'Di Luar Radius',
    ];

    $leaveTypeLabels = [
        'permission' => 'Izin',
        'leave' => 'Cuti',
        'sick' => 'Sakit',
    ];

    $totalBreakdown = collect($attendanceBreakdown ?? [])->sum('value');
@endphp

@section('content')
<div class="w-full max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
        <div class="min-w-0">
            <p class="text-xs font-bold uppercase tracking-widest text-brand-600 mb-2">Pusat kontrol HRD</p>
            <h1 class="text-2xl sm:text-3xl font-bold text-ink mb-1">Dashboard HRD</h1>
            <p class="text-sm sm:text-base text-muted max-w-3xl">
                Pantau absensi wajah dan lokasi, pengajuan pegawai, tugas luar, serta rekap lembur approved yang diteruskan ke Keuangan.
            </p>
        </div>

        <form method="GET" action="{{ route('hrd.dashboard') }}" class="bg-surface border border-hairline rounded-2xl p-3 shadow-sm grid grid-cols-1 sm:grid-cols-[1fr_1fr_auto_auto] gap-2 w-full xl:w-auto">
            <label class="sr-only" for="start_date">Tanggal mulai</label>
            <input id="start_date" type="date" name="start_date" value="{{ $stats['start_date'] ?? now()->toDateString() }}" class="bg-canvas border border-hairline rounded-xl px-3 py-2.5 text-sm text-ink focus:ring-2 focus:ring-brand-500 outline-none">
            <label class="sr-only" for="end_date">Tanggal selesai</label>
            <input id="end_date" type="date" name="end_date" value="{{ $stats['end_date'] ?? now()->toDateString() }}" class="bg-canvas border border-hairline rounded-xl px-3 py-2.5 text-sm text-ink focus:ring-2 focus:ring-brand-500 outline-none">
            <button type="submit" class="inline-flex items-center justify-center gap-2 bg-brand-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-brand-700 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M7 12h10"/><path d="M10 18h4"/></svg>
                Filter
            </button>
            <a href="{{ route('hrd.dashboard.export', ['start_date' => $stats['start_date'] ?? now()->toDateString(), 'end_date' => $stats['end_date'] ?? now()->toDateString()]) }}" class="inline-flex items-center justify-center gap-2 bg-surface border border-brand-600 text-brand-600 px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-brand-50 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                CSV
            </a>
        </form>
    </div>

    <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="md:col-span-2 bg-ink text-white rounded-2xl p-5 sm:p-6 shadow-sm overflow-hidden relative">
            <div class="relative z-10">
                <div class="flex flex-wrap items-center gap-2 mb-4">
                    <span class="px-3 py-1 rounded-full bg-white/10 text-xs font-bold uppercase tracking-wider">Periode</span>
                    <span class="text-sm font-semibold">{{ $stats['period_label'] ?? '-' }}</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-bold mb-2">Alur wajib HRD sesuai soal terlihat di satu tempat.</h2>
                <p class="text-white/75 text-sm sm:text-base max-w-3xl">
                    Pegawai absen memakai wajah dan lokasi, HRD memeriksa anomali serta menyetujui atau menolak cuti, sakit, izin, dan lembur. Rekap hadir serta lembur approved menjadi bahan untuk role Keuangan.
                </p>
            </div>
        </div>

        <div class="bg-surface border border-hairline rounded-2xl p-5 sm:p-6 shadow-sm">
            <div class="text-sm font-semibold text-muted mb-1">Lembur approved diteruskan</div>
            <div class="flex items-end gap-2">
                <div class="text-4xl font-bold text-ink num">{{ number_format($stats['approved_overtime_hours'] ?? 0, 2, ',', '.') }}</div>
                <div class="pb-1 text-sm font-semibold text-muted">jam</div>
            </div>
            <p class="text-xs text-muted mt-3">HRD hanya memvalidasi. Perhitungan nominal honor lembur tetap di role Keuangan.</p>
        </div>
    </section>

    <section class="grid grid-cols-2 lg:grid-cols-5 gap-3 sm:gap-4">
        <a href="{{ route('hrd.employees.index') }}" class="bg-surface border border-hairline rounded-2xl p-4 sm:p-5 shadow-sm hover:border-brand-200 hover:bg-brand-50/30 transition-colors">
            <div class="text-xs font-bold text-muted uppercase tracking-widest mb-3">Pegawai aktif</div>
            <div class="text-3xl font-bold text-ink num">{{ number_format($stats['total_employees'] ?? 0, 0, ',', '.') }}</div>
        </a>
        <a href="{{ route('hrd.attendances.page', ['date' => $stats['start_date'] ?? null]) }}" class="bg-surface border border-hairline rounded-2xl p-4 sm:p-5 shadow-sm hover:border-green-200 hover:bg-green-50/40 transition-colors">
            <div class="text-xs font-bold text-muted uppercase tracking-widest mb-3">Masuk</div>
            <div class="text-3xl font-bold text-ink num">{{ number_format($stats['present'] ?? 0, 0, ',', '.') }}</div>
        </a>
        <a href="{{ route('hrd.attendances.page', ['date' => $stats['start_date'] ?? null, 'status' => 'late']) }}" class="bg-surface border border-hairline rounded-2xl p-4 sm:p-5 shadow-sm hover:border-yellow-200 hover:bg-yellow-50/40 transition-colors">
            <div class="text-xs font-bold text-muted uppercase tracking-widest mb-3">Terlambat</div>
            <div class="text-3xl font-bold text-ink num">{{ number_format($stats['late'] ?? 0, 0, ',', '.') }}</div>
        </a>
        <a href="{{ route('hrd.attendances.page', ['date' => $stats['start_date'] ?? null, 'status' => 'field_duty']) }}" class="bg-surface border border-hairline rounded-2xl p-4 sm:p-5 shadow-sm hover:border-cyan-200 hover:bg-cyan-50/40 transition-colors">
            <div class="text-xs font-bold text-muted uppercase tracking-widest mb-3">Tugas luar</div>
            <div class="text-3xl font-bold text-ink num">{{ number_format($stats['field_duty'] ?? 0, 0, ',', '.') }}</div>
        </a>
        <a href="{{ route('hrd.verifications.page') }}" class="bg-surface border border-hairline rounded-2xl p-4 sm:p-5 shadow-sm hover:border-red-200 hover:bg-red-50/40 transition-colors">
            <div class="text-xs font-bold text-muted uppercase tracking-widest mb-3">Pending approval</div>
            <div class="text-3xl font-bold text-ink num">{{ number_format($stats['pending_requests'] ?? 0, 0, ',', '.') }}</div>
        </a>
    </section>

    <section class="grid grid-cols-2 lg:grid-cols-5 gap-3 sm:gap-4">
        <a href="{{ route('hrd.attendances.page', ['date' => $stats['start_date'] ?? null, 'status' => 'permission']) }}" class="bg-surface border border-hairline rounded-2xl p-4 shadow-sm hover:bg-canvas transition-colors">
            <div class="text-xs font-bold text-muted uppercase tracking-widest mb-2">Izin</div>
            <div class="text-2xl font-bold text-ink num">{{ number_format($stats['permission'] ?? 0, 0, ',', '.') }}</div>
        </a>
        <a href="{{ route('hrd.attendances.page', ['date' => $stats['start_date'] ?? null, 'status' => 'leave']) }}" class="bg-surface border border-hairline rounded-2xl p-4 shadow-sm hover:bg-canvas transition-colors">
            <div class="text-xs font-bold text-muted uppercase tracking-widest mb-2">Cuti</div>
            <div class="text-2xl font-bold text-ink num">{{ number_format($stats['leave'] ?? 0, 0, ',', '.') }}</div>
        </a>
        <a href="{{ route('hrd.attendances.page', ['date' => $stats['start_date'] ?? null, 'status' => 'sick']) }}" class="bg-surface border border-hairline rounded-2xl p-4 shadow-sm hover:bg-canvas transition-colors">
            <div class="text-xs font-bold text-muted uppercase tracking-widest mb-2">Sakit</div>
            <div class="text-2xl font-bold text-ink num">{{ number_format($stats['sick'] ?? 0, 0, ',', '.') }}</div>
        </a>
        <a href="{{ route('hrd.attendances.page', ['date' => $stats['start_date'] ?? null, 'status' => 'rejected_face']) }}" class="bg-surface border border-red-100 rounded-2xl p-4 shadow-sm hover:bg-red-50 transition-colors">
            <div class="text-xs font-bold text-red-600 uppercase tracking-widest mb-2">Ditolak wajah</div>
            <div class="text-2xl font-bold text-ink num">{{ number_format($stats['rejected_face'] ?? 0, 0, ',', '.') }}</div>
        </a>
        <a href="{{ route('hrd.attendances.page', ['date' => $stats['start_date'] ?? null, 'status' => 'rejected_location']) }}" class="bg-surface border border-red-100 rounded-2xl p-4 shadow-sm hover:bg-red-50 transition-colors">
            <div class="text-xs font-bold text-red-600 uppercase tracking-widest mb-2">Ditolak lokasi</div>
            <div class="text-2xl font-bold text-ink num">{{ number_format($stats['rejected_location'] ?? 0, 0, ',', '.') }}</div>
        </a>
    </section>

    <section class="grid grid-cols-1 xl:grid-cols-12 gap-4 lg:gap-6">
        <div class="xl:col-span-4 bg-surface border border-hairline rounded-2xl p-5 sm:p-6 shadow-sm">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-lg font-bold text-ink">Komposisi Absensi</h2>
                    <p class="text-sm text-muted">Data periode terpilih</p>
                </div>
                <a href="{{ route('hrd.attendances.page') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">Detail</a>
            </div>

            <div class="space-y-4">
                @foreach ($attendanceBreakdown as $item)
                    @php
                        $percent = $totalBreakdown > 0 ? round(($item['value'] / $totalBreakdown) * 100) : 0;
                    @endphp
                    <div>
                        <div class="flex items-center justify-between gap-3 mb-2">
                            <span class="text-sm font-semibold text-ink">{{ $item['label'] }}</span>
                            <span class="text-sm font-bold text-muted num">{{ number_format($item['value'], 0, ',', '.') }}</span>
                        </div>
                        <div class="h-2.5 rounded-full bg-canvas overflow-hidden">
                            <div class="h-full {{ $item['class'] }} rounded-full" style="width: {{ $percent }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="xl:col-span-8 bg-surface border border-hairline rounded-2xl shadow-sm overflow-hidden">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-5 sm:p-6 border-b border-hairline">
                <div>
                    <h2 class="text-lg font-bold text-ink">Antrian Verifikasi HRD</h2>
                    <p class="text-sm text-muted">Cuti, izin, sakit, dan lembur yang masih menunggu keputusan.</p>
                </div>
                <a href="{{ route('hrd.verifications.page') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-brand-600 text-white text-sm font-semibold hover:bg-brand-700">Buka Verifikasi</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left">
                    <thead>
                        <tr class="text-xs font-bold text-muted uppercase tracking-wider border-b border-hairline">
                            <th class="py-4 px-5">Pegawai</th>
                            <th class="py-4 px-5">Jenis</th>
                            <th class="py-4 px-5">Tanggal</th>
                            <th class="py-4 px-5">Catatan</th>
                            <th class="py-4 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @foreach ($pendingLeaveRequests as $request)
                            <tr class="border-b border-hairline last:border-0 hover:bg-canvas">
                                <td class="py-4 px-5">
                                    <div class="font-semibold text-ink">{{ $request->employee?->name ?? '-' }}</div>
                                    <div class="text-xs text-muted">{{ $request->employee?->department?->name ?? '-' }}</div>
                                </td>
                                <td class="py-4 px-5">
                                    <span class="inline-flex px-2.5 py-1 rounded-full bg-yellow-50 text-warning text-xs font-bold">{{ $leaveTypeLabels[$request->type] ?? ucfirst($request->type) }}</span>
                                </td>
                                <td class="py-4 px-5 text-muted num">{{ $request->start_date?->translatedFormat('d M Y') }} - {{ $request->end_date?->translatedFormat('d M Y') }}</td>
                                <td class="py-4 px-5 text-muted max-w-xs truncate">{{ $request->reason }}</td>
                                <td class="py-4 px-5 text-right">
                                    <a href="{{ route('hrd.verifications.page') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">Review</a>
                                </td>
                            </tr>
                        @endforeach

                        @foreach ($pendingOvertimeRequests as $request)
                            <tr class="border-b border-hairline last:border-0 hover:bg-canvas">
                                <td class="py-4 px-5">
                                    <div class="font-semibold text-ink">{{ $request->employee?->name ?? '-' }}</div>
                                    <div class="text-xs text-muted">{{ $request->employee?->department?->name ?? '-' }}</div>
                                </td>
                                <td class="py-4 px-5">
                                    <span class="inline-flex px-2.5 py-1 rounded-full bg-blue-50 text-info text-xs font-bold">Lembur</span>
                                </td>
                                <td class="py-4 px-5 text-muted num">{{ $request->overtime_date?->translatedFormat('d M Y') }}</td>
                                <td class="py-4 px-5 text-muted">{{ number_format($request->hours, 2, ',', '.') }} jam</td>
                                <td class="py-4 px-5 text-right">
                                    <a href="{{ route('hrd.verifications.page') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">Review</a>
                                </td>
                            </tr>
                        @endforeach

                        @if ($pendingLeaveRequests->isEmpty() && $pendingOvertimeRequests->isEmpty())
                            <tr>
                                <td colspan="5" class="py-10 px-5 text-center text-muted">Tidak ada pengajuan pending.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-3 gap-4 lg:gap-6">
        <div class="bg-surface border border-hairline rounded-2xl shadow-sm overflow-hidden">
            <div class="p-5 border-b border-hairline">
                <h2 class="text-lg font-bold text-ink">Anomali Absensi</h2>
                <p class="text-sm text-muted">Ditolak wajah, ditolak lokasi, atau flag anomali.</p>
            </div>
            <div class="divide-y divide-hairline">
                @forelse ($latestAnomalies as $attendance)
                    <a href="{{ route('hrd.attendances.page', ['date' => $attendance->attendance_date?->toDateString(), 'anomaly' => 1]) }}" class="block p-5 hover:bg-canvas">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="font-semibold text-ink">{{ $attendance->employee?->name ?? '-' }}</div>
                                <div class="text-xs text-muted">{{ $attendance->attendance_date?->translatedFormat('d M Y') }} - {{ $attendance->workLocation?->name ?? 'Lokasi tidak tercatat' }}</div>
                            </div>
                            <span class="shrink-0 px-2.5 py-1 rounded-full bg-red-50 text-red-600 text-xs font-bold">{{ $statusLabels[$attendance->status] ?? $attendance->status }}</span>
                        </div>
                        <p class="text-xs text-muted mt-3 line-clamp-2">{{ $attendance->face_error_message ?? $attendance->location_error_message ?? $attendance->anomaly_reason ?? 'Perlu dicek HRD.' }}</p>
                    </a>
                @empty
                    <div class="p-5 text-sm text-muted">Tidak ada anomali pada periode ini.</div>
                @endforelse
            </div>
        </div>

        <div class="bg-surface border border-hairline rounded-2xl shadow-sm overflow-hidden">
            <div class="p-5 border-b border-hairline">
                <h2 class="text-lg font-bold text-ink">Tugas Luar Aktif</h2>
                <p class="text-sm text-muted">Dipakai untuk validasi geofence di luar lokasi utama.</p>
            </div>
            <div class="divide-y divide-hairline">
                @forelse ($activeFieldAssignments as $assignment)
                    <a href="{{ route('hrd.assignments.page') }}" class="block p-5 hover:bg-canvas">
                        <div class="font-semibold text-ink">{{ $assignment->title }}</div>
                        <div class="text-xs text-muted mt-1">
                            {{ $assignment->employee?->name ?? $assignment->department?->name ?? 'Target umum' }}
                        </div>
                        <div class="text-xs text-muted mt-2 num">
                            {{ $assignment->start_date?->translatedFormat('d M Y') }}{{ $assignment->end_date ? ' - '.$assignment->end_date->translatedFormat('d M Y') : '' }}
                        </div>
                    </a>
                @empty
                    <div class="p-5 text-sm text-muted">Tidak ada tugas luar aktif.</div>
                @endforelse
            </div>
        </div>

        <div class="bg-surface border border-hairline rounded-2xl shadow-sm overflow-hidden">
            <div class="p-5 border-b border-hairline">
                <h2 class="text-lg font-bold text-ink">Lembur Approved</h2>
                <p class="text-sm text-muted">Rekap jam tervalidasi HRD untuk diteruskan ke Keuangan.</p>
            </div>
            <div class="divide-y divide-hairline">
                @forelse ($approvedOvertimes as $overtime)
                    <a href="{{ route('hrd.verifications.page') }}" class="block p-5 hover:bg-canvas">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="font-semibold text-ink">{{ $overtime->employee?->name ?? '-' }}</div>
                                <div class="text-xs text-muted">{{ $overtime->employee?->department?->name ?? '-' }}</div>
                            </div>
                            <span class="text-sm font-bold text-success num">{{ number_format($overtime->hours, 2, ',', '.') }} jam</span>
                        </div>
                        <div class="text-xs text-muted mt-2 num">{{ $overtime->overtime_date?->translatedFormat('d M Y') }}</div>
                    </a>
                @empty
                    <div class="p-5 text-sm text-muted">Belum ada lembur approved pada periode ini.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-3 sm:gap-4">
        <a href="{{ route('hrd.employees.index') }}" class="bg-surface border border-hairline rounded-2xl p-4 min-h-28 flex flex-col items-center justify-center gap-3 hover:bg-canvas hover:border-brand-200 transition-all group">
            <span class="text-muted group-hover:text-brand-600"><svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/></svg></span>
            <span class="text-sm font-semibold text-ink text-center">Tambah Pegawai</span>
        </a>
        <a href="{{ route('hrd.verifications.page') }}" class="bg-surface border border-hairline rounded-2xl p-4 min-h-28 flex flex-col items-center justify-center gap-3 hover:bg-canvas hover:border-brand-200 transition-all group">
            <span class="text-muted group-hover:text-brand-600"><svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg></span>
            <span class="text-sm font-semibold text-ink text-center">Verifikasi</span>
        </a>
        <a href="{{ route('hrd.attendances.page', ['anomaly' => 1]) }}" class="bg-surface border border-hairline rounded-2xl p-4 min-h-28 flex flex-col items-center justify-center gap-3 hover:bg-canvas hover:border-red-200 transition-all group">
            <span class="text-muted group-hover:text-red-600"><svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/><line x1="12" x2="12" y1="9" y2="13"/><line x1="12" x2="12.01" y1="17" y2="17"/></svg></span>
            <span class="text-sm font-semibold text-ink text-center">Anomali Absensi</span>
        </a>
        <a href="{{ route('hrd.assignments.page') }}" class="bg-surface border border-hairline rounded-2xl p-4 min-h-28 flex flex-col items-center justify-center gap-3 hover:bg-canvas hover:border-brand-200 transition-all group">
            <span class="text-muted group-hover:text-brand-600"><svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M9 15h6"/><path d="M9 11h6"/></svg></span>
            <span class="text-sm font-semibold text-ink text-center">Penugasan</span>
        </a>
        <a href="{{ route('hrd.announcements.page') }}" class="bg-surface border border-hairline rounded-2xl p-4 min-h-28 flex flex-col items-center justify-center gap-3 hover:bg-canvas hover:border-brand-200 transition-all group">
            <span class="text-muted group-hover:text-brand-600"><svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg></span>
            <span class="text-sm font-semibold text-ink text-center">Pengumuman</span>
        </a>
        <a href="{{ route('hrd.settings.page') }}#lokasi" class="bg-surface border border-hairline rounded-2xl p-4 min-h-28 flex flex-col items-center justify-center gap-3 hover:bg-canvas hover:border-brand-200 transition-all group">
            <span class="text-muted group-hover:text-brand-600"><svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></span>
            <span class="text-sm font-semibold text-ink text-center">Lokasi & Geofence</span>
        </a>
    </section>
</div>
@endsection
