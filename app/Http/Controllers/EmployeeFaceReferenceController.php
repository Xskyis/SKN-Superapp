<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Services\AuditLogService;
use App\Services\FaceRecognitionService;
use App\Services\R2StorageService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class EmployeeFaceReferenceController extends Controller
{
    public function store(Request $request, Employee $employee, R2StorageService $storage, FaceRecognitionService $face, AuditLogService $audit)
    {
        $data = $request->validate([
            'photo' => ['required', 'image', 'max:5120'],
        ]);

        $path = $storage->putUploadedFile($data['photo'], 'employees/reference-faces/'.$employee->nik);
        $enroll = $face->enroll($data['photo']);
        $embedding = $enroll['embedding'] ?? $enroll['face_embedding'] ?? $enroll['data']['embedding'] ?? null;

        if (! is_array($embedding)) {
            throw ValidationException::withMessages([
                'photo' => 'AI tidak mengembalikan face embedding yang valid.',
            ]);
        }

        $before = $employee->only(['reference_face_photo_path', 'face_embedding', 'face_registered_at']);
        $employee->update([
            'reference_face_photo_path' => $path,
            'face_embedding' => $embedding,
            'face_registered_at' => now(),
        ]);

        $audit->record('employee.face_reference.enrolled', $employee, $before, [
            'reference_face_photo_path' => $path,
            'face_registered_at' => $employee->face_registered_at,
        ]);

        if (! $request->expectsJson()) {
            return redirect()->route('hrd.employees.index')->with('success', 'Foto referensi wajah tersimpan.');
        }

        return response()->json([
            'message' => 'Foto referensi wajah tersimpan.',
            'employee' => $employee->fresh(),
            'photo_url' => $storage->url($path),
            'ai' => collect($enroll)->except(['embedding', 'face_embedding'])->all(),
        ]);
    }
}
