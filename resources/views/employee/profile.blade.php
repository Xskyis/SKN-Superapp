@extends('layouts.mobile_employee')

@section('title', 'Profil Pegawai - SKN Superapp')

@php
    $requestStatusLabels = [
        'pending' => 'Menunggu HRD',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
    ];
    $requestStatusClasses = [
        'pending' => 'bg-amber-50 text-amber-700',
        'approved' => 'bg-green-50 text-success',
        'rejected' => 'bg-red-50 text-danger',
    ];
@endphp

@section('content')
<div class="hero-gradient px-5 pt-6 pb-8 text-white">
    <p class="text-white/60 text-xs font-semibold uppercase tracking-widest mb-1">Profil Pegawai</p>
    <div class="flex items-center gap-4 mt-4">
        <img src="https://ui-avatars.com/api/?name={{ urlencode($employee->name) }}&background=ffffff&color=1E50F0&rounded=true" alt="{{ $employee->name }}" class="w-16 h-16 rounded-3xl border border-white/20">
        <div class="min-w-0">
            <h1 class="text-2xl font-black leading-tight truncate">{{ $employee->name }}</h1>
            <p class="text-white/60 text-xs font-medium mt-1 truncate">{{ $employee->nik }}</p>
        </div>
    </div>
</div>

<div class="px-4 mt-5 space-y-5">
    <section class="bg-surface rounded-3xl p-5 border border-hairline shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-ink">Akun Login</h2>
            <span class="rounded-full bg-green-50 px-3 py-1 text-[10px] font-bold text-success">Aktif</span>
        </div>
        <div class="space-y-3 text-sm">
            <div class="flex justify-between gap-4">
                <span class="text-muted">Nama Akun</span>
                <span class="font-bold text-ink text-right">{{ auth()->user()?->name }}</span>
            </div>
            <div class="flex justify-between gap-4">
                <span class="text-muted">Email Login</span>
                <span class="font-bold text-ink text-right">{{ auth()->user()?->email }}</span>
            </div>
            <div class="flex justify-between gap-4">
                <span class="text-muted">Role</span>
                <span class="font-bold text-ink text-right">Pegawai</span>
            </div>
        </div>
    </section>

    <section class="bg-surface rounded-3xl p-5 border border-hairline shadow-sm">
        <h2 class="text-base font-bold text-ink mb-4">Data Pegawai</h2>
        <div class="space-y-3 text-sm">
            <div class="flex justify-between gap-4">
                <span class="text-muted">Departemen</span>
                <span class="font-bold text-ink text-right">{{ $employee->department?->name ?? '-' }}</span>
            </div>
            <div class="flex justify-between gap-4">
                <span class="text-muted">Kelas Jabatan</span>
                <span class="font-bold text-ink text-right">{{ $employee->jobClass?->name ?? '-' }}</span>
            </div>
            <div class="flex justify-between gap-4">
                <span class="text-muted">Email Pegawai</span>
                <span class="font-bold text-ink text-right">{{ $employee->email ?? '-' }}</span>
            </div>
            <div class="flex justify-between gap-4">
                <span class="text-muted">Status</span>
                <span class="font-bold text-ink text-right">{{ ucfirst($employee->status) }}</span>
            </div>
        </div>
    </section>

    <section class="bg-surface rounded-3xl p-5 border border-hairline shadow-sm">
        <div class="mb-4 flex items-center justify-between gap-3">
            <h2 class="text-base font-bold text-ink">Riwayat Pengajuan</h2>
            <span class="rounded-full bg-canvas px-3 py-1 text-[10px] font-bold text-muted">{{ $requestHistory->count() }} terbaru</span>
        </div>
        <div class="space-y-3">
            @forelse ($requestHistory as $request)
                <div class="rounded-2xl border border-hairline bg-canvas p-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-sm font-black text-ink">{{ $request['label'] }}</div>
                            <div class="mt-0.5 text-[11px] font-medium text-muted">{{ $request['period'] }}</div>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-1 text-[10px] font-black {{ $requestStatusClasses[$request['status']] ?? 'bg-canvas text-muted' }}">
                            {{ $requestStatusLabels[$request['status']] ?? ucfirst($request['status']) }}
                        </span>
                    </div>
                    @if ($request['reason'])
                        <p class="mt-2 text-xs leading-relaxed text-muted">{{ $request['reason'] }}</p>
                    @endif
                    @if ($request['verification_note'])
                        <p class="mt-2 rounded-xl bg-surface px-3 py-2 text-[11px] font-semibold text-ink">Catatan HRD: {{ $request['verification_note'] }}</p>
                    @endif
                    @if ($request['attachment_path'])
                        <p class="mt-2 text-[10px] font-bold text-brand-600">Lampiran tersimpan</p>
                    @endif
                </div>
            @empty
                <p class="text-sm text-muted">Belum ada riwayat pengajuan.</p>
            @endforelse
        </div>
    </section>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="w-full rounded-2xl bg-red-50 px-4 py-3 text-sm font-bold text-danger border border-red-100">
            Logout
        </button>
    </form>
</div>
@endsection
