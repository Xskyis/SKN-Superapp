<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        return response()->json(['departments' => Department::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:32', 'unique:departments,code'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return response()->json(['department' => Department::create($data)], 201);
    }

    public function update(Request $request, Department $department)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:32', 'unique:departments,code,'.$department->id],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $department->update($data);

        return response()->json(['department' => $department]);
    }

    public function destroy(Department $department)
    {
        $department->update(['is_active' => false]);

        return response()->json(['message' => 'Departemen dinonaktifkan.']);
    }
}
