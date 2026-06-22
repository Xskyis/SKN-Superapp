<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\OvertimeRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HrdDashboardController extends Controller
{
    public function index(Request $request)
    {
        $date = Carbon::parse($request->input('date', now()->toDateString()))->toDateString();

        $stats = [
            'date' => $date,
            'total_employees' => Employee::where('status', 'active')->count(),
            'present_today' => Attendance::whereDate('attendance_date', $date)->whereIn('status', ['present', 'late'])->count(),
            'late_today' => Attendance::whereDate('attendance_date', $date)->where('status', 'late')->count(),
            'field_duty_today' => Attendance::whereDate('attendance_date', $date)->where('status', 'field_duty')->count(),
            'leave_today' => Attendance::whereDate('attendance_date', $date)->where('status', 'leave')->count(),
            'sick_today' => Attendance::whereDate('attendance_date', $date)->where('status', 'sick')->count(),
            'permission_today' => Attendance::whereDate('attendance_date', $date)->where('status', 'permission')->count(),
            'rejected_face_today' => Attendance::whereDate('attendance_date', $date)->where('status', 'rejected_face')->count(),
            'rejected_location_today' => Attendance::whereDate('attendance_date', $date)->whereIn('status', ['rejected_location', 'outside_radius'])->count(),
            'pending_requests' => LeaveRequest::where('status', 'pending')->count() + OvertimeRequest::where('status', 'pending')->count(),
        ];

        $pendingLeaveRequests = LeaveRequest::with('employee.department')
            ->where('status', 'pending')
            ->latest()
            ->limit(5)
            ->get();

        $pendingOvertimeRequests = OvertimeRequest::with('employee.department')
            ->where('status', 'pending')
            ->latest()
            ->limit(5)
            ->get();

        if ($request->expectsJson()) {
            return response()->json(compact('stats', 'pendingLeaveRequests', 'pendingOvertimeRequests'));
        }

        return view('hrd.dashboard', compact('stats', 'pendingLeaveRequests', 'pendingOvertimeRequests'));
    }
}
