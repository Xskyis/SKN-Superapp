@extends('layouts.finance')

@section('title', 'Komponen Gaji - SKN Superapp')

@php
    $periodLabel = \Carbon\Carbon::createFromFormat('Y-m', $period)->translatedFormat('F Y');
@endphp

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col xl:flex-row xl:items-end justify-between gap-4">
        <div>
            <p class="text-xs font-black uppercase tracking-[0.24em] text-brand-600 mb-2">Salary Components</p>
            <h1 class="text-3xl font-black text-ink tracking-tight">Komponen Gaji</h1>
            <p class="text-muted mt-1">Pilih pegawai untuk melihat rincian gaji, potongan, dan slip periode {{ $periodLabel }}.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <form method="GET" action="{{ route('finance.salary-components.page') }}">
                <input type="month" name="period" value="{{ $period }}" onchange="this.form.submit()" class="bg-surface border border-hairline rounded-xl px-4 py-2.5 text-sm font-bold text-ink outline-none focus:ring-2 focus:ring-brand-600">
            </form>
            <a href="{{ route('api.finance.exports.payroll', ['period' => $period]) }}" class="bg-surface border border-brand-200 hover:bg-brand-50 text-brand-700 px-5 py-2.5 rounded-xl text-sm font-black transition shadow-sm">Export Semua CSV</a>
        </div>
    </div>

    <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-surface rounded-2xl p-5 border border-hairline shadow-sm">
            <p class="text-xs text-muted font-bold uppercase tracking-widest mb-2">Total Pegawai Aktif</p>
            <p class="text-3xl font-black text-brand-600 num">{{ $totalEmployees }}</p>
        </div>
        <div class="bg-surface rounded-2xl p-5 border border-hairline shadow-sm">
            <p class="text-xs text-muted font-bold uppercase tracking-widest mb-2">Slip Terbit</p>
            <p class="text-3xl font-black text-emerald-700 num">{{ $issuedSlips }}</p>
        </div>
        <div class="bg-surface rounded-2xl p-5 border border-hairline shadow-sm">
            <p class="text-xs text-muted font-bold uppercase tracking-widest mb-2">Masih Draft/Belum Final</p>
            <p class="text-3xl font-black text-amber-700 num">{{ max(0, $totalEmployees - $issuedSlips) }}</p>
        </div>
    </section>

    <section class="bg-surface rounded-2xl border border-hairline shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-hairline flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-black text-ink">Daftar Pegawai</h2>
                <p class="text-sm text-muted">Status slip mengikuti status payroll periode {{ $periodLabel }}.</p>
            </div>
            <a href="{{ route('finance.payroll.page', ['period' => $period]) }}" class="text-sm font-black text-brand-600">Kelola Payroll</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1040px] text-left">
                <thead class="bg-canvas border-b border-hairline">
                    <tr class="text-[11px] font-black text-muted uppercase tracking-widest">
                        <th class="px-6 py-4">Pegawai</th>
                        <th class="px-6 py-4">NIK</th>
                        <th class="px-6 py-4">Departemen</th>
                        <th class="px-6 py-4">Kelas Jabatan</th>
                        <th class="px-6 py-4 text-right">THP</th>
                        <th class="px-6 py-4 text-center">Slip</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-hairline text-sm">
                    @forelse ($employees as $employee)
                        @php $payroll = $employee->payrolls->first(); @endphp
                        <tr class="hover:bg-canvas/50">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center font-black">{{ strtoupper(substr($employee->name, 0, 2)) }}</div>
                                    <div>
                                        <div class="font-black text-ink">{{ $employee->name }}</div>
                                        <div class="text-xs text-muted font-semibold">{{ $employee->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-bold num">{{ $employee->nik }}</td>
                            <td class="px-6 py-4">{{ $employee->department?->name ?? '-' }}</td>
                            <td class="px-6 py-4">{{ $employee->jobClass?->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-right font-black num">Rp{{ number_format($payroll?->take_home_pay ?? 0, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-center">
                                @if (! $payroll)
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-black bg-gray-100 text-muted">Belum Generate</span>
                                @elseif ($payroll->status === 'final')
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-black bg-emerald-50 text-emerald-700">Slip Terbit</span>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-black bg-amber-50 text-amber-700">Draft</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('finance.salary-components.detail', ['employee' => $employee, 'period' => $period]) }}" class="text-brand-600 font-black">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-6 py-10 text-center text-muted font-semibold">Belum ada pegawai aktif.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($employees->hasPages())
            <div class="px-6 py-4 border-t border-hairline">{{ $employees->links() }}</div>
        @endif
    </section>
</div>
@endsection
