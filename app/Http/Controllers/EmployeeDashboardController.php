<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\OvertimeRequest;
use App\Models\Payroll;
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

        $recentAttendances = Attendance::with('workLocation')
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

        $latestPayroll = Payroll::where('employee_id', $employee->id)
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

        return compact(
            'employee',
            'todayAttendance',
            'recentAttendances',
            'leaveRequests',
            'overtimeRequests',
            'latestPayroll',
            'announcements'
        );
    }
}
