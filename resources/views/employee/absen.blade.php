@extends('layouts.mobile_employee')

@section('title', 'Absen Wajah - SKN Superapp')

@php
    $statusLabels = [
        'present' => 'Hadir',
        'late' => 'Terlambat',
        'field_duty' => 'Tugas Luar',
        'rejected_face' => 'Ditolak Wajah',
        'rejected_location' => 'Ditolak Lokasi',
        'outside_radius' => 'Ditolak Lokasi',
    ];
    $canCheckOut = $todayAttendance
        && $todayAttendance->is_face_verified
        && $todayAttendance->is_location_valid
        && ! $todayAttendance->check_out_at
        && ($canCheckOutByTime ?? true);
    $checkOutText = match (true) {
        $todayAttendance?->check_out_at !== null => 'Sudah Absen Pulang',
        ! $todayAttendance => 'Absen Masuk Dulu',
        ! $todayAttendance->is_face_verified => 'Check-in Ditolak Wajah',
        ! $todayAttendance->is_location_valid => 'Check-in Ditolak Lokasi',
        ! ($canCheckOutByTime ?? true) => 'Belum Jam Pulang',
        default => 'Absen Pulang',
    };
@endphp

@section('content')
<div class="hero-gradient px-5 pt-6 pb-8 text-white">
    <p class="text-white/60 text-xs font-semibold uppercase tracking-widest mb-1">Presensi Pegawai</p>
    <h1 class="text-2xl font-black leading-tight">Absen Wajah</h1>
    <p class="text-white/60 text-xs font-medium mt-1">Absen masuk dan pulang wajib verifikasi wajah dan lokasi kerja.</p>

    <div class="mt-6 glass-dark rounded-3xl p-5">
        <div class="flex items-center justify-between mb-4">
            <span class="text-xs font-bold text-white/90 uppercase tracking-widest">Status Hari Ini</span>
            <span id="today-status-pill" class="rounded-full border border-white/10 bg-white/10 px-2.5 py-1 text-[10px] font-bold">
                {{ $todayAttendance ? ($statusLabels[$todayAttendance->status] ?? $todayAttendance->status) : 'Belum Absen' }}
            </span>
        </div>
        <div class="grid grid-cols-3 gap-3">
            <div class="rounded-2xl bg-white/10 p-3.5">
                <div class="text-[9px] text-white/50 font-bold uppercase tracking-widest mb-1.5">Check In</div>
                <div id="check-in-time" class="text-xl font-black num">{{ $todayAttendance?->check_in_at?->format('H:i') ?? '--:--' }}</div>
            </div>
            <div class="rounded-2xl bg-white/10 p-3.5">
                <div class="text-[9px] text-white/50 font-bold uppercase tracking-widest mb-1.5">Check Out</div>
                <div id="check-out-time" class="text-xl font-black num">{{ $todayAttendance?->check_out_at?->format('H:i') ?? '--:--' }}</div>
            </div>
            <div class="rounded-2xl bg-white/10 p-3.5">
                <div class="text-[9px] text-white/50 font-bold uppercase tracking-widest mb-1.5">Similarity</div>
                <div id="face-score-label" class="text-xl font-black num">{{ $todayAttendance?->face_similarity !== null ? number_format($todayAttendance->face_similarity, 1, ',', '.').'%' : '--' }}</div>
            </div>
        </div>
        <div class="mt-3 rounded-2xl bg-white/10 px-3.5 py-3">
            <div class="flex items-center justify-between gap-3">
                <span class="text-[9px] text-white/50 font-bold uppercase tracking-widest">Lokasi</span>
                <span id="location-status-label" class="text-[10px] text-white/75 font-bold">
                    {{ $todayAttendance ? ($todayAttendance->is_location_valid ? 'Dalam Radius' : 'Di Luar Radius') : 'Belum Dicek' }}
                </span>
            </div>
            <div id="distance-label" class="mt-1 text-xs text-white/60 num">
                {{ $todayAttendance?->distance_meters !== null ? number_format($todayAttendance->distance_meters, 0, ',', '.').' meter dari titik kerja' : 'GPS akan diminta saat absen.' }}
            </div>
        </div>
        <div class="mt-3 grid grid-cols-3 gap-2 text-center">
            <div class="rounded-2xl bg-white/10 p-2.5">
                <div class="text-[8px] text-white/45 font-bold uppercase tracking-widest">Masuk</div>
                <div class="text-sm font-black num">{{ $attendanceSettings['start_time'] ?? '08:00' }}</div>
            </div>
            <div class="rounded-2xl bg-white/10 p-2.5">
                <div class="text-[8px] text-white/45 font-bold uppercase tracking-widest">Pulang</div>
                <div class="text-sm font-black num">{{ $attendanceSettings['end_time'] ?? '17:00' }}</div>
            </div>
            <div class="rounded-2xl bg-white/10 p-2.5">
                <div class="text-[8px] text-white/45 font-bold uppercase tracking-widest">Toleransi</div>
                <div class="text-sm font-black num">{{ $attendanceSettings['late_tolerance_minutes'] ?? 15 }}m</div>
            </div>
        </div>
    </div>
