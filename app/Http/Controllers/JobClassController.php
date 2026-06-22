<?php

namespace App\Http\Controllers;

use App\Models\JobClass;
use Illuminate\Http\Request;

class JobClassController extends Controller
{
    public function index()
    {
        return response()->json(['job_classes' => JobClass::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $this->normalizeBoolean($data, 'is_active');

        $jobClass = JobClass::create($data);

        if (! $request->expectsJson()) {
            return redirect()->route('hrd.job-classes.page')->with('success', 'Kelas jabatan dibuat.');
        }

        return response()->json(['job_class' => $jobClass], 201);
    }

    public function update(Request $request, JobClass $jobClass)
    {
        $data = $request->validate($this->rules($jobClass->id));
        $this->normalizeBoolean($data, 'is_active');
        $jobClass->update($data);

        if (! $request->expectsJson()) {
            return redirect()->route('hrd.job-classes.page')->with('success', 'Kelas jabatan diperbarui.');
        }

        return response()->json(['job_class' => $jobClass]);
    }

    public function destroy(JobClass $jobClass)
    {
        $jobClass->update(['is_active' => 'false']);

        if (! request()->expectsJson()) {
            return redirect()->route('hrd.job-classes.page')->with('success', 'Kelas jabatan dinonaktifkan.');
        }

        return response()->json(['message' => 'Kelas jabatan dinonaktifkan.']);
    }

    private function rules(?int $id = null): array
    {
        return [
            'code' => ['required', 'string', 'max:32', 'unique:job_classes,code'.($id ? ','.$id : '')],
            'name' => ['required', 'string', 'max:255'],
            'min_salary' => ['required', 'integer', 'min:0'],
            'max_salary' => ['required', 'integer', 'min:0'],
            'default_allowance' => ['nullable', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    private function normalizeBoolean(array &$data, string $key): void
    {
        if (array_key_exists($key, $data)) {
            $data[$key] = filter_var($data[$key], FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false';
        }
    }
}
