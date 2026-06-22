<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\JobClass;
use App\Models\User;
use App\Models\WorkLocation;
use App\Services\AuditLogService;
use App\Services\FaceRecognitionService;
use App\Services\R2StorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $employees = Employee::with(['user.roles', 'department', 'jobClass', 'workLocation'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->input('search');
                $query->where(fn ($inner) => $inner
                    ->where('name', 'ilike', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%"));
            })
            ->when($request->filled('department_id'), fn ($query) => $query->where('department_id', $request->integer('department_id')))
            ->latest('id')
            ->paginate($request->integer('per_page', 15));

        $masters = [
            'departments' => Department::where('is_active', 'true')->orderBy('name')->get(),
            'job_classes' => JobClass::where('is_active', 'true')->orderBy('name')->get(),
            'work_locations' => WorkLocation::where('is_active', 'true')->orderBy('name')->get(),
        ];

        if ($request->expectsJson()) {
            return response()->json(['employees' => $employees, 'masters' => $masters]);
        }

        return view('hrd.pegawai', compact('employees', 'masters'));
    }

    public function store(Request $request, AuditLogService $audit, R2StorageService $storage, FaceRecognitionService $face)
    {
        $data = $request->validate($this->rules());

        $employee = DB::transaction(function () use ($data, $audit, $storage, $face) {
            $user = null;
            if (! empty($data['create_user'])) {
                $user = User::create([
                    'name' => $data['name'],
                    'email' => $data['login_email'] ?? $data['email'],
                    'password' => Hash::make($data['password'] ?? 'password'),
                    'is_active' => 'true',
                ]);
                $user->assignRole('pegawai');
            }

            $employee = Employee::create([
                'user_id' => $user?->id,
                'department_id' => $data['department_id'],
                'job_class_id' => $data['job_class_id'],
                'work_location_id' => $data['work_location_id'],
                'nik' => $data['nik'],
                'name' => $data['name'],
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'] ?? null,
                'employment_type' => $data['employment_type'] ?? 'office',
                'status' => $data['status'] ?? 'active',
            ]);

            $audit->record('employee.created', $employee, null, $employee->toArray());

            if (! empty($data['face_photo'])) {
                $path = $storage->putUploadedFile($data['face_photo'], 'employees/reference-faces/'.$employee->nik);
                $enroll = $face->enroll($data['face_photo']);
                $embedding = $enroll['embedding'] ?? $enroll['face_embedding'] ?? $enroll['data']['embedding'] ?? null;

                if (! is_array($embedding)) {
                    throw ValidationException::withMessages([
                        'face_photo' => 'AI tidak mengembalikan face embedding yang valid.',
                    ]);
                }

                $employee->update([
                    'reference_face_photo_path' => $path,
                    'face_embedding' => $embedding,
                    'face_registered_at' => now(),
                ]);

                $audit->record('employee.face_reference.enrolled', $employee, null, [
                    'reference_face_photo_path' => $path,
                    'face_registered_at' => $employee->face_registered_at,
                ]);
            }

            return $employee;
        });

        if (! $request->expectsJson()) {
            return redirect()->route('hrd.employees.index')->with('success', 'Pegawai dibuat.');
        }

        return response()->json(['message' => 'Pegawai dibuat.', 'employee' => $employee->load(['department', 'jobClass', 'workLocation'])], 201);
    }

    public function show(Employee $employee)
    {
        return response()->json(['employee' => $employee->load(['user.roles', 'department', 'jobClass', 'workLocation'])]);
    }

    public function update(Request $request, Employee $employee, AuditLogService $audit, R2StorageService $storage, FaceRecognitionService $face)
    {
        $data = $request->validate($this->rules($employee->id));
        $before = $employee->toArray();
        $employee->update(collect($data)->only([
            'department_id', 'job_class_id', 'work_location_id', 'nik', 'name', 'email', 'phone', 'employment_type', 'status',
        ])->toArray());

        if ($employee->user_id) {
            $userData = ['name' => $data['name']];
            if (!empty($data['email'])) {
                $userData['email'] = $data['email'];
            }
            $employee->user->update($userData);
        }

        if (! empty($data['face_photo'])) {
            $path = $storage->putUploadedFile($data['face_photo'], 'employees/reference-faces/'.$employee->nik);
            $enroll = $face->enroll($data['face_photo']);
            $embedding = $enroll['embedding'] ?? $enroll['face_embedding'] ?? $enroll['data']['embedding'] ?? null;

            if (! is_array($embedding)) {
                throw ValidationException::withMessages([
                    'face_photo' => 'AI tidak mengembalikan face embedding yang valid.',
                ]);
            }

            $employee->update([
                'reference_face_photo_path' => $path,
                'face_embedding' => $embedding,
                'face_registered_at' => now(),
            ]);

            $audit->record('employee.face_reference.enrolled', $employee, null, [
                'reference_face_photo_path' => $path,
                'face_registered_at' => $employee->face_registered_at,
            ]);
        }

        $audit->record('employee.updated', $employee, $before, $employee->fresh()->toArray());

        if (! $request->expectsJson()) {
            return redirect()->route('hrd.employees.index')->with('success', 'Pegawai diperbarui.');
        }

        return response()->json(['message' => 'Pegawai diperbarui.', 'employee' => $employee->load(['department', 'jobClass', 'workLocation'])]);
    }

    public function destroy(Employee $employee, AuditLogService $audit)
    {
        $before = $employee->toArray();
        $employee->update(['status' => 'inactive']);
        $employee->delete();
        $audit->record('employee.deleted', $employee, $before, ['deleted' => true]);

        if (! request()->expectsJson()) {
            return redirect()->route('hrd.employees.index')->with('success', 'Pegawai dinonaktifkan.');
        }

        return response()->json(['message' => 'Pegawai dinonaktifkan.']);
    }

    private function rules(?int $employeeId = null): array
    {
        $userId = $employeeId ? Employee::find($employeeId)?->user_id : null;
        $userEmailRule = $userId ? 'unique:users,email,'.$userId : 'unique:users,email';

        return [
            'department_id' => ['required', 'exists:departments,id'],
            'job_class_id' => ['required', 'exists:job_classes,id'],
            'work_location_id' => ['required', 'exists:work_locations,id'],
            'nik' => ['required', 'string', 'max:32', 'unique:employees,nik'.($employeeId ? ','.$employeeId : '')],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'unique:employees,email'.($employeeId ? ','.$employeeId : ''), $userEmailRule],
            'phone' => ['nullable', 'string', 'max:32'],
            'employment_type' => ['nullable', 'in:production_shift,office'],
            'status' => ['nullable', 'in:active,inactive,suspended'],
            'create_user' => ['nullable', 'boolean'],
            'login_email' => ['nullable', 'required_if:create_user,1', 'email', 'unique:users,email'],
            'password' => ['nullable', 'required_if:create_user,1', 'string', 'min:6'],
            'face_photo' => ['nullable', 'image', 'max:5120'],
        ];
    }
}
