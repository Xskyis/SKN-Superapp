<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class HrdAttendanceCorrectionController extends Controller
{
    public function update(Request $request, Attendance $attendance, AuditLogService $audit)
    {
        $data = $request->validate([
            'status' => ['required', 'string', 'max:32'],
            'late_minutes' => ['nullable', 'integer', 'min:0'],
            'correction_note' => ['required', 'string'],
        ]);

        $before = $attendance->toArray();
        $attendance->update([
            'status' => $data['status'],
            'late_minutes' => $data['late_minutes'] ?? $attendance->late_minutes,
            'corrected_by' => $request->user()->id,
            'corrected_at' => now(),
            'correction_note' => $data['correction_note'],
        ]);

        $audit->record('attendance.corrected', $attendance, $before, $attendance->fresh()->toArray());

        if (! $request->expectsJson()) {
            return redirect()->route('hrd.attendances.page')->with('success', 'Absensi dikoreksi.');
        }

        return response()->json(['message' => 'Absensi dikoreksi.', 'attendance' => $attendance->fresh()]);
    }
}
