<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\LeaveRequestStatusHistory;
use App\Models\OvertimeRequest;
use App\Models\OvertimeRequestStatusHistory;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class HrdVerificationController extends Controller
{
    public function approveLeave(Request $request, LeaveRequest $leaveRequest, AuditLogService $audit)
    {
        return $this->updateLeave($request, $leaveRequest, 'approved', $audit);
    }

    public function rejectLeave(Request $request, LeaveRequest $leaveRequest, AuditLogService $audit)
    {
        return $this->updateLeave($request, $leaveRequest, 'rejected', $audit);
    }

    public function approveOvertime(Request $request, OvertimeRequest $overtimeRequest, AuditLogService $audit)
    {
        return $this->updateOvertime($request, $overtimeRequest, 'approved', $audit);
    }

    public function rejectOvertime(Request $request, OvertimeRequest $overtimeRequest, AuditLogService $audit)
    {
        return $this->updateOvertime($request, $overtimeRequest, 'rejected', $audit);
    }

    private function updateLeave(Request $request, LeaveRequest $leaveRequest, string $status, AuditLogService $audit)
    {
        $data = $request->validate(['note' => ['nullable', 'string']]);
        $before = $leaveRequest->toArray();
        $oldStatus = $leaveRequest->status;

        $leaveRequest->update([
            'status' => $status,
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
            'verification_note' => $data['note'] ?? null,
        ]);

        LeaveRequestStatusHistory::create([
            'leave_request_id' => $leaveRequest->id,
            'old_status' => $oldStatus,
            'new_status' => $status,
            'changed_by' => $request->user()->id,
            'note' => $data['note'] ?? null,
            'created_at' => now(),
        ]);

        $audit->record('leave_request.'.$status, $leaveRequest, $before, $leaveRequest->fresh()->toArray());

        $typeNames = ['permission' => 'Izin', 'leave' => 'Cuti', 'sick' => 'Sakit'];
        $typeName = $typeNames[$leaveRequest->type] ?? 'Pengajuan';
        $statusText = $status === 'approved' ? 'Disetujui' : 'Ditolak';
        
        if ($leaveRequest->employee?->user_id) {
            \App\Models\Notification::create([
                'user_id' => $leaveRequest->employee->user_id,
                'title' => 'Pengajuan ' . $typeName . ' ' . $statusText,
                'message' => 'Pengajuan ' . strtolower($typeName) . ' Anda telah ' . strtolower($statusText) . ' oleh HRD.',
                'type' => 'leave_status',
            ]);
        }

        if (! $request->expectsJson()) {
            return redirect()->route('hrd.verifications.page')->with('success', 'Pengajuan '.$status.'.');
        }

        return response()->json(['message' => 'Pengajuan '.$status.'.', 'leave_request' => $leaveRequest->fresh()]);
    }

    private function updateOvertime(Request $request, OvertimeRequest $overtimeRequest, string $status, AuditLogService $audit)
    {
        $data = $request->validate(['note' => ['nullable', 'string']]);
        $before = $overtimeRequest->toArray();
        $oldStatus = $overtimeRequest->status;

        $overtimeRequest->update([
            'status' => $status,
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
            'verification_note' => $data['note'] ?? null,
        ]);

        OvertimeRequestStatusHistory::create([
            'overtime_request_id' => $overtimeRequest->id,
            'old_status' => $oldStatus,
            'new_status' => $status,
            'changed_by' => $request->user()->id,
            'note' => $data['note'] ?? null,
            'created_at' => now(),
        ]);

        $audit->record('overtime_request.'.$status, $overtimeRequest, $before, $overtimeRequest->fresh()->toArray());

        $statusText = $status === 'approved' ? 'Disetujui' : 'Ditolak';
        
        if ($overtimeRequest->employee?->user_id) {
            \App\Models\Notification::create([
                'user_id' => $overtimeRequest->employee->user_id,
                'title' => 'Pengajuan Lembur ' . $statusText,
                'message' => 'Pengajuan lembur Anda telah ' . strtolower($statusText) . ' oleh HRD.',
                'type' => 'overtime_status',
            ]);
        }

        if (! $request->expectsJson()) {
            return redirect()->route('hrd.verifications.page')->with('success', 'Lembur '.$status.'.');
        }

        return response()->json(['message' => 'Lembur '.$status.'.', 'overtime_request' => $overtimeRequest->fresh()]);
    }
}
