<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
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
        $data = $request->validate($this->rules(requirePhoto: true));
        $employee = $request->user()->employee?->load('workLocation');
        abort_if(! $employee, 404, 'Profil pegawai tidak ditemukan.');

        $assignment = ! empty($data['assignment_id']) ? Assignment::find($data['assignment_id']) : null;
        $faceResult = $this->verifyFace($employee, $data['photo'], $face);
        $now = now();
        $date = Carbon::parse($data['attendance_date'] ?? $now->toDateString());
        $lateMinutes = (int) round(max(0, $now->format('H:i') > '08:15' ? $now->diffInMinutes($date->copy()->setTime(8, 15), false) * -1 : 0));
        $isLocationValid = true;
        $isFaceVerified = (bool) $faceResult['verified'];
        $distanceMeters = null;

        $status = match (true) {
            ! $isFaceVerified => 'rejected_face',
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
                'is_location_valid' => DB::raw('true'),
                'is_face_verified' => $isFaceVerified ? DB::raw('true') : DB::raw('false'),
                'is_anomaly' => $status === 'rejected_face' ? DB::raw('true') : DB::raw('false'),
                'anomaly_reason' => $status === 'rejected_face' ? 'Wajah tidak cocok.' : null,
                'face_error_message' => $isFaceVerified ? null : 'Similarity di bawah threshold.',
                'location_error_message' => null,
            ]
        );

        $audit->record('attendance.check_in', $attendance, null, $attendance->toArray());

        return response()->json(['message' => 'Check-in diproses.', 'attendance' => $attendance]);
    }

    public function checkOut(Request $request, GeofencingService $geofencing, AuditLogService $audit)
    {
        $data = $request->validate($this->rules(requirePhoto: false));
        $employee = $request->user()->employee?->load('workLocation');
        abort_if(! $employee, 404, 'Profil pegawai tidak ditemukan.');

        $date = Carbon::parse($data['attendance_date'] ?? now()->toDateString())->toDateString();
        $attendance = Attendance::where('employee_id', $employee->id)->whereDate('attendance_date', $date)->firstOrFail();
        $before = $attendance->toArray();
        $locationCheck = $geofencing->validateWorkLocation($employee->workLocation, (float) $data['latitude'], (float) $data['longitude']);

        $attendance->update([
            'check_out_at' => now(),
            'check_out_latitude' => $data['latitude'],
            'check_out_longitude' => $data['longitude'],
            'ip_address' => $request->ip(),
            'location_name' => $attendance->location_name ?? $this->fetchLocationName($request->ip()),
            'location_error_message' => $locationCheck['is_valid'] ? $attendance->location_error_message : 'GPS pulang di luar geofence.',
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

    private function rules(bool $requirePhoto): array
    {
        return [
            'attendance_date' => ['nullable', 'date'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'assignment_id' => ['nullable', 'exists:assignments,id'],
            'photo' => [$requirePhoto ? 'required' : 'nullable', 'image', 'max:5120'],
        ];
    }
}
