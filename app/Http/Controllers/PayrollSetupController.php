<?php

namespace App\Http\Controllers;

use App\Models\DeductionType;
use App\Models\Employee;
use App\Models\EmployeeDeduction;
use App\Models\OvertimeRate;
use App\Models\SalaryComponent;
use Illuminate\Http\Request;

class PayrollSetupController extends Controller
{
    public function salaryComponents(Request $request)
    {
        return response()->json([
            'salary_components' => SalaryComponent::with('employee')->latest()->paginate($request->integer('per_page', 15)),
        ]);
    }

    public function storeSalaryComponent(Request $request)
    {
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'period' => ['required', 'date_format:Y-m'],
            'base_salary' => ['required', 'integer', 'min:0'],
            'fixed_allowance' => ['nullable', 'integer', 'min:0'],
            'bpjs_health_deduction' => ['nullable', 'integer', 'min:0'],
            'bpjs_employment_deduction' => ['nullable', 'integer', 'min:0'],
            'pph21_deduction' => ['nullable', 'integer', 'min:0'],
            'late_deduction' => ['nullable', 'integer', 'min:0'],
            'loan_deduction' => ['nullable', 'integer', 'min:0'],
            'other_deduction' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $employee = Employee::with('jobClass')->findOrFail($data['employee_id']);
        $minSalary = (int) ($employee->jobClass?->min_salary ?? 0);
        $maxSalary = (int) ($employee->jobClass?->max_salary ?? PHP_INT_MAX);

        if ($minSalary > 0 && ($data['base_salary'] < $minSalary || $data['base_salary'] > $maxSalary)) {
            return response()->json([
                'message' => 'Gaji pokok harus berada dalam rentang kelas jabatan: Rp'.number_format($minSalary, 0, ',', '.').' - Rp'.number_format($maxSalary, 0, ',', '.'),
            ], 422);
        }

        $component = SalaryComponent::updateOrCreate(
            ['employee_id' => $data['employee_id'], 'period' => $data['period']],
            $data
        );

        return response()->json(['salary_component' => $component]);
    }

    public function overtimeRates(Request $request)
    {
        return response()->json([
            'overtime_rates' => OvertimeRate::with('jobClass')->latest()->paginate($request->integer('per_page', 15)),
        ]);
    }

    public function storeOvertimeRate(Request $request)
    {
        $data = $request->validate([
            'job_class_id' => ['nullable', 'exists:job_classes,id'],
            'name' => ['required', 'string', 'max:255'],
            'calculation_type' => ['required', 'in:monthly_salary_divisor,fixed_hourly_rate'],
            'salary_divisor' => ['nullable', 'integer', 'min:1'],
            'multiplier' => ['nullable', 'numeric', 'min:0'],
            'fixed_hourly_rate' => ['nullable', 'integer', 'min:0'],
            'effective_from' => ['required', 'date'],
            'effective_until' => ['nullable', 'date', 'after_or_equal:effective_from'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $this->normalizeBoolean($data, 'is_active');
        $data['created_by'] = $request->user()->id;

        return response()->json(['overtime_rate' => OvertimeRate::create($data)], 201);
    }

    public function deductionTypes(Request $request)
    {
        return response()->json([
            'deduction_types' => DeductionType::latest()->paginate($request->integer('per_page', 15)),
        ]);
    }

    public function storeDeductionType(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:64', 'unique:deduction_types,code'],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:bpjs_health,bpjs_employment,pph21,late,loan,other'],
            'calculation_type' => ['required', 'in:fixed,percentage,manual'],
            'percentage' => ['nullable', 'numeric', 'min:0'],
            'fixed_amount' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $this->normalizeBoolean($data, 'is_active');
        $data['created_by'] = $request->user()->id;

        return response()->json(['deduction_type' => DeductionType::create($data)], 201);
    }

    public function employeeDeductions(Request $request)
    {
        return response()->json([
            'employee_deductions' => EmployeeDeduction::with(['employee', 'deductionType'])->latest()->paginate($request->integer('per_page', 15)),
        ]);
    }

    public function storeEmployeeDeduction(Request $request)
    {
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'deduction_type_id' => ['required', 'exists:deduction_types,id'],
            'period' => ['required', 'date_format:Y-m'],
            'amount' => ['required', 'integer', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);
        $data['created_by'] = $request->user()->id;

        $deduction = EmployeeDeduction::updateOrCreate(
            [
                'employee_id' => $data['employee_id'],
                'deduction_type_id' => $data['deduction_type_id'],
                'period' => $data['period'],
            ],
            $data
        );

        return response()->json(['employee_deduction' => $deduction]);
    }

    private function normalizeBoolean(array &$data, string $key): void
    {
        if (array_key_exists($key, $data)) {
            $data[$key] = filter_var($data[$key], FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false';
        }
    }
}
