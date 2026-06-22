@extends('layouts.mobile_employee')

@section('title', 'Beranda Pegawai - SKN Superapp')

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

    $statusClass = [
        'present' => 'bg-emerald-400/20 text-emerald-300 border-emerald-400/30',
        'late' => 'bg-amber-400/20 text-amber-300 border-amber-400/30',
        'field_duty' => 'bg-sky-400/20 text-sky-300 border-sky-400/30',
        'rejected_face' => 'bg-red-400/20 text-red-300 border-red-400/30',
        'rejected_location' => 'bg-red-400/20 text-red-300 border-red-400/30',
    ];

    $todayStatus = $todayAttendance?->status;
    $payroll = $latestPayroll;
@endphp

@section('content')
<div class="hero-gradient relative overflow-hidden">
    <div class="px-5 pt-6 pb-10 relative z-10">
        <div class="flex items-start justify-between mb-6">
            <div class="min-w-0">
                <p class="text-white/60 text-xs font-semibold uppercase tracking-widest mb-1">Portal Pegawai</p>
                <h1 class="text-2xl font-black text-white leading-tight truncate">{{ $employee->name }}</h1>
                <p class="text-white/60 text-xs font-medium mt-0.5 truncate">
                    {{ $employee->jobClass?->name ?? 'Pegawai' }} - {{ $employee->department?->name ?? 'Departemen' }}
                </p>
            </div>
            <div class="text-right shrink-0">
                <div class="text-white/60 text-[10px] font-semibold uppercase tracking-wide">{{ now()->translatedFormat('l') }}</div>
                <div class="text-white font-bold text-lg leading-tight num">{{ now()->translatedFormat('d M') }}</div>
                <div class="text-white/50 text-[10px] font-medium num" id="live-clock">{{ now()->format('H:i:s') }}</div>
            </div>
        </div>

        <div class="glass-dark rounded-3xl p-5">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full {{ $todayAttendance ? 'bg-emerald-400' : 'bg-amber-400' }} animate-pulse"></div>
                    <span class="text-xs font-bold text-white/90 uppercase tracking-widest">Absensi Hari Ini</span>
                </div>
                <span id="today-status-pill" class="text-[10px] font-bold px-2.5 py-1 rounded-full border {{ $statusClass[$todayStatus] ?? 'bg-white/10 text-white/70 border-white/10' }}">
                    {{ $todayAttendance ? ($statusLabels[$todayStatus] ?? $todayStatus) : 'Belum Absen' }}
                </span>
            </div>

            <div class="grid grid-cols-2 gap-3 mb-4">
                <div class="bg-white/10 rounded-2xl p-3.5">
                    <div class="text-[9px] text-white/50 font-bold uppercase tracking-widest mb-1.5">Check In</div>
                    <div id="check-in-time" class="text-2xl font-black text-white num">
                        {{ $todayAttendance?->check_in_at?->format('H:i') ?? '--:--' }}
                    </div>
                    <div class="text-[10px] text-white/50 font-medium mt-0.5">{{ $todayAttendance?->workLocation?->name ?? $employee->workLocation?->name ?? 'Lokasi kerja' }}</div>
                </div>
                <button type="button" onclick="document.getElementById('absen-wajah').scrollIntoView({behavior: 'smooth'});" class="bg-white/5 border border-white/10 border-dashed rounded-2xl p-3.5 flex flex-col justify-center items-center text-center hover:bg-white/10 transition-colors active:scale-95">
                    <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/><rect x="8" y="8" width="8" height="8" rx="2"/></svg>
                    </div>
                    <div class="text-xs font-bold text-white/70">Absen Wajah</div>
                </button>
            </div>

            <div class="flex items-center gap-1.5 text-[10px] text-white/50 font-medium">
                <span>Face AI:</span>
                <span id="face-score-label" class="text-emerald-400 font-bold">
                    {{ $todayAttendance?->face_similarity !== null ? number_format($todayAttendance->face_similarity, 2, ',', '.').'%' : 'Belum diverifikasi' }}
                </span>
            </div>
        </div>
    </div>
</div>

