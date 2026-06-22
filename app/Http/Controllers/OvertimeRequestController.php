<?php

namespace App\Http\Controllers;

use App\Models\OvertimeRequest;
use App\Services\AuditLogService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class OvertimeRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = OvertimeRequest::with(['employee.department', 'verifier', 'histories'])->latest();

        if ($request->user()->hasRole('pegawai')) {
            $query->where('employee_id', $request->user()->employee?->id);
        }

        return response()->json(['overtime_requests' => $query->paginate($request->integer('per_page', 15))]);
    }

    public function store(Request $request, AuditLogService $audit)
    {
        $employee = $request->user()->employee;
        abort_if(! $employee, 404, 'Profil pegawai tidak ditemukan.');

        $data = $request->validate([
            'overtime_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'reason' => ['nullable', 'string'],
        ]);

        $start = Carbon::parse($data['overtime_date'].' '.$data['start_time']);
        $end = Carbon::parse($data['overtime_date'].' '.$data['end_time']);
        if ($end->lessThanOrEqualTo($start)) {
            $end->addDay();
        }

        $overtime = OvertimeRequest::create([
            'employee_id' => $employee->id,
            'overtime_date' => $data['overtime_date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'hours' => round($start->diffInMinutes($end) / 60, 2),
            'reason' => $data['reason'] ?? null,
            'status' => 'pending',
        ]);

        $audit->record('overtime_request.submitted', $overtime, null, $overtime->toArray());

        return response()->json(['message' => 'Pengajuan lembur terkirim.', 'overtime_request' => $overtime], 201);
    }
}
