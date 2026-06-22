<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\DeductionType;
use App\Models\Employee;
use App\Models\OvertimeRate;
use App\Models\Payroll;
use App\Models\PayrollDeduction;
use App\Models\SalaryComponent;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FinancePageController extends Controller
{
    public function dashboard(Request $request)
    {
        $period = $this->period($request);
        $stats = $this->payrollStats($period);
        
        $search = $request->input('search');
        $query = Payroll::with(['employee.department', 'employee.jobClass']);

        if ($search) {
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('name', 'ilike', '%' . $search . '%');
            });
        } else {
            $query->where('period', $period);
        }

        $payrolls = $query->latest('id')
            ->limit(8)
            ->get();

        $composition = [
            'Gaji Pokok' => $stats['total_base_salary'],
            'Tunjangan' => $stats['total_allowance'],
            'Honor Lembur' => $stats['total_overtime_pay'],
            'Potongan' => $stats['total_deductions'],
        ];

        return view('finance.dashboard', compact('period', 'stats', 'payrolls', 'composition'));
    }

    public function payroll(Request $request)
    {
        $period = $this->period($request);
        $stats = $this->payrollStats($period);
        $employees = Employee::with(['department', 'jobClass', 'payrolls' => fn ($query) => $query->where('period', $period)])
            ->where('status', 'active')
            ->latest('id')
            ->limit(10)
            ->get();

        $search = $request->input('search');
        $query = Payroll::with(['employee.department', 'employee.jobClass', 'overtimes', 'deductions']);

        if ($search) {
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('name', 'ilike', '%' . $search . '%');
            });
        } else {
            $query->where('period', $period);
        }

        $payrolls = $query->orderByRaw("case when status = 'draft' then 0 else 1 end")
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('finance.payroll', compact('period', 'stats', 'employees', 'payrolls'));
    }

    public function salaryComponents(Request $request)
    {
        $period = $this->period($request);
        $search = $request->input('search');

        $query = Employee::with(['department', 'jobClass', 'payrolls' => fn ($query) => $query->where('period', $period)])
            ->where('status', 'active');

        if ($search) {
            $query->where('name', 'ilike', '%' . $search . '%');
        }

        $employees = $query->latest('id')
            ->paginate(15)
            ->withQueryString();

        $totalEmployees = Employee::where('status', 'active')->count();
        $issuedSlips = Payroll::where('period', $period)->where('status', 'final')->count();
        $draftPayrolls = Payroll::where('period', $period)->where('status', 'draft')->count();

        return view('finance.komponen_gaji', compact('period', 'employees', 'totalEmployees', 'issuedSlips', 'draftPayrolls'));
    }

    public function salaryComponentDetail(Request $request, Employee $employee)
    {
        $period = $this->period($request);
        $employee->load(['department', 'jobClass']);
        $salaryComponent = SalaryComponent::where('employee_id', $employee->id)
            ->where('period', $period)
            ->first();
        $payroll = Payroll::with(['overtimes.overtimeRequest', 'deductions', 'histories.changedBy'])
            ->where('employee_id', $employee->id)
            ->where('period', $period)
            ->first();

        $latestPayrolls = Payroll::where('employee_id', $employee->id)
            ->latest('period')
            ->limit(4)
            ->get();

        return view('finance.komponen_gaji_detail', compact('period', 'employee', 'salaryComponent', 'payroll', 'latestPayrolls'));
    }

    public function tariffDeductions(Request $request)
    {
        $period = $this->period($request);
        $overtimeRate = OvertimeRate::with('jobClass')
            ->whereRaw('is_active is true')
            ->latest('effective_from')
            ->first();
        $deductionTypes = DeductionType::latest()->get();

        return view('finance.tarif_potongan', compact('period', 'overtimeRate', 'deductionTypes'));
    }

    public function attendanceRecap(Request $request)
    {
        $period = $this->period($request);
        $date = Carbon::createFromFormat('Y-m', $period);
        $startDate = $date->copy()->startOfMonth()->toDateString();
        $endDate = $date->copy()->endOfMonth()->toDateString();
        $search = $request->input('search');

        $query = Attendance::with(['employee.department']);

        if ($search) {
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('name', 'ilike', '%' . $search . '%');
            });
        } else {
            $query->whereBetween('attendance_date', [$startDate, $endDate]);
        }

        $attendances = $query->get();

        $rows = $attendances
            ->groupBy('employee_id')
            ->map(function ($items) {
                $employee = $items->first()->employee;

                return [
                    'employee' => $employee,
                    'present' => $items->whereIn('status', ['present', 'late'])->count(),
                    'late_count' => $items->where('status', 'late')->count(),
                    'late_minutes' => (int) $items->sum('late_minutes'),
                    'field_duty' => $items->where('status', 'field_duty')->count(),
                    'leave_like' => $items->whereIn('status', ['permission', 'leave', 'sick'])->count(),
                    'late_deduction' => (int) $items->sum('late_minutes') * 1000,
                ];
            })
            ->values();

        $stats = [
            'present' => (int) $rows->sum('present'),
            'late_count' => (int) $rows->sum('late_count'),
            'late_minutes' => (int) $rows->sum('late_minutes'),
            'field_duty' => (int) $rows->sum('field_duty'),
            'leave_like' => (int) $rows->sum('leave_like'),
            'late_deduction' => (int) $rows->sum('late_deduction'),
        ];

        return view('finance.rekap_kehadiran', compact('period', 'rows', 'stats'));
    }

    private function period(Request $request): string
    {
        return $request->input('period', now()->format('Y-m'));
    }

    private function payrollStats(string $period): array
    {
        return [
            'period' => $period,
            'total_base_salary' => (int) Payroll::where('period', $period)->sum('base_salary'),
            'total_allowance' => (int) Payroll::where('period', $period)->sum('fixed_allowance'),
            'total_overtime_pay' => (int) Payroll::where('period', $period)->sum('overtime_pay'),
            'total_deductions' => (int) Payroll::where('period', $period)->sum('total_deductions'),
            'total_take_home_pay' => (int) Payroll::where('period', $period)->sum('take_home_pay'),
            'payroll_count' => Payroll::where('period', $period)->count(),
            'final_count' => Payroll::where('period', $period)->where('status', 'final')->count(),
            'draft_count' => Payroll::where('period', $period)->where('status', 'draft')->count(),
            'overtime_detail_total' => (int) PayrollDeduction::whereHas('payroll', fn ($query) => $query->where('period', $period))->where('type', 'overtime')->sum('amount'),
        ];
    }
}
