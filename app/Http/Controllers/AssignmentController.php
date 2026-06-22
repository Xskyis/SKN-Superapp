<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        return response()->json([
            'assignments' => Assignment::with(['employee', 'department', 'creator'])->latest()->paginate($request->integer('per_page', 15)),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['created_by'] = $request->user()->id;

        $assignment = Assignment::create($data);

        if (! $request->expectsJson()) {
            return redirect()->route('hrd.assignments.page')->with('success', 'Penugasan dibuat.');
        }

        return response()->json(['assignment' => $assignment], 201);
    }

    public function update(Request $request, Assignment $assignment)
    {
        $assignment->update($request->validate($this->rules()));

        if (! $request->expectsJson()) {
            return redirect()->route('hrd.assignments.page')->with('success', 'Penugasan diperbarui.');
        }

        return response()->json(['assignment' => $assignment]);
    }

    public function destroy(Assignment $assignment)
    {
        $assignment->update(['status' => 'cancelled']);

        if (! request()->expectsJson()) {
            return redirect()->route('hrd.assignments.page')->with('success', 'Penugasan dibatalkan.');
        }

        return response()->json(['message' => 'Penugasan dibatalkan.']);
    }

    private function rules(): array
    {
        return [
            'employee_id' => ['nullable', 'exists:employees,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['nullable', 'in:general,field_duty'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'radius_meters' => ['nullable', 'integer', 'min:1'],
            'status' => ['nullable', 'in:draft,published,completed,cancelled'],
        ];
    }
}
