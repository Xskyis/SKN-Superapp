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
use Illuminate\Pagination\LengthAwarePaginator;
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
            ->paginate($request->input('per_page', 10))
            ->withQueryString();

        $stats = [
            'present' => Attendance::where('status', 'present')->count(),
            'late' => Attendance::where('status', 'late')->count(),
            'field_duty' => Attendance::where('status', 'field_duty')->count(),
            'rejected_face' => Attendance::where('status', 'rejected_face')->count(),
            'rejected_location' => Attendance::where('status', 'rejected_location')->count(),
        ];

        return view('hrd.absensi', compact('attendances', 'stats'));
    }

    public function exportAttendancesExcel(Request $request)
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\AttendanceExport($request), 'rekap-absensi.xlsx');
    }

    public function departments()
    {
        $departments = Department::withCount('employees')->orderBy('name')->get();
        $stats = [
            'total' => $departments->count(),
            'assigned_employees' => Employee::whereNotNull('department_id')->count(),
            'active_departments' => $departments->where('is_active', 'true')->count(),
            'inactive_departments' => $departments->where('is_active', 'false')->count(),
        ];

        return view('hrd.departemen', compact('departments', 'stats'));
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

    public function verifications(Request $request)
    {
        $type = $request->input('type');
        $search = $request->input('search');
        $departmentId = $request->input('department_id');

        $leaveQuery = LeaveRequest::with(['employee.department', 'histories'])
            ->when($search, fn ($q) => $q->whereHas('employee', fn ($q2) => $q2->where('name', 'ilike', "%{$search}%")->orWhere('nik', 'like', "%{$search}%")))
            ->when($departmentId, fn ($q) => $q->whereHas('employee', fn ($q2) => $q2->where('department_id', $departmentId)))
            ->latest();

        $overtimeQuery = OvertimeRequest::with(['employee.department', 'histories'])
            ->when($search, fn ($q) => $q->whereHas('employee', fn ($q2) => $q2->where('name', 'ilike', "%{$search}%")->orWhere('nik', 'like', "%{$search}%")))
            ->when($departmentId, fn ($q) => $q->whereHas('employee', fn ($q2) => $q2->where('department_id', $departmentId)))
            ->latest();

        if ($type === 'lembur') {
            $leaveRequests = collect();
            $overtimeRequests = $overtimeQuery->get();
        } elseif (in_array($type, ['cuti', 'sakit', 'izin'])) {
            $leaveRequests = $leaveQuery->where('type', $type)->get();
            $overtimeRequests = collect();
        } else {
            $leaveRequests = $leaveQuery->get();
            $overtimeRequests = $overtimeQuery->get();
        }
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
            $allRequests = $leaveRequests->concat($overtimeRequests),
            'pending' => $allRequests->where('status', 'pending')->count(),
            'approved_today' => $allRequests->where('status', 'approved')->filter(fn ($request) => optional($request['created_at'])->isToday())->count(),
        ];

        $page = $request->input('page', 1);
        $perPage = $request->input('per_page', 10);
        
        $paginatedRequests = new LengthAwarePaginator(
            $requests->forPage($page, $perPage)->values(),
            $requests->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );
        
        // Also fetch departments for the filter dropdown
        $departments = Department::orderBy('name')->get();

        return view('hrd.verifikasi_pengajuan', [
            'requests' => $paginatedRequests,
            'stats' => $stats,
            'departments' => $departments
        ]);
    }

    public function assignments(Request $request)
    {
        $assignments = Assignment::with(['employee.department', 'department', 'creator'])
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->input('search');
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('penerima'), function ($q) use ($request) {
                $penerima = $request->input('penerima');
                if (str_starts_with($penerima, 'emp_')) {
                    $q->where('employee_id', str_replace('emp_', '', $penerima));
                } elseif (str_starts_with($penerima, 'dep_')) {
                    $q->where('department_id', str_replace('dep_', '', $penerima));
                }
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('prioritas'), fn ($q) => $q->where('type', $request->input('prioritas')))
            ->when($request->filled('date'), function ($q) use ($request) {
                $date = $request->input('date');
                $q->where(function ($sub) use ($date) {
                    $sub->whereDate('start_date', '<=', $date)
                        ->where(function ($endSub) use ($date) {
                            $endSub->whereDate('end_date', '>=', $date)
                                   ->orWhereNull('end_date');
                        });
                });
            })
            ->latest('start_date')
            ->paginate($request->input('per_page', 10))
            ->withQueryString();

        $stats = [
            'active' => Assignment::where('status', 'published')->count(),
            'completed' => Assignment::where('status', 'completed')->count(),
            'overdue' => Assignment::where('status', 'published')->whereDate('end_date', '<', now()->toDateString())->count(),
        ];
        $employees = Employee::with('department')->where('status', 'active')->orderBy('name')->get();
        $departments = Department::orderBy('name')->get();

        return view('hrd.penugasan', compact('assignments', 'stats', 'employees', 'departments'));
    }

    public function announcements(Request $request)
    {
        $announcements = Announcement::with('creator')
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->input('search');
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'ilike', "%{$search}%")
                        ->orWhere('content', 'ilike', "%{$search}%");
                });
            })
            ->when($request->filled('audience'), fn($q) => $q->where('audience', $request->input('audience')))
            ->when($request->filled('status'), function ($q) use ($request) {
                $status = $request->input('status');
                if ($status === 'active') {
                    $q->where('is_active', 'true');
                } elseif ($status === 'inactive') {
                    $q->where('is_active', 'false');
                } elseif ($status === 'draft') {
                    $q->whereNull('published_at');
                }
            })
            ->when($request->filled('date'), function ($q) use ($request) {
                $q->whereDate('published_at', $request->input('date'));
            })
            ->latest('published_at')
            ->latest()
            ->paginate($request->input('per_page', 10))
            ->withQueryString();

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
    public function storeWorkLocation(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:32', 'unique:work_locations,code'],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius_meters' => ['required', 'integer', 'min:1'],
        ]);

        $data['is_active'] = 'true';

        WorkLocation::create($data);

        return back()->with('success', 'Lokasi kerja berhasil ditambahkan.');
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
