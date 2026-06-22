<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Assignment;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\OvertimeRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HrdDashboardController extends Controller
{
    public function index(Request $request)
    {
        [$startDate, $endDate] = $this->periodFromRequest($request);
        $search = $request->input('search');
        [
            'stats' => $stats,
            'pendingLeaveRequests' => $pendingLeaveRequests,
            'pendingOvertimeRequests' => $pendingOvertimeRequests,
            'attendanceBreakdown' => $attendanceBreakdown,
            'latestAnomalies' => $latestAnomalies,
            'approvedOvertimes' => $approvedOvertimes,
            'activeFieldAssignments' => $activeFieldAssignments,
        ] = $this->dashboardData($startDate, $endDate, $search);

        if ($request->expectsJson()) {
            return response()->json(compact(
                'stats',
                'pendingLeaveRequests',
                'pendingOvertimeRequests',
                'attendanceBreakdown',
                'latestAnomalies',
                'approvedOvertimes',
                'activeFieldAssignments'
            ));
        }

        return view('hrd.dashboard', compact(
            'stats',
            'pendingLeaveRequests',
            'pendingOvertimeRequests',
            'attendanceBreakdown',
            'latestAnomalies',
            'approvedOvertimes',
            'activeFieldAssignments'
        ));
    }

    public function exportCsv(Request $request)
    {
        [$startDate, $endDate] = $this->periodFromRequest($request);
        $search = $request->input('search');
        [
            'stats' => $stats,
            'pendingLeaveRequests' => $pendingLeaveRequests,
            'pendingOvertimeRequests' => $pendingOvertimeRequests,
            'attendanceBreakdown' => $attendanceBreakdown,
            'latestAnomalies' => $latestAnomalies,
            'approvedOvertimes' => $approvedOvertimes,
            'activeFieldAssignments' => $activeFieldAssignments,
        ] = $this->dashboardData($startDate, $endDate, $search);

        $rows = [
            ['Kategori', 'Nama', 'Nilai', 'Periode'],
            ['Statistik', 'Total Pegawai Aktif', $stats['total_employees'], $stats['period_label']],
            ['Statistik', 'Hadir', $stats['present'], $stats['period_label']],
            ['Statistik', 'Terlambat', $stats['late'], $stats['period_label']],
            ['Statistik', 'Tugas Luar', $stats['field_duty'], $stats['period_label']],
            ['Statistik', 'Cuti', $stats['leave'], $stats['period_label']],
            ['Statistik', 'Sakit', $stats['sick'], $stats['period_label']],
            ['Statistik', 'Izin', $stats['permission'], $stats['period_label']],
            ['Statistik', 'Ditolak Wajah', $stats['rejected_face'], $stats['period_label']],
            ['Statistik', 'Ditolak Lokasi', $stats['rejected_location'], $stats['period_label']],
            ['Statistik', 'Pending Pengajuan', $stats['pending_requests'], $stats['period_label']],
            ['Statistik', 'Lembur Approved Siap Payroll', $stats['approved_overtime_hours'], $stats['period_label']],
        ];

        foreach ($pendingLeaveRequests as $requestItem) {
            $rows[] = ['Pengajuan Pending', $requestItem->employee?->name ?? '-', $this->leaveTypeLabel($requestItem->type), $requestItem->start_date];
        }

        foreach ($pendingOvertimeRequests as $requestItem) {
            $rows[] = ['Pengajuan Pending', $requestItem->employee?->name ?? '-', 'Lembur', $requestItem->overtime_date];
        }

        foreach ($latestAnomalies as $attendance) {
            $rows[] = ['Anomali Absensi', $attendance->employee?->name ?? '-', $this->attendanceStatusLabel($attendance->status), $attendance->attendance_date];
        }

        foreach ($approvedOvertimes as $overtime) {
            $rows[] = ['Lembur Approved', $overtime->employee?->name ?? '-', $overtime->hours.' jam', $overtime->overtime_date];
        }

        $csv = collect($rows)
            ->map(fn ($row) => collect($row)->map(fn ($value) => '"'.str_replace('"', '""', (string) $value).'"')->implode(','))
            ->implode("\n");

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="dashboard-hrd-'.$stats['start_date'].'-'.$stats['end_date'].'.csv"',
        ]);
    }

    private function dashboardData(string $startDate, string $endDate, ?string $search = null): array
    {
        $attendanceQuery = Attendance::whereBetween('attendance_date', [$startDate, $endDate]);
        $leavePeriodQuery = LeaveRequest::where(function ($query) use ($startDate, $endDate) {
            $query->whereBetween('start_date', [$startDate, $endDate])
                 ->orWhereBetween('end_date', [$startDate, $endDate])
                 ->orWhere(function ($query) use ($startDate, $endDate) {
                     $query->where('start_date', '<=', $startDate)
                         ->where('end_date', '>=', $endDate);
                 });
        });
        $overtimePeriodQuery = OvertimeRequest::whereBetween('overtime_date', [$startDate, $endDate]);

        $stats = [
            'date' => $startDate,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'period_label' => $startDate === $endDate
                ? Carbon::parse($startDate)->translatedFormat('d M Y')
                : Carbon::parse($startDate)->translatedFormat('d M Y').' - '.Carbon::parse($endDate)->translatedFormat('d M Y'),
            'total_employees' => Employee::where('status', 'active')->count(),
            'present' => (clone $attendanceQuery)->whereIn('status', ['present', 'late'])->count(),
            'on_time' => (clone $attendanceQuery)->where('status', 'present')->count(),
            'late' => (clone $attendanceQuery)->where('status', 'late')->count(),
            'field_duty' => (clone $attendanceQuery)->where('status', 'field_duty')->count(),
            'leave' => (clone $attendanceQuery)->where('status', 'leave')->count(),
            'sick' => (clone $attendanceQuery)->where('status', 'sick')->count(),
            'permission' => (clone $attendanceQuery)->where('status', 'permission')->count(),
            'absent' => (clone $attendanceQuery)->where('status', 'absent')->count(),
            'rejected_face' => (clone $attendanceQuery)->where('status', 'rejected_face')->count(),
            'rejected_location' => (clone $attendanceQuery)->whereIn('status', ['rejected_location', 'outside_radius'])->count(),
            'anomalies' => (clone $attendanceQuery)->where(function ($query) {
                $query->whereRaw('is_anomaly is true')
                    ->orWhereIn('status', ['rejected_face', 'rejected_location', 'outside_radius']);
            })->count(),
            'active_field_assignments' => Assignment::where('type', 'field_duty')
                ->where('status', 'published')
                ->where('start_date', '<=', $endDate)
                ->where(function ($query) use ($startDate) {
                    $query->whereNull('end_date')->orWhere('end_date', '>=', $startDate);
                })
                ->count(),
            'pending_requests' => LeaveRequest::where('status', 'pending')->count() + OvertimeRequest::where('status', 'pending')->count(),
            'pending_leave_requests' => LeaveRequest::where('status', 'pending')->count(),
            'pending_overtime_requests' => OvertimeRequest::where('status', 'pending')->count(),
            'approved_overtime_count' => (clone $overtimePeriodQuery)->where('status', 'approved')->count(),
            'approved_overtime_hours' => (float) (clone $overtimePeriodQuery)->where('status', 'approved')->sum('hours'),
        ];

        $attendanceBreakdown = [
            ['label' => 'Hadir', 'value' => $stats['on_time'], 'class' => 'bg-green-500'],
            ['label' => 'Terlambat', 'value' => $stats['late'], 'class' => 'bg-yellow-500'],
            ['label' => 'Izin', 'value' => $stats['permission'], 'class' => 'bg-sky-500'],
            ['label' => 'Cuti', 'value' => $stats['leave'], 'class' => 'bg-indigo-500'],
            ['label' => 'Sakit', 'value' => $stats['sick'], 'class' => 'bg-purple-500'],
            ['label' => 'Tugas Luar', 'value' => $stats['field_duty'], 'class' => 'bg-cyan-500'],
            ['label' => 'Ditolak', 'value' => $stats['rejected_face'] + $stats['rejected_location'], 'class' => 'bg-red-500'],
        ];

        $pendingLeaveQuery = LeaveRequest::with('employee.department')->where('status', 'pending');
        if ($search) {
            $pendingLeaveQuery->whereHas('employee', function ($q) use ($search) {
                $q->where('name', 'ilike', '%' . $search . '%');
            });
        }
        $pendingLeaveRequests = $pendingLeaveQuery->latest()->limit(5)->get();

        $pendingOvertimeQuery = OvertimeRequest::with('employee.department')->where('status', 'pending');
        if ($search) {
            $pendingOvertimeQuery->whereHas('employee', function ($q) use ($search) {
                $q->where('name', 'ilike', '%' . $search . '%');
            });
        }
        $pendingOvertimeRequests = $pendingOvertimeQuery->latest()->limit(5)->get();

        $anomaliesQuery = Attendance::with(['employee.department', 'workLocation'])
            ->where(function ($query) {
                $query->whereRaw('is_anomaly is true')
                    ->orWhereIn('status', ['rejected_face', 'rejected_location', 'outside_radius']);
            });
        if ($search) {
            $anomaliesQuery->whereHas('employee', function ($q) use ($search) {
                $q->where('name', 'ilike', '%' . $search . '%');
            });
        } else {
            $anomaliesQuery->whereBetween('attendance_date', [$startDate, $endDate]);
        }
        $latestAnomalies = $anomaliesQuery->latest('attendance_date')->latest('id')->limit(5)->get();

        $approvedOvertimeQuery = OvertimeRequest::with('employee.department')
            ->where('status', 'approved');
        if ($search) {
            $approvedOvertimeQuery->whereHas('employee', function ($q) use ($search) {
                $q->where('name', 'ilike', '%' . $search . '%');
            });
        } else {
            $approvedOvertimeQuery->whereBetween('overtime_date', [$startDate, $endDate]);
        }
        $approvedOvertimes = $approvedOvertimeQuery->latest('overtime_date')->limit(5)->get();

        $assignmentQuery = Assignment::with(['employee.department', 'department'])
            ->where('type', 'field_duty')
            ->where('status', 'published');
        if ($search) {
            $assignmentQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhereHas('employee', function ($q2) use ($search) {
                      $q2->where('name', 'ilike', '%' . $search . '%');
                  });
            });
        } else {
            $assignmentQuery->where('start_date', '<=', $endDate)
                ->where(function ($query) use ($startDate) {
                    $query->whereNull('end_date')->orWhere('end_date', '>=', $startDate);
                });
        }
        $activeFieldAssignments = $assignmentQuery->latest('start_date')->limit(5)->get();

        return compact(
            'stats',
            'pendingLeaveRequests',
            'pendingOvertimeRequests',
            'attendanceBreakdown',
            'latestAnomalies',
            'approvedOvertimes',
            'activeFieldAssignments'
        );
    }

    private function periodFromRequest(Request $request): array
    {
        $startDate = Carbon::parse($request->input('start_date', $request->input('date', now()->toDateString())))->toDateString();
        $endDate = Carbon::parse($request->input('end_date', $startDate))->toDateString();

        if ($endDate < $startDate) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        return [$startDate, $endDate];
    }

    private function leaveTypeLabel(string $type): string
    {
        return [
            'permission' => 'Izin',
            'leave' => 'Cuti',
            'sick' => 'Sakit',
        ][$type] ?? ucfirst($type);
    }

    private function attendanceStatusLabel(string $status): string
    {
        return [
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
        ][$status] ?? ucfirst(str_replace('_', ' ', $status));
    }
}