<div class="px-4 mt-5 space-y-5">
    <section id="absen-wajah" class="bg-surface rounded-3xl p-5 border border-hairline shadow-sm">
        <div class="flex items-start justify-between gap-3 mb-4">
            <div>
                <h2 class="text-base font-bold text-ink">Absen Masuk Dengan Wajah</h2>
                <p class="text-xs text-muted mt-1 leading-relaxed">Ambil foto wajah live. Sistem akan mencocokkan dengan foto referensi HRD dan validasi lokasi kerja.</p>
            </div>
            <span class="shrink-0 rounded-full bg-brand-50 px-3 py-1 text-[10px] font-bold text-brand-600">AI + GPS</span>
        </div>

        @if (! $employee->face_embedding)
            <div class="mb-4 rounded-2xl border border-amber-100 bg-amber-50 p-3 text-xs font-semibold text-amber-700">
                Foto referensi wajah belum tersedia. Minta HRD upload foto referensi pegawai dulu.
            </div>
        @endif

        <div class="space-y-3">
            <div class="overflow-hidden rounded-2xl border border-hairline bg-canvas aspect-video flex items-center justify-center">
                <video id="cameraPreview" class="hidden h-full w-full object-cover" autoplay playsinline muted></video>
                <img id="photoPreview" class="hidden h-full w-full object-cover" alt="Preview wajah">
                <div id="cameraPlaceholder" class="text-center p-6">
                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                    </div>
                    <p class="text-sm font-bold text-ink">Kamera belum aktif</p>
                    <p class="text-xs text-muted mt-1">Gunakan kamera atau upload selfie wajah.</p>
                </div>
            </div>

            <input id="faceFileInput" type="file" accept="image/*" capture="user" class="w-full rounded-xl border border-hairline bg-canvas px-3 py-2 text-xs text-muted">
            <canvas id="captureCanvas" class="hidden"></canvas>

            <div class="grid grid-cols-2 gap-2">
                <button type="button" id="startCameraBtn" class="rounded-xl border border-hairline bg-canvas px-3 py-3 text-xs font-bold text-ink active:scale-95">Buka Kamera</button>
                <button type="button" id="captureBtn" class="rounded-xl border border-hairline bg-canvas px-3 py-3 text-xs font-bold text-ink active:scale-95" disabled>Ambil Foto</button>
            </div>

            <button type="button" id="submitAttendanceBtn" class="w-full rounded-xl bg-brand-600 px-4 py-3 text-sm font-bold text-white shadow-sm active:scale-95 disabled:opacity-50" @disabled(! $employee->face_embedding)>
                Kirim Absen Wajah
            </button>

            <div id="attendanceMessage" class="hidden rounded-2xl p-3 text-xs font-semibold"></div>
        </div>
    </section>

    <section class="bg-surface rounded-3xl p-5 border border-hairline shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-ink">Riwayat Absensi</h2>
            <span class="text-xs font-bold text-muted">5 terakhir</span>
        </div>
        <div class="space-y-3">
            @forelse ($recentAttendances as $attendance)
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <div class="text-sm font-bold text-ink">{{ $attendance->attendance_date?->translatedFormat('d M Y') }}</div>
                        <div class="text-[11px] text-muted">{{ $attendance->check_in_at?->format('H:i') ?? '--:--' }} - {{ $attendance->workLocation?->name ?? '-' }}</div>
                    </div>
                    <span class="rounded-lg bg-canvas px-2 py-1 text-[10px] font-bold text-ink">{{ $statusLabels[$attendance->status] ?? $attendance->status }}</span>
                </div>
                <div class="border-t border-hairline"></div>
            @empty
                <p class="text-sm text-muted">Belum ada riwayat absensi.</p>
            @endforelse
        </div>
    </section>

    <section class="bg-ink rounded-3xl p-5 shadow-md text-white">
        <div class="text-[10px] text-white/50 font-bold uppercase tracking-widest">Komponen Gaji Terakhir</div>
        <div class="text-[10px] text-white/40 font-medium">Data dari payroll Keuangan</div>
        <div class="text-3xl font-black num my-4">
            Rp{{ number_format($payroll?->take_home_pay ?? 0, 0, ',', '.') }}
        </div>
        <div class="space-y-2 border-t border-white/10 pt-4">
            <div class="flex justify-between text-xs"><span class="text-white/60">Gaji Pokok</span><span class="font-bold num">Rp{{ number_format($payroll?->base_salary ?? 0, 0, ',', '.') }}</span></div>
            <div class="flex justify-between text-xs"><span class="text-white/60">Honor Lembur</span><span class="font-bold num">Rp{{ number_format($payroll?->overtime_pay ?? 0, 0, ',', '.') }}</span></div>
            <div class="flex justify-between text-xs"><span class="text-white/60">Potongan</span><span class="font-bold text-red-400 num">-Rp{{ number_format($payroll?->total_deductions ?? 0, 0, ',', '.') }}</span></div>
        </div>
    </section>

    <section class="bg-surface rounded-3xl p-5 border border-hairline shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-ink">Pengajuan Saya</h2>
            <span class="text-xs font-bold text-brand-600">Status terbaru</span>
        </div>
        <div class="space-y-3">
            @foreach ($leaveRequests as $request)
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <div class="text-sm font-bold text-ink">{{ ['leave' => 'Cuti', 'sick' => 'Sakit', 'permission' => 'Izin'][$request->type] ?? ucfirst($request->type) }}</div>
                        <div class="text-[11px] text-muted">{{ $request->start_date?->translatedFormat('d M') }} - {{ $request->end_date?->translatedFormat('d M') }}</div>
                    </div>
                    <span class="rounded-lg bg-canvas px-2 py-1 text-[10px] font-bold text-ink">{{ ucfirst($request->status) }}</span>
                </div>
            @endforeach
            @foreach ($overtimeRequests as $request)
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <div class="text-sm font-bold text-ink">Lembur</div>
                        <div class="text-[11px] text-muted">{{ $request->overtime_date?->translatedFormat('d M') }} - {{ number_format($request->hours, 2, ',', '.') }} jam</div>
                    </div>
                    <span class="rounded-lg bg-canvas px-2 py-1 text-[10px] font-bold text-ink">{{ ucfirst($request->status) }}</span>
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
        const h = String(now.getHours()).padStart(2, '0');
        const m = String(now.getMinutes()).padStart(2, '0');
        const s = String(now.getSeconds()).padStart(2, '0');
        const el = document.getElementById('live-clock');
        if (el) el.textContent = `${h}:${m}:${s}`;
    }

    updateClock();
    setInterval(updateClock, 1000);

    const video = document.getElementById('cameraPreview');
    const canvas = document.getElementById('captureCanvas');
    const placeholder = document.getElementById('cameraPlaceholder');
    const photoPreview = document.getElementById('photoPreview');
    const fileInput = document.getElementById('faceFileInput');
    const startCameraBtn = document.getElementById('startCameraBtn');
    const captureBtn = document.getElementById('captureBtn');
    const submitBtn = document.getElementById('submitAttendanceBtn');
    const messageBox = document.getElementById('attendanceMessage');
    let capturedBlob = null;
    let stream = null;

    function showMessage(type, text) {
        messageBox.className = 'rounded-2xl p-3 text-xs font-semibold ' + (type === 'success' ? 'bg-green-50 text-success border border-green-100' : 'bg-red-50 text-danger border border-red-100');
        messageBox.textContent = text;
        messageBox.classList.remove('hidden');
    }

    function setPreviewFromBlob(blob) {
        capturedBlob = blob;
        photoPreview.src = URL.createObjectURL(blob);
        photoPreview.classList.remove('hidden');
        video.classList.add('hidden');
        placeholder.classList.add('hidden');
    }

    startCameraBtn?.addEventListener('click', async () => {
        try {
            stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false });
            video.srcObject = stream;
            video.classList.remove('hidden');
            placeholder.classList.add('hidden');
            photoPreview.classList.add('hidden');
            captureBtn.disabled = false;
            showMessage('success', 'Kamera aktif. Posisikan wajah lalu tekan Ambil Foto.');
        } catch (error) {
            showMessage('error', 'Kamera tidak bisa dibuka. Gunakan upload selfie wajah.');
        }
    });

    captureBtn?.addEventListener('click', () => {
        if (!video.videoWidth) {
            showMessage('error', 'Kamera belum siap.');
            return;
        }

        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        canvas.getContext('2d').drawImage(video, 0, 0);
        canvas.toBlob((blob) => {
            if (blob) {
                setPreviewFromBlob(blob);
                stream?.getTracks().forEach((track) => track.stop());
                showMessage('success', 'Foto wajah siap dikirim.');
            }
        }, 'image/jpeg', 0.92);
    });

    fileInput?.addEventListener('change', () => {
        const file = fileInput.files?.[0];
        if (file) {
            setPreviewFromBlob(file);
            showMessage('success', 'Selfie wajah siap dikirim.');
        }
    });

    function currentPosition() {
        return new Promise((resolve, reject) => {
            if (!navigator.geolocation) {
                reject(new Error('Browser tidak mendukung GPS.'));
                return;
            }

            navigator.geolocation.getCurrentPosition(resolve, reject, {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0,
            });
        });
    }

    submitBtn?.addEventListener('click', async () => {
        if (!capturedBlob) {
            showMessage('error', 'Ambil atau upload foto wajah dulu.');
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Memproses absensi...';

        try {
            const position = await currentPosition();
            const formData = new FormData();
            formData.append('attendance_date', new Date().toISOString().slice(0, 10));
            formData.append('latitude', position.coords.latitude);
            formData.append('longitude', position.coords.longitude);
            formData.append('photo', capturedBlob, 'selfie-absen.jpg');

            const response = await fetch('{{ route('api.attendance.check-in') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: formData,
            });

            const payload = await response.json();

            if (!response.ok) {
                const errors = payload.errors ? Object.values(payload.errors).flat().join(' ') : payload.message;
                throw new Error(errors || 'Absensi gagal diproses.');
            }

            const attendance = payload.attendance;
            document.getElementById('check-in-time').textContent = new Date(attendance.check_in_at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            document.getElementById('face-score-label').textContent = `${Number(attendance.face_similarity || 0).toFixed(2)}%`;
            document.getElementById('today-status-pill').textContent = @json($statusLabels)[attendance.status] || attendance.status;
            showMessage(attendance.is_face_verified ? 'success' : 'error', payload.message + ' Status: ' + (document.getElementById('today-status-pill').textContent));
        } catch (error) {
            showMessage('error', error.message || 'Absensi gagal diproses.');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Kirim Absen Wajah';
        }
    });
</script>
@endsection
