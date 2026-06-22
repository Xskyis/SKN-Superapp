<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Services\AuditLogService;
use App\Services\R2StorageService;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = LeaveRequest::with(['employee.department', 'verifier', 'histories'])
            ->latest();

        if ($request->user()->hasRole('pegawai')) {
            $query->where('employee_id', $request->user()->employee?->id);
        }

        return response()->json(['leave_requests' => $query->paginate($request->integer('per_page', 15))]);
    }

    public function store(Request $request, R2StorageService $storage, AuditLogService $audit)
    {
        $employee = $request->user()->employee;
        abort_if(! $employee, 404, 'Profil pegawai tidak ditemukan.');

        $data = $request->validate([
            'type' => ['required', 'in:permission,leave,sick'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string'],
            'attachment' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ]);

        $attachmentPath = isset($data['attachment'])
            ? $storage->putUploadedFile($data['attachment'], 'leave-attachments/'.$employee->nik)
            : null;

        $leaveRequest = LeaveRequest::create([
            'employee_id' => $employee->id,
            'type' => $data['type'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'reason' => $data['reason'],
            'attachment_path' => $attachmentPath,
            'status' => 'pending',
        ]);

        $audit->record('leave_request.submitted', $leaveRequest, null, $leaveRequest->toArray());

        $typeNames = ['permission' => 'Izin', 'leave' => 'Cuti', 'sick' => 'Sakit'];
        $typeName = $typeNames[$data['type']] ?? 'Pengajuan';

        $hrdUsers = \App\Models\User::role('hrd')->get();
        foreach ($hrdUsers as $hrd) {
            \App\Models\Notification::create([
                'user_id' => $hrd->id,
                'title' => 'Pengajuan ' . $typeName . ' Baru',
                'message' => $employee->name . ' telah mengajukan ' . strtolower($typeName) . ' mulai tanggal ' . $data['start_date'] . '.',
                'type' => 'leave_request',
            ]);
        }

        return response()->json(['message' => 'Pengajuan terkirim.', 'leave_request' => $leaveRequest], 201);
    }
}
