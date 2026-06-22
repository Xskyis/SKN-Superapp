@extends('layouts.finance')

@section('title', 'Dashboard Keuangan - SKN Superapp')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div>
        <h1 class="text-3xl font-bold text-ink mb-1">Dashboard Keuangan</h1>
        <p class="text-muted">Ringkasan payroll periode {{ $stats['period'] ?? now()->format('Y-m') }}.</p>
    </div>

    <div class="grid grid-cols-4 gap-6">
        <div class="bg-surface rounded-2xl p-6 border border-hairline">
            <p class="text-sm text-muted mb-2">Gaji Pokok</p>
            <p class="text-2xl font-bold num">Rp{{ number_format($stats['total_base_salary'] ?? 0, 0, ',', '.') }}</p>
        </div>
        <div class="bg-surface rounded-2xl p-6 border border-hairline">
            <p class="text-sm text-muted mb-2">Honor Lembur</p>
            <p class="text-2xl font-bold num">Rp{{ number_format($stats['total_overtime_pay'] ?? 0, 0, ',', '.') }}</p>
        </div>
        <div class="bg-surface rounded-2xl p-6 border border-hairline">
            <p class="text-sm text-muted mb-2">Potongan</p>
            <p class="text-2xl font-bold num">Rp{{ number_format($stats['total_deductions'] ?? 0, 0, ',', '.') }}</p>
        </div>
        <div class="bg-surface rounded-2xl p-6 border border-hairline">
            <p class="text-sm text-muted mb-2">Take Home Pay</p>
            <p class="text-2xl font-bold num">Rp{{ number_format($stats['total_take_home_pay'] ?? 0, 0, ',', '.') }}</p>
        </div>
    </div>
</div>
@endsection
