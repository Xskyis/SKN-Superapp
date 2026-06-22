@extends('layouts.mobile_employee')

@section('title', 'Profil Pegawai - SKN Superapp')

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
        <h2 class="text-base font-bold text-ink mb-4">Absensi & Face AI</h2>
        <div class="space-y-3 text-sm">
            <div class="flex justify-between gap-4">
                <span class="text-muted">Lokasi Kerja</span>
                <span class="font-bold text-ink text-right">{{ $employee->workLocation?->name ?? '-' }}</span>
            </div>
            <div class="flex justify-between gap-4">
                <span class="text-muted">Face Reference</span>
                @if ($employee->face_embedding)
                    <span class="font-bold text-success text-right">Terdaftar</span>
                @else
                    <span class="font-bold text-warning text-right">Belum Ada</span>
                @endif
            </div>
            <div class="flex justify-between gap-4">
                <span class="text-muted">Threshold</span>
                <span class="font-bold text-ink text-right num">70%</span>
            </div>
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
