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
    $requestStatusLabels = [
        'pending' => 'Menunggu HRD',
        'approved' => 'Disetujui HRD',
        'rejected' => 'Ditolak HRD',
    ];
    $requestTypeLabels = [
        'leave' => 'Cuti',
        'sick' => 'Sakit',
        'permission' => 'Izin',
    ];
    $assignmentTypeLabels = [
        'general' => 'Penugasan',
        'field_duty' => 'Tugas Luar',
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
        <div class="flex items-start justify-between gap-3 mb-4">
            <div>
                <h2 class="text-base font-bold text-ink">Ajukan Cuti/Izin/Sakit</h2>
                <p class="text-xs text-muted mt-1">Masuk ke verifikasi HRD. Lampiran wajib untuk semua pengajuan.</p>
            </div>
            <span class="shrink-0 text-xs font-bold text-brand-600">HRD</span>
        </div>
        <button type="button" class="w-full rounded-xl bg-brand-600 px-4 py-3 text-sm font-bold text-white shadow-sm active:scale-95" data-toggle-form="leaveRequestPanel">
            Ajukan Cuti / Izin / Sakit
        </button>
        <form id="leaveRequestForm" class="mt-4 hidden space-y-3" enctype="multipart/form-data" data-form-panel="leaveRequestPanel">
            <select name="type" class="w-full rounded-xl border border-hairline bg-canvas px-3 py-3 text-sm text-ink" required>
                <option value="leave">Cuti</option>
                <option value="permission">Izin</option>
                <option value="sick">Sakit</option>
            </select>
            <div class="grid grid-cols-2 gap-2">
                <input type="date" name="start_date" class="rounded-xl border border-hairline bg-canvas px-3 py-3 text-sm text-ink" required>
                <input type="date" name="end_date" class="rounded-xl border border-hairline bg-canvas px-3 py-3 text-sm text-ink" required>
            </div>
            <textarea name="reason" rows="3" class="w-full rounded-xl border border-hairline bg-canvas px-3 py-3 text-sm text-ink" placeholder="Alasan pengajuan" required></textarea>
            <div class="rounded-2xl border border-hairline bg-canvas p-3">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <label for="leaveAttachmentInput" class="block text-xs font-black text-ink">Lampiran Pengajuan</label>
                        <p id="leaveAttachmentHint" class="mt-1 text-[11px] font-medium leading-relaxed text-muted">Wajib upload bukti pendukung: foto surat sakit, surat izin, atau PDF.</p>
                    </div>
                    <span id="leaveAttachmentBadge" class="shrink-0 rounded-full bg-red-50 px-2.5 py-1 text-[10px] font-black text-danger">Wajib</span>
                </div>
                <input id="leaveAttachmentInput" type="file" name="attachment" accept="image/*,.pdf" class="mt-3 w-full rounded-xl border border-hairline bg-surface px-3 py-2 text-xs text-muted" required>
            </div>
            <button type="submit" class="w-full rounded-xl bg-brand-600 px-4 py-3 text-sm font-bold text-white shadow-sm active:scale-95">Kirim Pengajuan</button>
            <div id="leaveRequestMessage" class="hidden rounded-2xl p-3 text-xs font-semibold"></div>
        </form>
    </section>

    <section class="bg-surface rounded-3xl p-5 border border-hairline shadow-sm">
        <div class="flex items-start justify-between gap-3 mb-4">
            <div>
                <h2 class="text-base font-bold text-ink">Ajukan Lembur</h2>
                <p class="text-xs text-muted mt-1">Hanya lembur approved HRD yang dihitung payroll.</p>
            </div>
            <span class="shrink-0 text-xs font-bold text-brand-600">Payroll</span>
        </div>
        <button type="button" class="w-full rounded-xl bg-ink px-4 py-3 text-sm font-bold text-white shadow-sm active:scale-95" data-toggle-form="overtimeRequestPanel">
            Ajukan Lembur
        </button>
        <form id="overtimeRequestForm" class="mt-4 hidden space-y-3" data-form-panel="overtimeRequestPanel">
            <input type="date" name="overtime_date" class="w-full rounded-xl border border-hairline bg-canvas px-3 py-3 text-sm text-ink" required>
            <div class="grid grid-cols-2 gap-2">
                <input type="time" name="start_time" class="rounded-xl border border-hairline bg-canvas px-3 py-3 text-sm text-ink" required>
                <input type="time" name="end_time" class="rounded-xl border border-hairline bg-canvas px-3 py-3 text-sm text-ink" required>
            </div>
            <textarea name="reason" rows="3" class="w-full rounded-xl border border-hairline bg-canvas px-3 py-3 text-sm text-ink" placeholder="Alasan lembur"></textarea>
            <button type="submit" class="w-full rounded-xl bg-brand-600 px-4 py-3 text-sm font-bold text-white shadow-sm active:scale-95">Kirim Lembur</button>
            <div id="overtimeRequestMessage" class="hidden rounded-2xl p-3 text-xs font-semibold"></div>
        </form>
    </section>

    <section class="bg-surface rounded-3xl p-5 border border-hairline shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-ink">Penugasan</h2>
            <span class="text-xs font-bold text-muted">{{ $assignments->count() }} aktif</span>
        </div>
        <div class="space-y-3">
            @forelse ($assignments as $assignment)
                <div>
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-sm font-bold text-ink leading-snug">{{ $assignment->title }}</p>
                        <span class="shrink-0 rounded-lg bg-canvas px-2 py-1 text-[10px] font-bold text-ink">{{ $assignmentTypeLabels[$assignment->type] ?? $assignment->type }}</span>
                    </div>
                    <p class="text-[11px] text-muted mt-1">
                        {{ $assignment->start_date?->translatedFormat('d M Y') }}
                        @if ($assignment->end_date)
                            - {{ $assignment->end_date?->translatedFormat('d M Y') }}
                        @endif
                    </p>
                    @if ($assignment->description)
                        <p class="text-xs text-muted mt-2 leading-relaxed">{{ $assignment->description }}</p>
                    @endif
                </div>
                <div class="border-t border-hairline"></div>
            @empty
                <p class="text-sm text-muted">Belum ada penugasan aktif.</p>
            @endforelse
        </div>
    </section>

    <section class="bg-surface rounded-3xl p-5 border border-hairline shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-ink">Komponen Gaji Terakhir</h2>
            <span class="text-xs font-bold {{ $payroll?->status === 'final' ? 'text-success' : 'text-warning' }}">{{ $payroll ? ucfirst($payroll->status) : 'Belum Ada' }}</span>
        </div>
        <div class="text-[10px] font-bold text-muted uppercase tracking-widest mb-1">Take-Home Pay {{ $payroll?->period ?? now()->format('Y-m') }}</div>
        <div class="text-3xl font-black text-ink num mb-4">Rp{{ number_format($payroll?->take_home_pay ?? 0, 0, ',', '.') }}</div>
        <div class="space-y-2">
            <div class="flex justify-between text-xs"><span class="text-muted">Gaji Pokok</span><span class="font-bold num">Rp{{ number_format($payroll?->base_salary ?? 0, 0, ',', '.') }}</span></div>
            <div class="flex justify-between text-xs"><span class="text-muted">Tunjangan</span><span class="font-bold num">Rp{{ number_format($payroll?->fixed_allowance ?? 0, 0, ',', '.') }}</span></div>
            <div class="flex justify-between text-xs"><span class="text-muted">Honor Lembur</span><span class="font-bold num">Rp{{ number_format($payroll?->overtime_pay ?? 0, 0, ',', '.') }}</span></div>
            <div class="flex justify-between text-xs"><span class="text-muted">Potongan</span><span class="font-bold text-danger num">-Rp{{ number_format($payroll?->total_deductions ?? 0, 0, ',', '.') }}</span></div>
        </div>
        <div class="mt-4 rounded-2xl bg-canvas p-3">
            <p class="text-[11px] font-bold text-muted leading-relaxed">Gaji pokok + tunjangan + lembur approved HRD - potongan absensi/pajak = THP. Slip hanya tampil setelah diproses Keuangan.</p>
        </div>
        @if ($payroll && $payroll->status === 'final')
            <div class="mt-3">
                <a href="{{ route('payroll.download-pdf', $payroll) }}" class="block w-full text-center bg-brand-600 hover:bg-brand-700 text-white rounded-xl py-3 text-sm font-bold shadow-sm transition active:scale-95">Unduh Slip Gaji (PDF)</a>
            </div>
        @endif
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
                        <div class="text-sm font-bold text-ink">{{ $requestTypeLabels[$request->type] ?? ucfirst($request->type) }}</div>
                        <div class="text-[11px] text-muted">{{ $request->start_date?->translatedFormat('d M') }} - {{ $request->end_date?->translatedFormat('d M') }}</div>
                    </div>
                    <span class="rounded-lg bg-canvas px-2 py-1 text-[10px] font-bold text-ink">{{ $requestStatusLabels[$request->status] ?? ucfirst($request->status) }}</span>
                </div>
            @endforeach
            @foreach ($overtimeRequests as $request)
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <div class="text-sm font-bold text-ink">Lembur</div>
                        <div class="text-[11px] text-muted">{{ $request->overtime_date?->translatedFormat('d M') }} - {{ number_format($request->hours, 2, ',', '.') }} jam</div>
                    </div>
                    <span class="rounded-lg bg-canvas px-2 py-1 text-[10px] font-bold text-ink">{{ $requestStatusLabels[$request->status] ?? ucfirst($request->status) }}</span>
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

    function showFormMessage(id, type, text) {
        const box = document.getElementById(id);
        if (!box) return;
        box.className = 'rounded-2xl p-3 text-xs font-semibold ' + (type === 'success' ? 'bg-green-50 text-success border border-green-100' : 'bg-red-50 text-danger border border-red-100');
        box.textContent = text;
        box.classList.remove('hidden');
    }

    async function submitForm(form, url, messageId) {
        const button = form.querySelector('button[type="submit"]');
        const originalText = button.textContent;
        button.disabled = true;
        button.textContent = 'Mengirim...';

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: new FormData(form),
            });
            const payload = await response.json();

            if (!response.ok) {
                const errors = payload.errors ? Object.values(payload.errors).flat().join(' ') : payload.message;
                throw new Error(errors || 'Pengajuan gagal dikirim.');
            }

            form.reset();
            showFormMessage(messageId, 'success', payload.message || 'Pengajuan berhasil dikirim.');
        } catch (error) {
            showFormMessage(messageId, 'error', error.message || 'Pengajuan gagal dikirim.');
        } finally {
            button.disabled = false;
            button.textContent = originalText;
        }
    }

    document.querySelectorAll('[data-toggle-form]').forEach((button) => {
        button.addEventListener('click', () => {
            const panel = document.querySelector(`[data-form-panel="${button.dataset.toggleForm}"]`);
            if (!panel) return;

            panel.classList.toggle('hidden');
            button.textContent = panel.classList.contains('hidden')
                ? (button.dataset.toggleForm === 'leaveRequestPanel' ? 'Ajukan Cuti / Izin / Sakit' : 'Ajukan Lembur')
                : 'Tutup Form';

            if (!panel.classList.contains('hidden')) {
                panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        });
    });

    document.getElementById('leaveRequestForm')?.addEventListener('submit', (event) => {
        event.preventDefault();
        submitForm(event.currentTarget, '{{ route('api.leave.store') }}', 'leaveRequestMessage');
    });

    document.getElementById('overtimeRequestForm')?.addEventListener('submit', (event) => {
        event.preventDefault();
        submitForm(event.currentTarget, '{{ route('api.overtime.store') }}', 'overtimeRequestMessage');
    });
</script>
@endsection
