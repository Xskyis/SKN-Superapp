@extends('layouts.finance')

@section('title', 'Dashboard Keuangan - SKN Superapp')

@php
    $maxComposition = max($composition ? array_values($composition) : [1]);
    $periodLabel = \Carbon\Carbon::createFromFormat('Y-m', $period)->translatedFormat('F Y');
@endphp

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col xl:flex-row xl:items-end justify-between gap-4">
        <div>
            <p class="text-xs font-black uppercase tracking-[0.24em] text-brand-600 mb-2">Finance Dashboard</p>
            <h1 class="text-3xl font-black text-ink tracking-tight">Dashboard Keuangan</h1>
            <p class="text-muted mt-1">Pantau dan proses payroll periode {{ $periodLabel }}.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <form method="GET" action="{{ route('finance.dashboard') }}">
                <input type="month" name="period" value="{{ $period }}" onchange="this.form.submit()" class="bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm font-bold text-ink outline-none focus:ring-2 focus:ring-brand-600">
            </form>
            <form method="POST" action="{{ route('api.finance.payrolls.generate') }}" data-generate-payroll>
                @csrf
                <input type="hidden" name="period" value="{{ $period }}">
                <button class="bg-brand-600 hover:bg-brand-700 text-white px-5 py-2.5 rounded-xl text-sm font-black shadow-sm transition" type="submit">Generate Payroll</button>
            </form>
            <a href="{{ route('api.finance.exports.payroll', ['period' => $period]) }}" class="bg-surface border border-brand-200 hover:bg-brand-50 text-brand-700 px-5 py-2.5 rounded-xl text-sm font-black shadow-sm transition">Export Laporan</a>
        </div>
    </div>

    <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-surface rounded-2xl p-5 border border-hairline shadow-sm">
            <p class="text-xs text-muted font-bold uppercase tracking-widest mb-2">Total Gaji Pokok</p>
            <p class="text-2xl font-black num">Rp{{ number_format($stats['total_base_salary'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-surface rounded-2xl p-5 border border-hairline shadow-sm">
            <p class="text-xs text-muted font-bold uppercase tracking-widest mb-2">Total Honor Lembur</p>
            <p class="text-2xl font-black num">Rp{{ number_format($stats['total_overtime_pay'], 0, ',', '.') }}</p>
            <p class="text-[11px] text-muted mt-1">Hanya pengajuan disetujui HRD</p>
        </div>
        <div class="bg-surface rounded-2xl p-5 border border-hairline shadow-sm">
            <p class="text-xs text-muted font-bold uppercase tracking-widest mb-2">Total Potongan</p>
            <p class="text-2xl font-black text-danger num">Rp{{ number_format($stats['total_deductions'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-ink rounded-2xl p-5 border border-ink text-white shadow-sm">
            <p class="text-xs text-white/70 font-bold uppercase tracking-widest mb-2">Total THP</p>
            <p class="text-2xl font-black num">Rp{{ number_format($stats['total_take_home_pay'], 0, ',', '.') }}</p>
        </div>
    </section>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <section class="xl:col-span-2 bg-surface rounded-2xl border border-hairline shadow-sm p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
                <div>
                    <h2 class="text-lg font-black text-ink">Komposisi Beban Gaji</h2>
                    <p class="text-sm text-muted">Visualisasi ringkas untuk periode {{ $periodLabel }}.</p>
                </div>
                <div class="flex gap-4 text-xs text-muted font-bold">
                    <span>{{ $stats['final_count'] }} Final</span>
                    <span>{{ $stats['draft_count'] }} Draft</span>
                    <span>{{ $stats['payroll_count'] }} Payroll</span>
                </div>
            </div>

            <div class="space-y-4">
                @foreach ($composition as $label => $amount)
                    @php $width = $maxComposition > 0 ? max(4, round(($amount / $maxComposition) * 100)) : 4; @endphp
                    <div>
                        <div class="flex justify-between text-sm mb-1.5">
                            <span class="font-bold text-ink">{{ $label }}</span>
                            <span class="font-black num">Rp{{ number_format($amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="h-3 rounded-full bg-canvas overflow-hidden">
                            <div class="h-full rounded-full {{ $label === 'Potongan' ? 'bg-danger' : ($label === 'Honor Lembur' ? 'bg-brand-600' : 'bg-ink') }}" style="width: {{ $width }}%"></div>
                        </div>
                    </div>
                @endforeach
                @if ($stats['payroll_count'] === 0)
                    <div class="rounded-2xl border border-dashed border-hairline bg-canvas p-6 text-center text-muted font-semibold">
                        Belum ada payroll untuk periode ini. Klik Generate Payroll untuk membuat data dari absensi dan lembur approved.
                    </div>
                @endif
            </div>
        </section>

        <section class="bg-surface rounded-2xl border border-hairline shadow-sm p-6">
            <h2 class="text-lg font-black text-ink mb-4">Aksi Cepat</h2>
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('finance.payroll.page', ['period' => $period]) }}" class="rounded-2xl border border-hairline p-4 hover:border-brand-200 hover:bg-brand-50 transition text-center font-black text-sm">Penggajian</a>
                <a href="{{ route('finance.tariffs.page', ['period' => $period]) }}" class="rounded-2xl border border-hairline p-4 hover:border-brand-200 hover:bg-brand-50 transition text-center font-black text-sm">Tarif & Potongan</a>
                <a href="{{ route('finance.attendance-recap.page', ['period' => $period]) }}" class="rounded-2xl border border-hairline p-4 hover:border-brand-200 hover:bg-brand-50 transition text-center font-black text-sm">Rekap Kehadiran</a>
                <a href="{{ route('api.finance.exports.payroll', ['period' => $period]) }}" class="rounded-2xl border border-hairline p-4 hover:border-brand-200 hover:bg-brand-50 transition text-center font-black text-sm">Export Rekap</a>
            </div>
            <div class="mt-5 rounded-2xl bg-brand-50 border border-brand-100 p-4">
                <p class="text-sm font-bold text-brand-700">Data payroll bersumber dari absensi, keterlambatan, dan lembur yang sudah diverifikasi HRD.</p>
            </div>
        </section>
    </div>

    <section class="bg-surface rounded-2xl border border-hairline shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-hairline flex items-center justify-between">
            <div>
                <h2 class="text-lg font-black text-ink">Status Payroll Pegawai</h2>
                <p class="text-sm text-muted">{{ $stats['payroll_count'] }} data payroll periode ini.</p>
            </div>
            <a href="{{ route('finance.payroll.page', ['period' => $period]) }}" class="text-sm font-black text-brand-600">Kelola Payroll</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[860px] text-left">
                <thead class="bg-canvas text-[11px] text-muted uppercase tracking-widest">
                    <tr>
                        <th class="px-6 py-4">Pegawai</th>
                        <th class="px-6 py-4">Departemen</th>
                        <th class="px-6 py-4">Kelas</th>
                        <th class="px-6 py-4 text-right">THP</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-hairline text-sm">
                    @forelse ($payrolls as $payroll)
                        <tr class="hover:bg-canvas/60">
                            <td class="px-6 py-4 font-black">{{ $payroll->employee?->name ?? '-' }}<div class="text-xs text-muted font-semibold">{{ $payroll->employee?->nik }}</div></td>
                            <td class="px-6 py-4">{{ $payroll->employee?->department?->name ?? '-' }}</td>
                            <td class="px-6 py-4">{{ $payroll->employee?->jobClass?->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-right font-black num">Rp{{ number_format($payroll->take_home_pay, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-black uppercase {{ $payroll->status === 'final' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ $payroll->status }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('finance.salary-components.detail', ['employee' => $payroll->employee_id, 'period' => $period]) }}" class="text-brand-600 font-black">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-10 text-center text-muted font-semibold">Belum ada payroll periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
