<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\PayrollDeduction;
use App\Models\PayrollOvertime;
use Illuminate\Http\Request;

class FinanceDashboardController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->input('period', now()->format('Y-m'));

        $stats = [
            'period' => $period,
            'total_base_salary' => (int) Payroll::where('period', $period)->sum('base_salary'),
            'total_allowance' => (int) Payroll::where('period', $period)->sum('fixed_allowance'),
            'total_overtime_pay' => (int) Payroll::where('period', $period)->sum('overtime_pay'),
            'total_deductions' => (int) Payroll::where('period', $period)->sum('total_deductions'),
            'total_take_home_pay' => (int) Payroll::where('period', $period)->sum('take_home_pay'),
            'payroll_count' => Payroll::where('period', $period)->count(),
            'final_count' => Payroll::where('period', $period)->where('status', 'final')->count(),
            'overtime_detail_total' => (int) PayrollOvertime::whereHas('payroll', fn ($query) => $query->where('period', $period))->sum('amount'),
            'deduction_detail_total' => (int) PayrollDeduction::whereHas('payroll', fn ($query) => $query->where('period', $period))->sum('amount'),
        ];

        if ($request->expectsJson()) {
            return response()->json(compact('stats'));
        }

        return view('finance.dashboard', compact('stats'));
    }
}
