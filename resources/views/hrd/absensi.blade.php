@extends('layouts.app')

@section('title', 'Absensi - SKN Superapp')

@section('content')
@php
    $selectedAttendance = $attendances->first();
@endphp
<div class="flex flex-col xl:flex-row h-full gap-4 md:gap-6">
    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-ink mb-1">Absensi</h1>
                <p class="text-muted">Rekap kehadiran & koreksi seluruh pegawai.</p>
            </div>
            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('hrd.attendances.page') }}" class="flex items-center gap-2">
                    <input type="date" name="date" value="{{ request('date', now()->toDateString()) }}" class="bg-surface border border-hairline px-4 py-2.5 rounded-xl text-sm font-semibold text-ink shadow-sm">
                    <button class="flex items-center gap-2 bg-surface border border-hairline px-4 py-2.5 rounded-xl text-sm font-semibold text-ink hover:bg-canvas transition-colors shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-brand-600"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                    Filter
                    </button>
                </form>
                <a href="{{ route('hrd.attendances.export', request()->query()) }}" class="flex items-center gap-2 bg-brand-50 border border-brand-100 px-4 py-2.5 rounded-xl text-sm font-semibold text-brand-700 hover:bg-brand-100 transition-colors shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                    Ekspor
                </a>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-4 mb-6">
            <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex flex-col justify-center">
                <div class="text-xs font-semibold text-muted mb-2 uppercase tracking-wide">Hadir</div>
                <div class="flex items-baseline gap-2">
                    <div class="text-4xl font-bold text-ink num">{{ number_format($stats['present'] ?? 0, 0, ',', '.') }}</div>
                    <div class="bg-green-50 text-success text-[10px] font-bold px-1.5 py-0.5 rounded flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="mr-0.5"><path d="m18 15-6-6-6 6"/></svg>
                        4%
                    </div>
                </div>
            </div>
            <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex flex-col justify-center">
                <div class="text-xs font-semibold text-muted mb-2 uppercase tracking-wide">Tepat Waktu</div>
                <div class="text-4xl font-bold text-success num">{{ number_format(max(0, ($stats['present'] ?? 0) - ($stats['late'] ?? 0)), 0, ',', '.') }}</div>
            </div>
            <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex flex-col justify-center">
                <div class="text-xs font-semibold text-muted mb-2 uppercase tracking-wide">Terlambat</div>
                <div class="text-4xl font-bold text-warning num">{{ number_format($stats['late'] ?? 0, 0, ',', '.') }}</div>
            </div>
            <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex flex-col justify-center">
                <div class="text-xs font-semibold text-muted mb-2 uppercase tracking-wide">Tugas Luar</div>
                <div class="text-4xl font-bold text-info num">{{ number_format($stats['field_duty'] ?? 0, 0, ',', '.') }}</div>
            </div>
            <div class="bg-surface border border-hairline p-5 rounded-2xl shadow-sm flex flex-col justify-center relative">
                <div class="text-xs font-semibold text-muted mb-2 uppercase tracking-wide">Tidak Hadir</div>
                <div class="text-4xl font-bold text-danger num">{{ number_format(($stats['rejected_face'] ?? 0) + ($stats['rejected_location'] ?? 0), 0, ',', '.') }}</div>
                <div class="absolute right-3 bottom-3 flex items-center bg-red-50 text-danger text-[10px] font-bold px-2 py-1 rounded-full border border-red-100">
                    Anomali: {{ number_format(($stats['rejected_face'] ?? 0) + ($stats['rejected_location'] ?? 0), 0, ',', '.') }}
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-1"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <form method="GET" action="{{ route('hrd.attendances.page') }}" class="flex flex-col xl:flex-row xl:items-center gap-3 mb-6 bg-surface p-3 xl:p-2 rounded-2xl border border-hairline shadow-sm">
            <div class="relative flex-1 w-full xl:max-w-sm">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" placeholder="Cari nama / NIK..." class="w-full bg-canvas xl:bg-transparent rounded-xl xl:rounded-none border-none py-2 pl-9 pr-3 text-sm focus:ring-0 outline-none text-ink placeholder-muted">
            </div>
            <div class="hidden xl:block w-px h-6 bg-hairline mx-1"></div>
            
            <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 xl:gap-0 w-full xl:w-auto">
                <div class="relative flex-1 sm:flex-none bg-canvas xl:bg-transparent rounded-xl xl:rounded-none">
                    <select class="appearance-none w-full bg-transparent py-2 pl-3 pr-8 text-sm focus:ring-0 outline-none text-ink cursor-pointer font-medium">
                        <option value="">Departemen</option>
                        <option value="IT">Teknologi Informasi</option>
                        <option value="Ops">Operasional</option>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
                </div>
                <div class="hidden xl:block w-px h-6 bg-hairline mx-1"></div>
                <div class="relative flex-1 sm:flex-none bg-canvas xl:bg-transparent rounded-xl xl:rounded-none">
                    <select name="status" class="appearance-none w-full bg-transparent py-2 pl-3 pr-8 text-sm focus:ring-0 outline-none text-ink cursor-pointer font-medium">
                        <option value="">Status</option>
                        <option value="present" @selected(request('status') === 'present')>Hadir</option>
                        <option value="late" @selected(request('status') === 'late')>Terlambat</option>
                        <option value="field_duty" @selected(request('status') === 'field_duty')>Tugas Luar</option>
                        <option value="rejected_face" @selected(request('status') === 'rejected_face')>Ditolak Wajah</option>
                        <option value="rejected_location" @selected(request('status') === 'rejected_location')>Ditolak Lokasi</option>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
                </div>
                <div class="hidden xl:block w-px h-6 bg-hairline mx-1"></div>
                <div class="relative flex-1 sm:flex-none bg-canvas xl:bg-transparent rounded-xl xl:rounded-none min-w-[120px]">
                    <select class="appearance-none w-full bg-transparent py-2 pl-3 pr-8 text-sm focus:ring-0 outline-none text-ink cursor-pointer font-medium">
                        <option value="">Lokasi</option>
                        <option value="HO">Head Office</option>
                        <option value="Pabrik">Pabrik</option>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute right-3 top-1/2 -translate-y-1/2 text-muted pointer-events-none"><path d="m6 9 6 6 6-6"/></svg>
                </div>
            </div>
            
            <div class="xl:ml-auto flex items-center justify-between xl:justify-end gap-4 w-full xl:w-auto px-1 xl:px-0 pt-2 xl:pt-0 border-t xl:border-t-0 border-hairline mt-2 xl:mt-0 xl:pr-2">
                <label class="flex items-center gap-2 cursor-pointer">
                    <div class="relative">
                        <input type="checkbox" name="anomaly" value="1" class="sr-only peer" @checked(request()->boolean('anomaly'))>
                        <div class="w-9 h-5 bg-hairline rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-brand-600"></div>
                    </div>
                    <span class="text-sm font-semibold text-ink">Hanya anomali</span>
                </label>
                <a href="{{ route('hrd.attendances.page') }}" class="text-sm font-medium text-muted hover:text-ink transition-colors">Reset</a>
                <button class="text-sm font-bold text-brand-600 hover:text-brand-700 transition-colors">Terapkan</button>
            </div>
        </form>

        <!-- Table -->
        <div class="bg-surface border border-hairline rounded-2xl flex-1 overflow-hidden flex flex-col shadow-sm">
            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-canvas sticky top-0 z-10 border-b border-hairline">
                        <tr class="text-[11px] font-bold text-muted uppercase tracking-widest">
                            <th class="py-4 px-5">Pegawai</th>
                            <th class="py-4 px-4">Tanggal</th>
                            <th class="py-4 px-4">Check-In</th>
                            <th class="py-4 px-4">Check-Out</th>
                            <th class="py-4 px-4">Lokasi</th>
                            <th class="py-4 px-4">Skor Wajah</th>
                            <th class="py-4 px-4">Status</th>
                            <th class="py-4 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-hairline">
                        @forelse ($attendances as $attendance)
                            <tr class="hover:bg-canvas transition-colors">
                                <td class="py-3 px-5">
                                    <div class="flex items-center gap-3">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($attendance->employee?->name ?? 'Pegawai') }}&background=random" alt="{{ $attendance->employee?->name }}" class="w-10 h-10 rounded-full border border-hairline">
                                        <div>
                                            <div class="font-bold text-ink text-sm">{{ $attendance->employee?->name ?? '-' }}</div>
                                            <div class="text-[11px] text-muted flex items-center gap-1 mt-0.5">
                                                <span>NIK:</span>
                                                <span class="num">{{ $attendance->employee?->nik ?? '-' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-ink">{{ optional($attendance->attendance_date)->format('d M') }}<br>{{ optional($attendance->attendance_date)->format('Y') }}</td>
                                <td class="py-3 px-4 font-semibold text-ink num">{{ optional($attendance->check_in_at)->format('H:i') ?? '-' }}</td>
                                <td class="py-3 px-4 font-semibold text-ink num">{{ optional($attendance->check_out_at)->format('H:i') ?? '-' }}</td>
                                <td class="py-3 px-4">
                                    <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md {{ $attendance->is_location_valid ? 'bg-green-50 text-success' : 'bg-red-50 text-danger' }} text-[11px] font-bold">
                                        {{ $attendance->is_location_valid ? 'Dalam radius' : 'Di luar radius' }}
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-1.5 bg-hairline rounded-full overflow-hidden">
                                            <div class="h-full {{ $attendance->is_face_verified ? 'bg-success' : 'bg-danger' }} rounded-full" style="width: {{ min(100, (float) ($attendance->face_similarity ?? 0)) }}%"></div>
                                        </div>
                                        <span class="text-xs font-bold text-ink num">{{ number_format((float) ($attendance->face_similarity ?? 0), 1) }}%</span>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-canvas text-ink text-[10px] font-extrabold uppercase tracking-wider">{{ str_replace('_', ' ', $attendance->status) }}</span>
                                </td>
                                <td class="py-3 px-5 text-right"></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-8 px-5 text-center text-muted">Belum ada data absensi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="p-4 border-t border-hairline flex items-center justify-between text-sm text-muted bg-surface">
                <span>Menampilkan {{ $attendances->firstItem() ?? 0 }}-{{ $attendances->lastItem() ?? 0 }} dari {{ $attendances->total() }} data</span>
                <div class="flex items-center gap-2">
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-canvas disabled:opacity-50" disabled>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                    </button>
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center bg-brand-600 text-white font-semibold shadow-sm">1</button>
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-canvas font-medium">2</button>
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-canvas font-medium">3</button>
                    <button class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-canvas">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Detail Panel -->
    <div class="w-full xl:w-[340px] shrink-0 bg-surface border border-hairline rounded-2xl shadow-sm flex flex-col h-auto xl:h-full overflow-hidden">
        <!-- Panel Header -->
        <div class="p-6 border-b border-hairline flex items-start justify-between">
            <div class="flex items-center gap-3">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($selectedAttendance?->employee?->name ?? 'Pegawai') }}&background=1E2A32&color=fff" alt="{{ $selectedAttendance?->employee?->name ?? 'Pegawai' }}" class="w-12 h-12 rounded-full shadow-sm">
                <div>
                    <div class="font-bold text-ink text-base">{{ $selectedAttendance?->employee?->name ?? 'Belum ada absensi' }}</div>
                    <div class="text-[11px] text-muted flex items-center gap-1 mt-0.5">
                        <span>NIK: {{ $selectedAttendance?->employee?->nik ?? '-' }} - {{ $selectedAttendance?->employee?->department?->name ?? '-' }}</span>
                    </div>
                    <div class="mt-1.5">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-green-50 text-success text-[9px] font-extrabold uppercase tracking-wider border border-green-100">{{ str_replace('_', ' ', $selectedAttendance?->status ?? '-') }}</span>
                    </div>
                </div>
            </div>
            <button class="text-muted hover:text-ink transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>

        <!-- Panel Content -->
        <div class="flex-1 overflow-y-auto p-6 space-y-6">
            
            <!-- Lokasi Check-in -->
            <section>
                <h3 class="text-[11px] font-bold text-muted uppercase tracking-widest mb-3">Lokasi Check-In</h3>
                
                <div class="w-full h-32 bg-blue-50/50 border border-blue-100 rounded-xl mb-3 relative overflow-hidden flex items-center justify-center">
                    <!-- Fake Map graphic -->
                    <div class="absolute w-full h-full opacity-20 pointer-events-none" style="background-image: radial-gradient(#3B82F6 1px, transparent 1px); background-size: 10px 10px;"></div>
                    
                    <!-- Radar circles -->
                    <div class="relative w-16 h-16 rounded-full border border-info/30 flex items-center justify-center">
                        <div class="w-10 h-10 rounded-full border border-info/40 bg-info/5 flex items-center justify-center">
                            <!-- Dot -->
                            <div class="w-2.5 h-2.5 bg-info rounded-full shadow-sm ring-4 ring-white"></div>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center gap-1.5 text-success font-semibold text-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                    {{ $selectedAttendance?->workLocation?->name ?? '-' }} ({{ $selectedAttendance?->distance_meters ?? 0 }}m)
                </div>
            </section>
            
            <hr class="border-hairline">
            
            <!-- Verifikasi Wajah -->
            <section>
                <h3 class="text-[11px] font-bold text-muted uppercase tracking-widest mb-3">Verifikasi Wajah</h3>
                
                <div class="flex gap-4">
                    <div class="w-36 h-36 rounded-xl bg-ink relative overflow-hidden shrink-0 shadow-sm">
                        <!-- Image with face -->
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($selectedAttendance?->employee?->name ?? 'Face') }}&background=1E2A32&color=fff" alt="Face verification" class="w-full h-full object-cover opacity-80 mix-blend-luminosity">
                        
                        <!-- AI bounding box overlay -->
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="w-16 h-20 border-2 border-success/80 rounded-lg relative">
                                <div class="absolute -top-1 -left-1 w-2 h-2 border-t-2 border-l-2 border-success"></div>
                                <div class="absolute -top-1 -right-1 w-2 h-2 border-t-2 border-r-2 border-success"></div>
                                <div class="absolute -bottom-1 -left-1 w-2 h-2 border-b-2 border-l-2 border-success"></div>
                                <div class="absolute -bottom-1 -right-1 w-2 h-2 border-b-2 border-r-2 border-success"></div>
                            </div>
                        </div>
                        
                        <!-- Similarity tag -->
                        <div class="absolute bottom-2 left-2 bg-surface/95 backdrop-blur-sm border border-white/20 rounded-full px-2.5 py-1 flex items-center gap-1.5 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-success"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                            <span class="text-[10px] font-bold text-ink">Similarity {{ number_format((float) ($selectedAttendance?->face_similarity ?? 0), 1) }}%</span>
                        </div>
                    </div>
                    
                    <div class="flex flex-col justify-between py-1">
                        <div>
                            <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-0.5">Jam Masuk</div>
                            <div class="text-xl font-bold text-ink num">{{ optional($selectedAttendance?->check_in_at)->format('H:i') ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-0.5">Jam Keluar</div>
                            <div class="text-xl font-bold text-ink num">{{ optional($selectedAttendance?->check_out_at)->format('H:i') ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-0.5">Durasi Kerja</div>
                            <div class="text-sm font-bold text-success num">9j 10m</div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Panel Footer -->
        <div class="p-6 border-t border-hairline bg-surface shrink-0">
            <form method="POST" action="{{ $selectedAttendance ? route('hrd.attendances.correct', $selectedAttendance) : '#' }}" class="space-y-3">
                @csrf
                @method('PATCH')
                <select name="status" class="w-full bg-canvas border border-hairline rounded-xl px-4 py-2.5 text-sm font-semibold text-ink">
                    @foreach (['present' => 'Hadir', 'late' => 'Terlambat', 'field_duty' => 'Tugas Luar', 'rejected_face' => 'Ditolak Wajah', 'rejected_location' => 'Ditolak Lokasi'] as $value => $label)
                        <option value="{{ $value }}" @selected($selectedAttendance?->status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <input type="number" name="late_minutes" value="{{ $selectedAttendance?->late_minutes ?? 0 }}" min="0" class="w-full bg-canvas border border-hairline rounded-xl px-4 py-2.5 text-sm font-semibold text-ink" placeholder="Menit terlambat">
                <textarea name="correction_note" rows="2" required class="w-full bg-canvas border border-hairline rounded-xl px-4 py-2.5 text-sm text-ink" placeholder="Catatan koreksi HRD"></textarea>
                <button class="w-full flex items-center justify-center gap-2 bg-info text-white font-semibold py-3 rounded-xl hover:bg-blue-700 transition-colors shadow-sm" @disabled(! $selectedAttendance)>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3z"/><path d="M3 4h8s-.5 4.25-3 5.5S3 4 3 4z"/></svg>
                Koreksi Absensi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
