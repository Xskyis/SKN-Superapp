<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function payrollCsv(Request $request)
    {
        $period = $request->input('period', now()->format('Y-m'));
        $rows = Payroll::with('employee')->where('period', $period)->get();
        $csv = "NIK,Nama,Periode,Gaji Pokok,Honor Lembur,Potongan,Take Home Pay,Status\n";

        foreach ($rows as $payroll) {
            $csv .= implode(',', [
                $payroll->employee?->nik,
                '"'.str_replace('"', '""', $payroll->employee?->name).'"',
                $payroll->period,
                $payroll->base_salary,
                $payroll->overtime_pay,
                $payroll->total_deductions,
                $payroll->take_home_pay,
                $payroll->status,
            ])."\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="payroll-'.$period.'.csv"',
        ]);
    }
}
