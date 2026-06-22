<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AppSetting;
use App\Models\Attendance;
use App\Services\AuditLogService;
use App\Services\FaceRecognitionService;
use App\Services\GeofencingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class AttendanceController extends Controller
{
    public function history(Request $request)
    {
        $employee = $request->user()->employee;
        abort_if(! $employee, 404, 'Profil pegawai tidak ditemukan.');

        $attendances = Attendance::with(['workLocation', 'assignment'])
            ->where('employee_id', $employee->id)
            ->latest('attendance_date')
            ->paginate($request->integer('per_page', 15));

        return response()->json(['attendances' => $attendances]);
    }

    public function checkIn(Request $request, GeofencingService $geofencing, FaceRecognitionService $face, AuditLogService $audit)
    {
        $data = $request->validate($this->rules(requirePhoto: true, requireLocation: true));
        $employee = $request->user()->employee?->load('workLocation');
        abort_if(! $employee, 404, 'Profil pegawai tidak ditemukan.');
        abort_if(! $employee->workLocation, 422, 'Lokasi kerja pegawai belum diset.');

        $now = now();
        $date = Carbon::parse($data['attendance_date'] ?? $now->toDateString());
        $assignment = $this->resolveFieldDutyAssignment($employee, $data['assignment_id'] ?? null, $date);
        $faceResult = $this->verifyFace($employee, $data['photo'], $face);
        $locationResult = $this->verifyLocation($employee, $assignment, (float) $data['latitude'], (float) $data['longitude'], $geofencing);
        $attendanceRules = $this->attendanceRules();
        $lateMinutes = $this->lateMinutes($now, $date, $attendanceRules);
        $isLocationValid = (bool) $locationResult['is_valid'];
        $isFaceVerified = (bool) $faceResult['verified'];
        $distanceMeters = $locationResult['distance_meters'];

        $status = match (true) {
            ! $isFaceVerified => 'rejected_face',
            ! $isLocationValid => 'rejected_location',
            $assignment !== null => 'field_duty',
            $lateMinutes > 0 => 'late',
            default => 'present',
        };

        $attendance = Attendance::updateOrCreate(
            ['employee_id' => $employee->id, 'attendance_date' => $date->toDateString()],
            [
                'work_location_id' => $employee->work_location_id,
                'assignment_id' => $assignment?->id,
                'check_in_at' => $now,
                'check_in_latitude' => $data['latitude'] ?? null,
                'check_in_longitude' => $data['longitude'] ?? null,
                'ip_address' => $request->ip(),
                'location_name' => $this->fetchLocationName($request->ip()),
                'distance_meters' => $distanceMeters,
                'face_similarity' => $faceResult['similarity'],
                'status' => $status,
                'late_minutes' => $lateMinutes,
                'is_location_valid' => $isLocationValid ? DB::raw('true') : DB::raw('false'),
                'is_face_verified' => $isFaceVerified ? DB::raw('true') : DB::raw('false'),
                'is_anomaly' => in_array($status, ['rejected_face', 'rejected_location'], true) ? DB::raw('true') : DB::raw('false'),
                'anomaly_reason' => match ($status) {
                    'rejected_face' => 'Wajah tidak cocok.',
                    'rejected_location' => 'Lokasi di luar radius.',
                    default => null,
                },
                'face_error_message' => $isFaceVerified ? null : 'Similarity di bawah threshold.',
                'location_error_message' => $isLocationValid ? null : 'GPS di luar geofence.',
            ]
        );

        $audit->record('attendance.check_in', $attendance, null, $attendance->toArray());

        return response()->json(['message' => 'Check-in diproses.', 'attendance' => $attendance]);
    }

    public function checkOut(Request $request, GeofencingService $geofencing, FaceRecognitionService $face, AuditLogService $audit)
    {
        $data = $request->validate($this->rules(requirePhoto: true, requireLocation: true));
        $employee = $request->user()->employee?->load('workLocation');
        abort_if(! $employee, 404, 'Profil pegawai tidak ditemukan.');
        abort_if(! $employee->workLocation, 422, 'Lokasi kerja pegawai belum diset.');

        $date = Carbon::parse($data['attendance_date'] ?? now()->toDateString())->toDateString();
        $attendance = Attendance::with('assignment')->where('employee_id', $employee->id)->whereDate('attendance_date', $date)->firstOrFail();
        abort_if(! $attendance->is_face_verified || $attendance->status === 'rejected_face', 422, 'Check-in belum terverifikasi wajah.');
        abort_if(! $attendance->is_location_valid || $attendance->status === 'rejected_location', 422, 'Check-in belum valid lokasi.');
        abort_if($attendance->check_out_at, 422, 'Pegawai sudah absen pulang.');

        $attendanceRules = $this->attendanceRules();
        $scheduledEnd = $this->scheduledDateTime(Carbon::parse($date), $attendanceRules['end_time']);
        abort_if(now()->lt($scheduledEnd), 422, 'Absen pulang baru bisa dilakukan setelah jam pulang HRD: '.$attendanceRules['end_time'].'.');

        $before = $attendance->toArray();
        $faceResult = $this->verifyFace($employee, $data['photo'], $face);
        $locationResult = $this->verifyLocation($employee, $attendance->assignment, (float) $data['latitude'], (float) $data['longitude'], $geofencing);
        $isFaceVerified = (bool) $faceResult['verified'];
        $isLocationValid = (bool) $locationResult['is_valid'];

        if (! $isFaceVerified) {
            $audit->record('attendance.check_out_rejected', $attendance, $before, [
                'face_similarity' => $faceResult['similarity'],
                'is_face_verified' => false,
                'reason' => 'Wajah pulang tidak cocok.',
            ]);

            return response()->json([
                'message' => 'Absen pulang ditolak. Wajah tidak cocok.',
                'attendance' => $attendance->fresh(),
                'face_similarity' => $faceResult['similarity'],
            ], 422);
        }

        if (! $isLocationValid) {
            $audit->record('attendance.check_out_rejected', $attendance, $before, [
                'distance_meters' => $locationResult['distance_meters'],
                'is_location_valid' => false,
                'reason' => 'Lokasi pulang di luar radius.',
            ]);

            return response()->json([
                'message' => 'Absen pulang ditolak. Lokasi di luar radius.',
                'attendance' => $attendance->fresh(),
                'distance_meters' => $locationResult['distance_meters'],
            ], 422);
        }

        $attendance->update([
            'check_out_at' => now(),
            'check_out_latitude' => $data['latitude'],
            'check_out_longitude' => $data['longitude'],
            'ip_address' => $request->ip(),
            'location_name' => $attendance->location_name ?? $this->fetchLocationName($request->ip()),
            'distance_meters' => $locationResult['distance_meters'],
            'face_similarity' => $faceResult['similarity'],
            'is_face_verified' => DB::raw('true'),
            'is_location_valid' => DB::raw('true'),
            'face_error_message' => null,
            'location_error_message' => null,
        ]);

        $audit->record('attendance.check_out', $attendance, $before, $attendance->fresh()->toArray());

        return response()->json(['message' => 'Check-out diproses.', 'attendance' => $attendance->fresh()]);
    }

    private function verifyFace($employee, $photo, FaceRecognitionService $face): array
    {
        if (! is_array($employee->face_embedding) || empty($employee->face_embedding)) {
            return ['verified' => false, 'similarity' => 0];
        }

        try {
            $result = $face->verify($photo, $employee->face_embedding);
            $similarity = (float) ($result['similarity'] ?? $result['score'] ?? $result['face_similarity'] ?? 0);
            $threshold = $this->faceThresholdPercent();
            $verified = $similarity >= $threshold;

            return ['verified' => $verified, 'similarity' => $similarity];
        } catch (Throwable) {
            return ['verified' => false, 'similarity' => 0];
        }
    }

    private function verifyLocation($employee, ?Assignment $assignment, float $latitude, float $longitude, GeofencingService $geofencing): array
    {
        if ($assignment && $assignment->type === 'field_duty' && $assignment->latitude !== null && $assignment->longitude !== null && $assignment->radius_meters !== null) {
            return $geofencing->validateAssignment($assignment, $latitude, $longitude);
        }

        return $geofencing->validateWorkLocation($employee->workLocation, $latitude, $longitude);
    }

    private function resolveFieldDutyAssignment($employee, mixed $assignmentId, Carbon $date): ?Assignment
    {
        if (empty($assignmentId)) {
            return null;
        }

        $assignment = Assignment::whereKey($assignmentId)
            ->where('type', 'field_duty')
            ->where('status', 'published')
            ->whereDate('start_date', '<=', $date->toDateString())
            ->where(function ($query) use ($date) {
                $query->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', $date->toDateString());
            })
            ->where(function ($query) use ($employee) {
                $query->where('employee_id', $employee->id);

                if ($employee->department_id) {
                    $query->orWhere(function ($query) use ($employee) {
                        $query->whereNull('employee_id')
                            ->where('department_id', $employee->department_id);
                    });
                }

                $query->orWhere(function ($query) {
                    $query->whereNull('employee_id')
                        ->whereNull('department_id');
                });
            })
            ->first();

        abort_if(! $assignment, 422, 'Tugas luar tidak valid untuk pegawai atau tanggal ini.');
        abort_if($assignment->latitude === null || $assignment->longitude === null || $assignment->radius_meters === null, 422, 'Tugas luar belum memiliki titik geofence.');

        return $assignment;
    }

    private function fetchLocationName(?string $ip): ?string
    {
        if (empty($ip) || in_array($ip, ['127.0.0.1', '::1'])) {
            return null;
        }

        try {
            $response = \Illuminate\Support\Facades\Http::timeout(3)->get("http://ip-api.com/json/{$ip}");
            if ($response->successful() && $response->json('status') === 'success') {
                $city = $response->json('city');
                $region = $response->json('regionName');
                return $city . ($region ? ', ' . $region : '');
            }
        } catch (Throwable) {
            return null;
        }

        return null;
    }

    private function faceThresholdPercent(): float
    {
        $threshold = (float) config('services.face.threshold', 70);

        return $threshold <= 1 ? $threshold * 100 : $threshold;
    }

    private function attendanceRules(): array
    {
        $settings = AppSetting::where('group', 'attendance')
            ->whereIn('key', ['attendance_start_time', 'attendance_end_time', 'late_tolerance_minutes'])
            ->pluck('value', 'key');

        return [
            'start_time' => $this->normalizeTime((string) ($settings['attendance_start_time'] ?? '08:00'), '08:00'),
            'end_time' => $this->normalizeTime((string) ($settings['attendance_end_time'] ?? '17:00'), '17:00'),
            'late_tolerance_minutes' => max(0, (int) ($settings['late_tolerance_minutes'] ?? 15)),
        ];
    }

    private function lateMinutes(Carbon $now, Carbon $attendanceDate, array $rules): int
    {
        $lateThreshold = $this->scheduledDateTime($attendanceDate, $rules['start_time'])
            ->addMinutes($rules['late_tolerance_minutes']);

        if ($now->lte($lateThreshold)) {
            return 0;
        }

        return (int) floor(($now->getTimestamp() - $lateThreshold->getTimestamp()) / 60);
    }

    private function scheduledDateTime(Carbon $date, string $time): Carbon
    {
        return $date->copy()->setTimeFromTimeString($time);
    }

    private function normalizeTime(string $time, string $fallback): string
    {
        return preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $time) === 1
            ? substr($time, 0, 5)
            : $fallback;
    }

    private function rules(bool $requirePhoto, bool $requireLocation = false): array
    {
        return [
            'attendance_date' => ['nullable', 'date'],
            'latitude' => [$requireLocation ? 'required' : 'nullable', 'numeric', 'between:-90,90'],
            'longitude' => [$requireLocation ? 'required' : 'nullable', 'numeric', 'between:-180,180'],
            'assignment_id' => ['nullable', 'exists:assignments,id'],
            'photo' => [$requirePhoto ? 'required' : 'nullable', 'image', 'max:5120'],
        ];
    }
}