</div>

<div class="px-4 mt-5 space-y-5">
    <section id="absen-wajah" class="bg-surface rounded-3xl p-5 border border-hairline shadow-sm">
        <div class="flex items-start justify-between gap-3 mb-4">
            <div>
                <h2 class="text-base font-bold text-ink">Verifikasi Wajah Live</h2>
                <p class="text-xs text-muted mt-1 leading-relaxed">Foto dicocokkan dengan referensi HRD, lalu GPS dicek ke radius lokasi kerja. Jika wajah tidak cocok atau lokasi di luar radius, absensi ditolak.</p>
            </div>
            <span class="shrink-0 rounded-full bg-brand-50 px-3 py-1 text-[10px] font-bold text-brand-600">Face AI</span>
        </div>

        @if (! $employee->face_embedding)
            <div class="mb-4 rounded-2xl border border-amber-100 bg-amber-50 p-3 text-xs font-semibold text-amber-700">
                Foto referensi wajah belum tersedia. Minta HRD upload foto referensi pegawai dulu.
            </div>
        @endif

        <div class="space-y-3">
            @if ($fieldDutyAssignments->isNotEmpty())
                <div>
                    <label for="assignmentSelect" class="mb-1.5 block text-[11px] font-bold uppercase tracking-widest text-muted">Mode Lokasi</label>
                    <select id="assignmentSelect" class="w-full rounded-xl border border-hairline bg-canvas px-3 py-3 text-sm font-semibold text-ink">
                        <option value="">Lokasi kerja utama - {{ $employee->workLocation?->name ?? 'Belum diset' }}</option>
                        @foreach ($fieldDutyAssignments as $assignment)
                            <option value="{{ $assignment->id }}">
                                Tugas luar: {{ $assignment->title }} - radius {{ number_format($assignment->radius_meters, 0, ',', '.') }}m
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1.5 text-[11px] font-medium leading-relaxed text-muted">Pilih tugas luar hanya jika HRD memberi penugasan lokasi. Jika kosong, GPS dicek ke lokasi kerja utama.</p>
                </div>
            @endif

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
                Kirim Absen Masuk
            </button>
            <button type="button" id="checkOutBtn" class="w-full rounded-xl border border-hairline bg-canvas px-4 py-3 text-sm font-bold text-ink active:scale-95 disabled:opacity-50" @disabled(! $canCheckOut)>
                {{ $checkOutText }}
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
                        <div class="text-[11px] text-muted">
                            {{ $attendance->check_in_at?->format('H:i') ?? '--:--' }} - {{ $attendance->check_out_at?->format('H:i') ?? '--:--' }}
                            @if ($attendance->assignment)
                                - {{ $attendance->assignment->title }}
                            @else
                                - {{ $attendance->workLocation?->name ?? '-' }}
                            @endif
                        </div>
                        <div class="mt-1 text-[10px] font-semibold text-muted">
                            Face {{ $attendance->face_similarity !== null ? number_format($attendance->face_similarity, 1, ',', '.').'%' : '--' }}
                            @if ($attendance->distance_meters !== null)
                                · GPS {{ number_format($attendance->distance_meters, 0, ',', '.') }}m
                            @endif
                            @if ($attendance->late_minutes > 0)
                                · Telat {{ $attendance->late_minutes }}m
                            @endif
                        </div>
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
    const assignmentSelect = document.getElementById('assignmentSelect');
    const startCameraBtn = document.getElementById('startCameraBtn');
    const captureBtn = document.getElementById('captureBtn');
    const submitBtn = document.getElementById('submitAttendanceBtn');
    const checkOutBtn = document.getElementById('checkOutBtn');
    const messageBox = document.getElementById('attendanceMessage');
    const canCheckOutByTime = @json($canCheckOutByTime ?? true);
    let capturedBlob = null;
    let stream = null;

    function showMessage(type, text) {
        messageBox.className = 'rounded-2xl p-3 text-xs font-semibold ' + (type === 'success' ? 'bg-green-50 text-success border border-green-100' : 'bg-red-50 text-danger border border-red-100');
        messageBox.textContent = text;
        messageBox.classList.remove('hidden');
    }

    function todayLocalDate() {
        const now = new Date();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const day = String(now.getDate()).padStart(2, '0');

        return `${now.getFullYear()}-${month}-${day}`;
    }

    function getCurrentPosition() {
        return new Promise((resolve, reject) => {
            if (!navigator.geolocation) {
                reject(new Error('Browser tidak mendukung GPS/geolocation.'));
                return;
            }

            navigator.geolocation.getCurrentPosition(
                (position) => resolve({
                    latitude: position.coords.latitude,
                    longitude: position.coords.longitude,
                }),
                () => reject(new Error('Izin lokasi ditolak atau GPS tidak bisa dibaca. Aktifkan lokasi lalu coba lagi.')),
                {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 0,
                }
            );
        });
    }

    function updateLocationLabels(attendance) {
        const locationLabel = document.getElementById('location-status-label');
        const distanceLabel = document.getElementById('distance-label');

        if (locationLabel) {
            locationLabel.textContent = attendance.is_location_valid ? 'Dalam Radius' : 'Di Luar Radius';
        }

        if (distanceLabel) {
            const distance = Number(attendance.distance_meters ?? 0);
            distanceLabel.textContent = `${distance.toLocaleString('id-ID')} meter dari titik kerja`;
        }
    }

    function setPreviewFromBlob(blob) {
        capturedBlob = blob;
        photoPreview.src = URL.createObjectURL(blob);
        photoPreview.classList.remove('hidden');
        video.classList.add('hidden');
        placeholder.classList.add('hidden');
    }

    function clearCapturedPhoto() {
        capturedBlob = null;
        fileInput.value = '';
        photoPreview.removeAttribute('src');
        photoPreview.classList.add('hidden');
        video.classList.add('hidden');
        placeholder.classList.remove('hidden');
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
        submitBtn.textContent = 'Membaca GPS...';

        try {
            const position = await getCurrentPosition();
            const formData = new FormData();
            formData.append('attendance_date', todayLocalDate());
            formData.append('latitude', position.latitude);
            formData.append('longitude', position.longitude);
            formData.append('photo', capturedBlob, 'selfie-absen.jpg');
            if (assignmentSelect?.value) {
                formData.append('assignment_id', assignmentSelect.value);
            }

            submitBtn.textContent = 'Memproses absensi...';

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
            updateLocationLabels(attendance);
            if (attendance.is_face_verified && checkOutBtn) {
                checkOutBtn.disabled = !attendance.is_location_valid || !canCheckOutByTime;
                checkOutBtn.textContent = attendance.is_location_valid
                    ? (canCheckOutByTime ? 'Absen Pulang' : 'Belum Jam Pulang')
                    : 'Check-in Ditolak Lokasi';
            }
            showMessage(attendance.is_face_verified ? 'success' : 'error', payload.message + ' Status: ' + (statusLabels[attendance.status] || attendance.status));
            if (attendance.is_face_verified) {
                clearCapturedPhoto();
            }
        } catch (error) {
            showMessage('error', error.message || 'Absensi gagal diproses.');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Kirim Absen Masuk';
        }
    });

    checkOutBtn?.addEventListener('click', async () => {
        if (!capturedBlob) {
            showMessage('error', 'Ambil atau upload selfie wajah dulu untuk absen pulang.');
            return;
        }

        checkOutBtn.disabled = true;
        checkOutBtn.textContent = 'Membaca GPS...';

        try {
            const position = await getCurrentPosition();
            const formData = new FormData();
            formData.append('attendance_date', todayLocalDate());
            formData.append('latitude', position.latitude);
            formData.append('longitude', position.longitude);
            formData.append('photo', capturedBlob, 'selfie-pulang.jpg');

            checkOutBtn.textContent = 'Memproses pulang...';

            const response = await fetch('{{ route('api.attendance.check-out') }}', {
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
                throw new Error(errors || 'Absen pulang gagal diproses.');
            }

            const attendance = payload.attendance;
            document.getElementById('check-out-time').textContent = new Date(attendance.check_out_at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            document.getElementById('face-score-label').textContent = `${Number(attendance.face_similarity || 0).toFixed(2)}%`;
            updateLocationLabels(attendance);
            showMessage('success', payload.message);
            checkOutBtn.textContent = 'Sudah Absen Pulang';
            clearCapturedPhoto();
        } catch (error) {
            checkOutBtn.disabled = false;
            checkOutBtn.textContent = 'Absen Pulang';
            showMessage('error', error.message || 'Absen pulang gagal diproses.');
        }
    });
</script>
@endsection
