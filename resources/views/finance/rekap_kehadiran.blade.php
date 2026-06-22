@extends('layouts.finance')

@section('title', 'Rekap Kehadiran - SKN Superapp')

@php
    $periodLabel = \Carbon\Carbon::createFromFormat('Y-m', $period)->translatedFormat('F Y');
@endphp

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col xl:flex-row xl:items-end justify-between gap-4">
        <div>
            <p class="text-xs font-black uppercase tracking-[0.24em] text-brand-600 mb-2">Attendance Recap</p>
            <h1 class="text-3xl font-black text-ink tracking-tight">Rekap Kehadiran</h1>
            <p class="text-muted mt-1">Read-only untuk Finance. Koreksi absensi tetap dikelola HRD dan menjadi dasar potongan payroll.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <form method="GET" action="{{ route('finance.attendance-recap.page') }}">
                <input type="month" name="period" value="{{ $period }}" onchange="this.form.submit()" class="bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm font-bold text-ink outline-none focus:ring-2 focus:ring-brand-600">
            </form>
            <a href="{{ route('finance.payroll.page', ['period' => $period]) }}" class="bg-brand-600 hover:bg-brand-700 text-white px-5 py-2.5 rounded-xl text-sm font-black transition shadow-sm">Buka Payroll</a>
        </div>
    </div>

    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
        <div class="bg-surface rounded-2xl p-5 border border-hairline shadow-sm">
            <p class="text-xs text-muted font-bold uppercase tracking-widest mb-2">Total Hadir</p>
            <p class="text-3xl font-black num">{{ $stats['present'] }}</p>
        </div>
        <div class="bg-surface rounded-2xl p-5 border border-hairline shadow-sm">
            <p class="text-xs text-muted font-bold uppercase tracking-widest mb-2">Terlambat</p>
            <p class="text-3xl font-black text-danger num">{{ $stats['late_count'] }}</p>
        </div>
        <div class="bg-surface rounded-2xl p-5 border border-hairline shadow-sm">
            <p class="text-xs text-muted font-bold uppercase tracking-widest mb-2">Menit Telat</p>
            <p class="text-3xl font-black num">{{ $stats['late_minutes'] }}</p>
        </div>
        <div class="bg-surface rounded-2xl p-5 border border-hairline shadow-sm">
            <p class="text-xs text-muted font-bold uppercase tracking-widest mb-2">Tugas Luar/Izin</p>
            <p class="text-3xl font-black num">{{ $stats['field_duty'] + $stats['leave_like'] }}</p>
        </div>
        <div class="bg-red-50 rounded-2xl p-5 border border-red-100 shadow-sm">
            <p class="text-xs text-danger font-bold uppercase tracking-widest mb-2">Potongan Telat</p>
            <p class="text-3xl font-black text-danger num">Rp{{ number_format($stats['late_deduction'], 0, ',', '.') }}</p>
        </div>
    </section>

    <section class="bg-brand-50 border border-brand-100 rounded-2xl p-5">
        <p class="font-black text-brand-700">Alur data: absensi pegawai -> koreksi/verifikasi HRD -> rekap kehadiran Finance -> potongan keterlambatan di payroll.</p>
    </section>

    <section class="bg-surface rounded-2xl border border-hairline shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-hairline flex items-center justify-between">
            <div>
                <h2 class="text-lg font-black text-ink">Detail Rekap per Pegawai</h2>
                <p class="text-sm text-muted">Periode {{ $periodLabel }}.</p>
            </div>
            <span class="text-xs font-black text-muted uppercase tracking-widest">Read-only</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1000px] text-left">
                <thead class="bg-canvas border-b border-hairline">
                    <tr class="text-[11px] font-black text-muted uppercase tracking-widest">
                        <th class="px-6 py-4">Pegawai</th>
                        <th class="px-6 py-4">Departemen</th>
                        <th class="px-6 py-4 text-center">Hadir</th>
                        <th class="px-6 py-4 text-center">Terlambat</th>
                        <th class="px-6 py-4 text-center">Menit Telat</th>
                        <th class="px-6 py-4 text-center">Tugas Luar</th>
                        <th class="px-6 py-4 text-center">Izin/Cuti/Sakit</th>
                        <th class="px-6 py-4 text-right">Potongan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-hairline text-sm">
                    @forelse ($rows as $row)
                        <tr class="hover:bg-canvas/50">
                            <td class="px-6 py-4">
                                <div class="font-black text-ink">{{ $row['employee']?->name ?? '-' }}</div>
                                <div class="text-xs text-muted font-semibold">{{ $row['employee']?->nik }}</div>
                            </td>
                            <td class="px-6 py-4">{{ $row['employee']?->department?->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-center font-black num">{{ $row['present'] }}</td>
                            <td class="px-6 py-4 text-center font-black text-danger num">{{ $row['late_count'] }}</td>
                            <td class="px-6 py-4 text-center font-black num">{{ $row['late_minutes'] }}</td>
                            <td class="px-6 py-4 text-center font-black num">{{ $row['field_duty'] }}</td>
                            <td class="px-6 py-4 text-center font-black num">{{ $row['leave_like'] }}</td>
                            <td class="px-6 py-4 text-right font-black text-danger num">-Rp{{ number_format($row['late_deduction'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-6 py-10 text-center text-muted font-semibold">Belum ada data absensi periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
