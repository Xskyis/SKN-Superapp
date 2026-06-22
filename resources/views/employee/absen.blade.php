@extends('layouts.mobile_employee')

@section('title', 'Absen Wajah - SKN Superapp')

@php
    $statusLabels = [
        'present' => 'Hadir',
        'late' => 'Terlambat',
        'field_duty' => 'Tugas Luar',
        'rejected_face' => 'Ditolak Wajah',
        'rejected_location' => 'Ditolak Lokasi',
    ];
@endphp

@section('content')
<div class="hero-gradient px-5 pt-6 pb-8 text-white">
    <p class="text-white/60 text-xs font-semibold uppercase tracking-widest mb-1">Presensi Pegawai</p>
    <h1 class="text-2xl font-black leading-tight">Absen Wajah</h1>
    <p class="text-white/60 text-xs font-medium mt-1">Face AI memakai threshold paten 70%. GPS dinonaktifkan untuk test.</p>

    <div class="mt-6 glass-dark rounded-3xl p-5">
        <div class="flex items-center justify-between mb-4">
            <span class="text-xs font-bold text-white/90 uppercase tracking-widest">Status Hari Ini</span>
            <span id="today-status-pill" class="rounded-full border border-white/10 bg-white/10 px-2.5 py-1 text-[10px] font-bold">
                {{ $todayAttendance ? ($statusLabels[$todayAttendance->status] ?? $todayAttendance->status) : 'Belum Absen' }}
            </span>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div class="rounded-2xl bg-white/10 p-3.5">
                <div class="text-[9px] text-white/50 font-bold uppercase tracking-widest mb-1.5">Check In</div>
                <div id="check-in-time" class="text-2xl font-black num">{{ $todayAttendance?->check_in_at?->format('H:i') ?? '--:--' }}</div>
            </div>
            <div class="rounded-2xl bg-white/10 p-3.5">
                <div class="text-[9px] text-white/50 font-bold uppercase tracking-widest mb-1.5">Similarity</div>
                <div id="face-score-label" class="text-2xl font-black num">{{ $todayAttendance?->face_similarity !== null ? number_format($todayAttendance->face_similarity, 1, ',', '.').'%' : '--' }}</div>
            </div>
        </div>
    </div>
</div>

<div class="px-4 mt-5 space-y-5">
    <section id="absen-wajah" class="bg-surface rounded-3xl p-5 border border-hairline shadow-sm">
        <div class="flex items-start justify-between gap-3 mb-4">
            <div>
                <h2 class="text-base font-bold text-ink">Verifikasi Wajah Live</h2>
                <p class="text-xs text-muted mt-1 leading-relaxed">Foto akan dicocokkan dengan referensi wajah yang di-upload HRD. Jika similarity di bawah 70%, absen ditolak.</p>
            </div>
            <span class="shrink-0 rounded-full bg-brand-50 px-3 py-1 text-[10px] font-bold text-brand-600">Face AI</span>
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
</div>

<script>
    const statusLabels = @json($statusLabels);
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

    submitBtn?.addEventListener('click', async () => {
        if (!capturedBlob) {
            showMessage('error', 'Ambil atau upload foto wajah dulu.');
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Memproses absensi...';

        try {
            const formData = new FormData();
            formData.append('attendance_date', new Date().toISOString().slice(0, 10));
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
            document.getElementById('today-status-pill').textContent = statusLabels[attendance.status] || attendance.status;
            showMessage(attendance.is_face_verified ? 'success' : 'error', payload.message + ' Status: ' + (statusLabels[attendance.status] || attendance.status));
        } catch (error) {
            showMessage('error', error.message || 'Absensi gagal diproses.');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Kirim Absen Wajah';
        }
    });
</script>
@endsection
