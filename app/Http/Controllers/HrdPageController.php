<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\AppSetting;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\JobClass;
use App\Models\LeaveRequest;
use App\Models\OvertimeRequest;
use App\Models\User;
use App\Models\WorkLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HrdPageController extends Controller
{
    public function attendances(Request $request)
    {
        $attendances = Attendance::with(['employee.department', 'workLocation', 'assignment'])
            ->when($request->filled('date'), fn ($query) => $query->whereDate('attendance_date', $request->input('date')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->when($request->boolean('anomaly'), fn ($query) => $query->where(fn ($inner) => $inner
                ->whereRaw('is_anomaly is true')
                ->orWhereIn('status', ['rejected_face', 'rejected_location', 'outside_radius'])
            ))
            ->latest('attendance_date')
            ->latest('check_in_at')
            ->paginate(10);

        $stats = [
            'present' => Attendance::where('status', 'present')->count(),
            'late' => Attendance::where('status', 'late')->count(),
            'field_duty' => Attendance::where('status', 'field_duty')->count(),
            'rejected_face' => Attendance::where('status', 'rejected_face')->count(),
            'rejected_location' => Attendance::where('status', 'rejected_location')->count(),
        ];

        return view('hrd.absensi', compact('attendances', 'stats'));
    }

    public function exportAttendancesCsv(Request $request)
    {
        $attendances = Attendance::with(['employee.department', 'workLocation'])
            ->when($request->filled('date'), fn ($query) => $query->whereDate('attendance_date', $request->input('date')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->latest('attendance_date')
            ->get();

        $rows = collect([['Tanggal', 'NIK', 'Nama', 'Departemen', 'Check In', 'Check Out', 'Lokasi', 'Similarity', 'Status']])
            ->concat($attendances->map(fn ($attendance) => [
                optional($attendance->attendance_date)->format('Y-m-d'),
                $attendance->employee?->nik,
                $attendance->employee?->name,
                $attendance->employee?->department?->name,
                optional($attendance->check_in_at)->format('H:i'),
                optional($attendance->check_out_at)->format('H:i'),
                $attendance->workLocation?->name,
                $attendance->face_similarity,
                $attendance->status,
            ]));

        $csv = $rows
            ->map(fn ($row) => collect($row)->map(fn ($value) => '"'.str_replace('"', '""', (string) $value).'"')->implode(','))
            ->implode("\n");

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="rekap-absensi.csv"',
        ]);
    }

    public function jobClasses()
    {
        $jobClasses = JobClass::withCount('employees')->orderBy('min_salary')->get();
        $stats = [
            'total' => $jobClasses->count(),
            'classified_employees' => Employee::whereNotNull('job_class_id')->count(),
            'min_salary' => (int) $jobClasses->min('min_salary'),
            'max_salary' => (int) $jobClasses->max('max_salary'),
        ];

        return view('hrd.kelas_jabatan', compact('jobClasses', 'stats'));
    }

    public function verifications()
    {
        $leaveRequests = LeaveRequest::with(['employee.department', 'histories'])
            ->latest()
            ->get();
        $overtimeRequests = OvertimeRequest::with(['employee.department', 'histories'])
            ->latest()
            ->get();
        $requests = $leaveRequests->map(fn ($request) => [
            'id' => $request->id,
            'source' => 'leave',
            'kind' => $request->type,
            'label' => match ($request->type) {
                'leave' => 'Cuti',
                'sick' => 'Sakit',
                default => 'Izin',
            },
            'employee' => $request->employee,
            'detail' => $request->start_date->format('d M').' - '.$request->end_date->format('d M'),
            'reason' => $request->reason,
            'attachment_path' => $request->attachment_path,
            'status' => $request->status,
            'created_at' => $request->created_at,
            'approve_route' => route('hrd.leave.approve', $request),
            'reject_route' => route('hrd.leave.reject', $request),
        ])->concat($overtimeRequests->map(fn ($request) => [
            'id' => $request->id,
            'source' => 'overtime',
            'kind' => 'overtime',
            'label' => 'Lembur',
            'employee' => $request->employee,
            'detail' => $request->overtime_date->format('d M').' '.$request->start_time.'-'.$request->end_time,
            'reason' => $request->reason,
            'attachment_path' => null,
            'status' => $request->status,
            'created_at' => $request->created_at,
            'approve_route' => route('hrd.overtime.approve', $request),
            'reject_route' => route('hrd.overtime.reject', $request),
        ]))->sortByDesc('created_at')->values();

        $stats = [
            'pending' => $requests->where('status', 'pending')->count(),
            'approved_today' => $requests->where('status', 'approved')->filter(fn ($request) => optional($request['created_at'])->isToday())->count(),
        ];

        return view('hrd.verifikasi_pengajuan', compact('requests', 'stats'));
    }

    public function assignments()
    {
        $assignments = Assignment::with(['employee.department', 'department', 'creator'])
            ->latest('start_date')
            ->paginate(10);

        $stats = [
            'active' => Assignment::where('status', 'published')->count(),
            'completed' => Assignment::where('status', 'completed')->count(),
            'overdue' => Assignment::where('status', 'published')->whereDate('end_date', '<', now()->toDateString())->count(),
        ];
        $employees = Employee::with('department')->where('status', 'active')->orderBy('name')->get();
        $departments = Department::where('is_active', 'true')->orderBy('name')->get();

        return view('hrd.penugasan', compact('assignments', 'stats', 'employees', 'departments'));
    }

    public function announcements()
    {
        $announcements = Announcement::with('creator')
            ->latest('published_at')
            ->latest()
            ->paginate(10);

        $stats = [
            'active' => Announcement::where('is_active', 'true')->count(),
            'draft' => Announcement::whereNull('published_at')->count(),
            'audiences' => Announcement::select('audience', DB::raw('count(*) as total'))->groupBy('audience')->pluck('total', 'audience'),
        ];

        return view('hrd.pengumuman', compact('announcements', 'stats'));
    }

    public function settings()
    {
        $stats = [
            'departments' => Department::count(),
            'work_locations' => WorkLocation::count(),
            'users' => User::count(),
            'active_users' => User::where('is_active', 'true')->count(),
        ];
        $departments = Department::orderBy('name')->get();
        $workLocations = WorkLocation::orderBy('name')->get();
        $users = User::with('roles')->latest()->limit(10)->get();
        $attendanceSettings = [
            'attendance_start_time' => AppSetting::where('group', 'attendance')->where('key', 'attendance_start_time')->value('value') ?? '08:00',
            'attendance_end_time' => AppSetting::where('group', 'attendance')->where('key', 'attendance_end_time')->value('value') ?? '17:00',
            'late_tolerance_minutes' => AppSetting::where('group', 'attendance')->where('key', 'late_tolerance_minutes')->value('value') ?? '15',
        ];

        return view('hrd.pengaturan', compact('stats', 'departments', 'workLocations', 'users', 'attendanceSettings'));
    }

    public function updateAttendanceSettings(Request $request)
    {
        $data = $request->validate([
            'attendance_start_time' => ['required', 'date_format:H:i'],
            'attendance_end_time' => ['required', 'date_format:H:i', 'after:attendance_start_time'],
            'late_tolerance_minutes' => ['required', 'integer', 'min:0', 'max:240'],
        ]);

        $settings = [
            'attendance_start_time' => [$data['attendance_start_time'], 'time', 'Jam mulai kerja normal'],
            'attendance_end_time' => [$data['attendance_end_time'], 'time', 'Jam selesai kerja normal'],
            'late_tolerance_minutes' => [(string) $data['late_tolerance_minutes'], 'integer', 'Toleransi keterlambatan'],
        ];

        foreach ($settings as $key => [$value, $type, $description]) {
            AppSetting::updateOrCreate(
                ['group' => 'attendance', 'key' => $key],
                compact('value', 'type', 'description')
            );
        }

        return back()->with('success', 'Aturan kehadiran berhasil disimpan.');
    }
}
