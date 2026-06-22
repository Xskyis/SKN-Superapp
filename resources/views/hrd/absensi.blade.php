@extends('layouts.app')

@section('title', 'Absensi - SKN Superapp')

@section('content')
<div class="flex flex-col h-full gap-4 md:gap-6 pb-10">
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
                    Ekspor Excel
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
        <div class="bg-surface border border-hairline rounded-2xl flex-1 overflow-visible flex flex-col shadow-sm mb-4">
            <div class="overflow-x-visible flex-1">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-canvas sticky top-0 z-10 border-b border-hairline">
                        <tr class="text-[11px] font-bold text-muted uppercase tracking-widest">
                            <th class="py-4 px-5">Pegawai</th>
                            <th class="py-4 px-4">Tanggal</th>
                            <th class="py-4 px-4">Check-In / Out</th>
                            <th class="py-4 px-4">Lokasi / IP</th>
                            <th class="py-4 px-4">Skor Wajah</th>
                            <th class="py-4 px-4">Status</th>
                            <th class="py-4 px-5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-hairline">
                        @forelse ($attendances as $attendance)
                            <tr class="hover:bg-canvas transition-colors {{ in_array($attendance->status, ['rejected_face', 'rejected_location']) ? 'bg-red-50/30' : '' }}">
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
                                <td class="py-3 px-4 text-ink">
                                    <div class="font-semibold num">{{ optional($attendance->check_in_at)->format('H:i') ?? '-' }}</div>
                                    <div class="text-muted text-xs num mt-0.5">{{ optional($attendance->check_out_at)->format('H:i') ?? '-' }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="flex flex-col gap-1">
                                        <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md {{ $attendance->is_location_valid ? 'bg-green-50 text-success' : 'bg-red-50 text-danger' }} text-[11px] font-bold w-fit">
                                            {{ $attendance->is_location_valid ? 'Dalam radius' : 'Di luar radius' }}
                                        </span>
                                        @if($attendance->location_name)
                                            <div class="text-[11px] text-muted flex items-center gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                                {{ $attendance->location_name }}
                                            </div>
                                        @endif
                                    </div>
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
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full {{ in_array($attendance->status, ['rejected_face', 'rejected_location']) ? 'bg-red-100 text-danger' : 'bg-canvas text-ink' }} text-[10px] font-extrabold uppercase tracking-wider">{{ str_replace('_', ' ', $attendance->status) }}</span>
                                </td>
                                <td class="py-3 px-5 text-center relative">
                                    <div class="relative" x-data="{ open: false }">
                                        <button @click="open = !open" @click.away="open = false" class="p-2 hover:bg-hairline rounded-lg text-muted transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"/><circle cx="12" cy="5" r="1"/><circle cx="12" cy="19" r="1"/></svg>
                                        </button>
                                        
                                        <!-- Dropdown Menu -->
                                        <div x-show="open" class="absolute right-0 mt-2 w-48 bg-surface rounded-xl shadow-lg border border-hairline py-1 z-50 text-left" style="display: none;">
                                            <button onclick="openModal('modal-detail-{{ $attendance->id }}')" class="w-full text-left px-4 py-2 text-sm font-medium text-ink hover:bg-canvas transition-colors">
                                                Lihat Detail
                                            </button>
                                            <button onclick="openModal('modal-koreksi-{{ $attendance->id }}')" class="w-full text-left px-4 py-2 text-sm font-medium text-ink hover:bg-canvas transition-colors">
                                                Koreksi Absensi
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <!-- Modals for this row -->
                                    <!-- Modal Detail -->
                                    <div id="modal-detail-{{ $attendance->id }}" class="fixed inset-0 z-[100] hidden">
                                        <div class="absolute inset-0 bg-ink/50 backdrop-blur-sm transition-opacity" onclick="closeModal('modal-detail-{{ $attendance->id }}')"></div>
                                        <div class="flex items-center justify-center min-h-screen p-4">
                                            <div class="relative bg-surface w-full max-w-lg rounded-2xl shadow-xl overflow-hidden text-left">
                                                <div class="p-6 border-b border-hairline flex items-center justify-between bg-canvas/50">
                                                    <h3 class="text-lg font-bold text-ink">Detail Absensi</h3>
                                                    <button onclick="closeModal('modal-detail-{{ $attendance->id }}')" class="p-2 text-muted hover:text-ink hover:bg-canvas rounded-lg transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                                                    </button>
                                                </div>
                                                <div class="p-6 space-y-6">
                                                    <div class="flex items-center gap-4">
                                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($attendance->employee?->name ?? 'Pegawai') }}&background=random" class="w-14 h-14 rounded-full border border-hairline shadow-sm">
                                                        <div>
                                                            <div class="font-bold text-ink text-lg">{{ $attendance->employee?->name ?? 'Belum ada absensi' }}</div>
                                                            <div class="text-sm text-muted">NIK: {{ $attendance->employee?->nik ?? '-' }} - {{ $attendance->employee?->department?->name ?? '-' }}</div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="grid grid-cols-2 gap-4">
                                                        <div class="bg-canvas p-4 rounded-xl border border-hairline">
                                                            <div class="text-[11px] font-bold text-muted uppercase tracking-widest mb-1">Check-In</div>
                                                            <div class="text-xl font-bold text-ink num">{{ optional($attendance->check_in_at)->format('H:i') ?? '-' }}</div>
                                                            @if($attendance->location_name)
                                                                <div class="text-xs text-muted mt-2 truncate">{{ $attendance->location_name }}</div>
                                                            @endif
                                                        </div>
                                                        <div class="bg-canvas p-4 rounded-xl border border-hairline">
                                                            <div class="text-[11px] font-bold text-muted uppercase tracking-widest mb-1">Check-Out</div>
                                                            <div class="text-xl font-bold text-ink num">{{ optional($attendance->check_out_at)->format('H:i') ?? '-' }}</div>
                                                        </div>
                                                    </div>

                                                    <div class="bg-surface border border-hairline p-4 rounded-xl flex items-center justify-between">
                                                        <div>
                                                            <div class="text-[11px] font-bold text-muted uppercase tracking-widest mb-1">Verifikasi Wajah</div>
                                                            <div class="text-lg font-bold text-ink num">{{ number_format((float) ($attendance->face_similarity ?? 0), 1) }}%</div>
                                                        </div>
                                                        <div class="w-16 h-16 rounded-xl bg-ink overflow-hidden shrink-0 shadow-sm relative">
                                                            <img src="https://ui-avatars.com/api/?name=Face&background=1E2A32&color=fff" class="w-full h-full object-cover opacity-80">
                                                            <div class="absolute inset-0 border-2 border-{{ $attendance->is_face_verified ? 'success' : 'danger' }}/80 rounded-lg"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal Koreksi -->
                                    <div id="modal-koreksi-{{ $attendance->id }}" class="fixed inset-0 z-[100] hidden">
                                        <div class="absolute inset-0 bg-ink/50 backdrop-blur-sm transition-opacity" onclick="closeModal('modal-koreksi-{{ $attendance->id }}')"></div>
                                        <div class="flex items-center justify-center min-h-screen p-4">
                                            <div class="relative bg-surface w-full max-w-md rounded-2xl shadow-xl overflow-hidden text-left">
                                                <div class="p-6 border-b border-hairline flex items-center justify-between bg-canvas/50">
                                                    <h3 class="text-lg font-bold text-ink">Koreksi Absensi</h3>
                                                    <button onclick="closeModal('modal-koreksi-{{ $attendance->id }}')" class="p-2 text-muted hover:text-ink hover:bg-canvas rounded-lg transition-colors">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                                                    </button>
                                                </div>
                                                <div class="p-6">
                                                    <form method="POST" action="{{ route('hrd.attendances.correct', $attendance) }}" class="space-y-4">
                                                        @csrf
                                                        @method('PATCH')
                                                        <div>
                                                            <label class="block text-xs font-semibold text-muted mb-1.5 uppercase tracking-wide">Status Absensi</label>
                                                            <select name="status" class="w-full bg-canvas border border-hairline rounded-xl px-4 py-2.5 text-sm font-semibold text-ink outline-none focus:ring-2 focus:ring-brand-500">
                                                                @foreach (['present' => 'Hadir', 'late' => 'Terlambat', 'field_duty' => 'Tugas Luar', 'rejected_face' => 'Ditolak Wajah', 'rejected_location' => 'Ditolak Lokasi'] as $value => $label)
                                                                    <option value="{{ $value }}" @selected($attendance->status === $value)>{{ $label }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div>
                                                            <label class="block text-xs font-semibold text-muted mb-1.5 uppercase tracking-wide">Keterlambatan (Menit)</label>
                                                            <input type="number" name="late_minutes" value="{{ $attendance->late_minutes ?? 0 }}" min="0" class="w-full bg-canvas border border-hairline rounded-xl px-4 py-2.5 text-sm font-semibold text-ink outline-none focus:ring-2 focus:ring-brand-500" placeholder="Menit terlambat">
                                                        </div>
                                                        <div>
                                                            <label class="block text-xs font-semibold text-muted mb-1.5 uppercase tracking-wide">Catatan Koreksi</label>
                                                            <textarea name="correction_note" rows="3" required class="w-full bg-canvas border border-hairline rounded-xl px-4 py-2.5 text-sm text-ink outline-none focus:ring-2 focus:ring-brand-500" placeholder="Berikan alasan koreksi..."></textarea>
                                                        </div>
                                                        
                                                        <div class="pt-4 flex gap-3">
                                                            <button type="button" onclick="closeModal('modal-koreksi-{{ $attendance->id }}')" class="flex-1 px-4 py-2.5 border border-hairline text-ink font-semibold rounded-xl hover:bg-canvas transition-colors">Batal</button>
                                                            <button type="submit" class="flex-1 px-4 py-2.5 bg-brand-600 text-white font-semibold rounded-xl hover:bg-brand-700 transition-colors shadow-sm">Simpan</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 px-5 text-center text-muted">Belum ada data absensi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="p-4 border-t border-hairline flex flex-col sm:flex-row items-center justify-between text-sm text-muted bg-surface gap-4">
                <div class="flex items-center gap-3">
                    <span>Menampilkan {{ $attendances->firstItem() ?? 0 }}-{{ $attendances->lastItem() ?? 0 }} dari {{ $attendances->total() }} data</span>
                    <div class="w-px h-4 bg-hairline"></div>
                    <form method="GET" action="{{ route('hrd.attendances.page') }}" class="flex items-center gap-2" id="perPageForm">
                        @foreach(request()->except('per_page', 'page') as $key => $value)
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endforeach
                        <label for="per_page" class="text-xs font-semibold">Tampilkan:</label>
                        <select name="per_page" id="per_page" onchange="document.getElementById('perPageForm').submit()" class="bg-canvas border border-hairline rounded-lg px-2 py-1 text-xs font-medium text-ink focus:outline-none focus:ring-1 focus:ring-brand-500">
                            <option value="10" @selected(request('per_page', 10) == 10)>10</option>
                            <option value="25" @selected(request('per_page') == 25)>25</option>
                            <option value="50" @selected(request('per_page') == 50)>50</option>
                            <option value="100" @selected(request('per_page') == 100)>100</option>
                        </select>
                    </form>
                </div>
                <div class="flex items-center gap-2">
                    {{ $attendances->links('pagination::tailwind') }}
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function openModal(id) {
    const el = document.getElementById(id);
    if(el) {
        el.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
}
function closeModal(id) {
    const el = document.getElementById(id);
    if(el) {
        el.classList.add('hidden');
        document.body.style.overflow = '';
    }
}
</script>

<!-- Add Alpine.js for dropdowns -->
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

@endsection
