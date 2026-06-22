<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\DeductionType;
use App\Models\Employee;
use App\Models\EmployeeDeduction;
use App\Models\OvertimeRequest;
use App\Models\Payroll;
use App\Models\PayrollDeduction;
use App\Models\PayrollOvertime;
use App\Models\PayrollPeriod;
use App\Models\PayrollStatusHistory;
use App\Models\SalaryComponent;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PayrollService
{
    public function generateForPeriod(PayrollPeriod $period, ?int $employeeId = null): int
    {
        return DB::transaction(function () use ($period, $employeeId) {
            $query = Employee::query()->with('jobClass')->where('status', 'active');

            if ($employeeId) {
                $query->whereKey($employeeId);
            }

            $count = 0;

            foreach ($query->get() as $employee) {
                $this->generateForEmployee($period, $employee);
                $count++;
            }

            $period->update([
                'status' => 'processed',
                'processed_at' => now(),
            ]);

            return $count;
        });
    }

    public function generateForEmployee(PayrollPeriod $period, Employee $employee): Payroll
    {
        $periodKey = sprintf('%04d-%02d', $period->year, $period->month);
        $salaryComponent = SalaryComponent::where('employee_id', $employee->id)
            ->where('period', $periodKey)
            ->first();

        $baseSalary = (int) ($salaryComponent?->base_salary ?? $employee->jobClass?->min_salary ?? 0);
        $allowance = (int) ($salaryComponent?->fixed_allowance ?? $employee->jobClass?->default_allowance ?? 0);

        $approvedOvertimes = OvertimeRequest::query()
            ->where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->whereBetween('overtime_date', [$period->start_date, $period->end_date])
            ->get();

        $approvedHours = (float) $approvedOvertimes->sum('hours');
        $ratePerHour = $baseSalary > 0 ? (int) round(($baseSalary / 173) * 1.5) : 0;
        $overtimePay = (int) round($approvedHours * $ratePerHour);
        $lateMinutes = (int) Attendance::where('employee_id', $employee->id)
            ->whereBetween('attendance_date', [$period->start_date, $period->end_date])
            ->sum('late_minutes');

        $lateDeduction = (int) (($salaryComponent?->late_deduction ?? 0) > 0 ? $salaryComponent->late_deduction : ($lateMinutes * 1000));
        $manualDeductions = (int) EmployeeDeduction::where('employee_id', $employee->id)
            ->where('period', $periodKey)
            ->sum('amount');
        $bpjsHealth = (int) (($salaryComponent?->bpjs_health_deduction ?? 0) > 0 ? $salaryComponent->bpjs_health_deduction : $this->bpjsHealthEmployeeDeduction($baseSalary + $allowance));
        $bpjsEmployment = (int) (($salaryComponent?->bpjs_employment_deduction ?? 0) > 0 ? $salaryComponent->bpjs_employment_deduction : $this->bpjsEmploymentEmployeeDeduction($baseSalary + $allowance));
        $pph21 = (int) (($salaryComponent?->pph21_deduction ?? 0) > 0 ? $salaryComponent->pph21_deduction : $this->monthlyPph21Deduction($baseSalary + $allowance + $overtimePay));
        $manualDeductions += (int) ($salaryComponent?->loan_deduction ?? 0)
            + (int) ($salaryComponent?->other_deduction ?? 0);
        $totalDeductions = $bpjsHealth + $bpjsEmployment + $pph21 + $lateDeduction + $manualDeductions;
        $grossSalary = $baseSalary + $allowance + $overtimePay;

        $payroll = Payroll::updateOrCreate(
            ['employee_id' => $employee->id, 'period' => $periodKey],
            [
                'payroll_period_id' => $period->id,
                'base_salary' => $baseSalary,
                'fixed_allowance' => $allowance,
                'approved_overtime_hours' => $approvedHours,
                'overtime_pay' => $overtimePay,
                'gross_salary' => $grossSalary,
                'total_deductions' => $totalDeductions,
                'take_home_pay' => max(0, $grossSalary - $totalDeductions),
                'status' => 'draft',
                'generated_at' => now(),
                'calculation_snapshot' => [
                    'formula' => 'take_home_pay = base_salary + fixed_allowance + overtime_pay - total_deductions',
                    'late_minutes' => $lateMinutes,
                    'approved_overtime_only' => true,
                    'salary_source' => $salaryComponent ? 'salary_components' : 'job_class_default',
                    'statutory_rules' => [
                        'bpjs_health_employee' => '1% x min(upah, 12.000.000)',
                        'bpjs_employment_employee' => 'JHT 2% + JP 1%',
                        'pph21' => 'Simplified annual Pasal 17 UU HPP with PTKP TK/0',
                    ],
                ],
            ]
        );

        PayrollOvertime::where('payroll_id', $payroll->id)->delete();
        foreach ($approvedOvertimes as $overtime) {
            PayrollOvertime::create([
                'payroll_id' => $payroll->id,
                'overtime_request_id' => $overtime->id,
                'overtime_date' => $overtime->overtime_date,
                'total_hours' => $overtime->hours,
                'rate_per_hour' => $ratePerHour,
                'amount' => (int) round(((float) $overtime->hours) * $ratePerHour),
            ]);
        }

        $this->replaceDeductions($payroll, compact('bpjsHealth', 'bpjsEmployment', 'pph21', 'lateDeduction', 'manualDeductions'));

        PayrollStatusHistory::create([
            'payroll_id' => $payroll->id,
            'old_status' => null,
            'new_status' => 'draft',
            'changed_by' => auth()->id(),
            'note' => 'Payroll digenerate dari data database.',
            'created_at' => now(),
        ]);

        return $payroll;
    }

    public function finalize(Payroll $payroll, int $userId): Payroll
    {
        $oldStatus = $payroll->status;
        $payroll->update([
            'status' => 'final',
            'finalized_by' => $userId,
            'finalized_at' => now(),
            'slip_path' => $payroll->slip_path ?: 'payroll-slips/'.$payroll->period.'/'.$payroll->employee_id.'.pdf',
        ]);

        PayrollStatusHistory::create([
            'payroll_id' => $payroll->id,
            'old_status' => $oldStatus,
            'new_status' => 'final',
            'changed_by' => $userId,
            'note' => 'Payroll difinalisasi.',
            'created_at' => now(),
        ]);

        return $payroll->refresh();
    }

    public function currentOrCreatePeriod(?string $period = null): PayrollPeriod
    {
        $date = $period ? Carbon::createFromFormat('Y-m', $period)->startOfMonth() : now()->startOfMonth();

        return PayrollPeriod::firstOrCreate(
            ['month' => (int) $date->month, 'year' => (int) $date->year],
            [
                'name' => 'Payroll '.$date->translatedFormat('F Y'),
                'start_date' => $date->copy()->startOfMonth()->toDateString(),
                'end_date' => $date->copy()->endOfMonth()->toDateString(),
                'status' => 'draft',
                'created_by' => auth()->id(),
            ]
        );
    }

    private function replaceDeductions(Payroll $payroll, array $items): void
    {
        PayrollDeduction::where('payroll_id', $payroll->id)->delete();

        $map = [
            'bpjsHealth' => ['bpjs_health', 'BPJS Kesehatan'],
            'bpjsEmployment' => ['bpjs_employment', 'BPJS Ketenagakerjaan'],
            'pph21' => ['pph21', 'PPh 21'],
            'lateDeduction' => ['late', 'Keterlambatan'],
            'manualDeductions' => ['other', 'Potongan Pegawai'],
        ];

        foreach ($items as $key => $amount) {
            if ($amount <= 0) {
                continue;
            }

            [$type, $name] = $map[$key];
            PayrollDeduction::create([
                'payroll_id' => $payroll->id,
                'deduction_type_id' => DeductionType::where('category', $type)->value('id'),
                'type' => $type,
                'name' => $name,
                'amount' => $amount,
                'description' => 'Potongan otomatis payroll.',
            ]);
        }
    }

    private function bpjsHealthEmployeeDeduction(int $monthlyWage): int
    {
        return (int) round(min($monthlyWage, 12_000_000) * 0.01);
    }

    private function bpjsEmploymentEmployeeDeduction(int $monthlyWage): int
    {
        $jhtEmployee = $monthlyWage * 0.02;
        $jpEmployee = $monthlyWage * 0.01;

        return (int) round($jhtEmployee + $jpEmployee);
    }

    private function monthlyPph21Deduction(int $monthlyGross): int
    {
        $annualGross = $monthlyGross * 12;
        $jobExpense = min((int) round($annualGross * 0.05), 6_000_000);
        $ptkpTk0 = 54_000_000;
        $taxableIncome = max(0, $annualGross - $jobExpense - $ptkpTk0);
        $annualTax = $this->progressiveAnnualTax($taxableIncome);

        return (int) round($annualTax / 12);
    }

    private function progressiveAnnualTax(int $taxableIncome): int
    {
        $brackets = [
            [60_000_000, 0.05],
            [250_000_000, 0.15],
            [500_000_000, 0.25],
            [5_000_000_000, 0.30],
            [PHP_INT_MAX, 0.35],
        ];

        $remaining = $taxableIncome;
        $previousLimit = 0;
        $tax = 0;

        foreach ($brackets as [$limit, $rate]) {
            if ($remaining <= 0) {
                break;
            }

            $taxableAtBracket = min($remaining, $limit - $previousLimit);
            $tax += $taxableAtBracket * $rate;
            $remaining -= $taxableAtBracket;
            $previousLimit = $limit;
        }

        return (int) round($tax);
    }
}
