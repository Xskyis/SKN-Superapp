<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\PayrollPeriod;
use App\Services\AuditLogService;
use App\Services\PayrollService;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->input('period', now()->format('Y-m'));

        return response()->json([
            'payrolls' => Payroll::with(['employee.department', 'period', 'overtimes', 'deductions'])
                ->where('period', $period)
                ->latest('id')
                ->paginate($request->integer('per_page', 15)),
        ]);
    }

    public function show(Payroll $payroll)
    {
        return response()->json(['payroll' => $payroll->load(['employee', 'period', 'overtimes.overtimeRequest', 'deductions', 'histories'])]);
    }

    public function periods()
    {
        return response()->json(['payroll_periods' => PayrollPeriod::latest('year')->latest('month')->get()]);
    }

    public function generate(Request $request, PayrollService $payrollService, AuditLogService $audit)
    {
        $data = $request->validate([
            'period' => ['nullable', 'date_format:Y-m'],
            'employee_id' => ['nullable', 'exists:employees,id'],
        ]);

        $period = $payrollService->currentOrCreatePeriod($data['period'] ?? null);
        $count = $payrollService->generateForPeriod($period, $data['employee_id'] ?? null);
        $audit->record('payroll.generated', $period, null, ['period' => $period->only(['month', 'year']), 'count' => $count]);

        return response()->json(['message' => 'Payroll digenerate.', 'period' => $period->fresh(), 'count' => $count]);
    }

    public function finalize(Request $request, Payroll $payroll, PayrollService $payrollService, AuditLogService $audit)
    {
        $before = $payroll->toArray();
        $payroll = $payrollService->finalize($payroll, $request->user()->id);
        $audit->record('payroll.finalized', $payroll, $before, $payroll->toArray());

        return response()->json(['message' => 'Payroll difinalisasi.', 'payroll' => $payroll]);
    }

    public function downloadSlipPdf(Payroll $payroll)
    {
        $user = auth()->user();
        if ($user->hasRole('pegawai')) {
            $payroll->load('employee');
            if ($payroll->employee?->user_id !== $user->id) {
                abort(403, 'Anda tidak memiliki akses ke slip gaji ini.');
            }
        }

        if ($payroll->status !== 'final') {
            abort(400, 'Slip gaji belum difinalisasi.');
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.slip_gaji', [
            'payroll' => $payroll->load(['employee.department', 'employee.jobClass', 'overtimes', 'deductions']),
        ]);

        return $pdf->download('slip-gaji-' . $payroll->period . '-' . ($payroll->employee?->nik ?? $payroll->id) . '.pdf');
    }
}
