<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\AppSetting;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\OvertimeRequest;
use App\Models\Payroll;
use Carbon\Carbon;
use Illuminate\Http\Request;

class EmployeeDashboardController extends Controller
{
    public function index(Request $request)
    {
        $data = $this->pageData($request);

        return view('employee.dashboard', $data);
    }

    public function attendance(Request $request)
    {
        $data = $this->pageData($request);

        return view('employee.absen', $data);
    }

    public function profile(Request $request)
    {
        $data = $this->pageData($request);

        return view('employee.profile', $data);
    }

    private function pageData(Request $request): array
    {
        $employee = $request->user()->employee?->load(['department', 'jobClass', 'workLocation']);
        abort_if(! $employee, 404, 'Profil pegawai tidak ditemukan.');

        $today = now()->toDateString();
        $todayAttendance = Attendance::with('workLocation')
            ->where('employee_id', $employee->id)
            ->whereDate('attendance_date', $today)
            ->first();

        $recentAttendances = Attendance::with(['workLocation', 'assignment'])
            ->where('employee_id', $employee->id)
            ->latest('attendance_date')
            ->limit(5)
            ->get();

        $leaveRequests = LeaveRequest::where('employee_id', $employee->id)
            ->latest()
            ->limit(3)
            ->get();

        $overtimeRequests = OvertimeRequest::where('employee_id', $employee->id)
            ->latest()
            ->limit(3)
            ->get();

        $requestHistory = $leaveRequests
            ->map(fn ($request) => [
                'type' => $request->type,
                'label' => [
                    'leave' => 'Cuti',
                    'permission' => 'Izin',
                    'sick' => 'Sakit',
                ][$request->type] ?? ucfirst($request->type),
                'period' => $request->start_date?->translatedFormat('d M Y').' - '.$request->end_date?->translatedFormat('d M Y'),
                'reason' => $request->reason,
                'status' => $request->status,
                'verification_note' => $request->verification_note,
                'attachment_path' => $request->attachment_path,
                'created_at' => $request->created_at,
            ])
            ->concat($overtimeRequests->map(fn ($request) => [
                'type' => 'overtime',
                'label' => 'Lembur',
                'period' => $request->overtime_date?->translatedFormat('d M Y').' '.$request->start_time.'-'.$request->end_time,
                'reason' => $request->reason,
                'status' => $request->status,
                'verification_note' => $request->verification_note,
                'attachment_path' => null,
                'created_at' => $request->created_at,
            ]))
            ->sortByDesc('created_at')
            ->values();

        $latestPayroll = Payroll::with(['deductions', 'overtimes'])
            ->where('employee_id', $employee->id)
            ->where('status', 'final')
            ->latest('period')
            ->first()
            ?: Payroll::with(['deductions', 'overtimes'])
                ->where('employee_id', $employee->id)
                ->latest('period')
                ->first();

        $announcements = Announcement::whereRaw('is_active is true')
            ->where(function ($query) {
                $query->whereIn('audience', ['all', 'employee'])
                    ->orWhereNull('audience');
            })
            ->latest('published_at')
            ->latest()
            ->limit(2)
            ->get();

        $assignments = Assignment::where('status', 'published')
            ->whereDate('start_date', '<=', $today)
            ->where(function ($query) use ($today) {
                $query->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', $today);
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
            ->latest('start_date')
            ->limit(3)
            ->get();

        $fieldDutyAssignments = Assignment::where('status', 'published')
            ->where('type', 'field_duty')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->whereNotNull('radius_meters')
            ->whereDate('start_date', '<=', $today)
            ->where(function ($query) use ($today) {
                $query->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', $today);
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
            ->latest('start_date')
            ->get();

        $attendanceSettings = $this->attendanceSettings();
        $scheduledEnd = Carbon::parse($today.' '.$attendanceSettings['end_time']);
        $canCheckOutByTime = now()->gte($scheduledEnd);

        return compact(
            'employee',
            'todayAttendance',
            'recentAttendances',
            'leaveRequests',
            'overtimeRequests',
            'requestHistory',
            'latestPayroll',
            'announcements',
            'assignments',
            'fieldDutyAssignments',
            'attendanceSettings',
            'canCheckOutByTime'
        );
    }

    private function attendanceSettings(): array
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

    private function normalizeTime(string $time, string $fallback): string
    {
        return preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $time) === 1
            ? substr($time, 0, 5)
            : $fallback;
    }
}
