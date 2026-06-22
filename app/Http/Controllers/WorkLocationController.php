<?php

namespace App\Http\Controllers;

use App\Models\WorkLocation;
use Illuminate\Http\Request;

class WorkLocationController extends Controller
{
    public function index()
    {
        return response()->json(['work_locations' => WorkLocation::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $this->normalizeBoolean($data, 'is_active');

        return response()->json(['work_location' => WorkLocation::create($data)], 201);
    }

    public function update(Request $request, WorkLocation $workLocation)
    {
        $data = $request->validate($this->rules($workLocation->id));
        $this->normalizeBoolean($data, 'is_active');
        $workLocation->update($data);

        return response()->json(['work_location' => $workLocation]);
    }

    public function destroy(WorkLocation $workLocation)
    {
        $workLocation->update(['is_active' => 'false']);

        return response()->json(['message' => 'Lokasi kerja dinonaktifkan.']);
    }

    private function rules(?int $id = null): array
    {
        return [
            'code' => ['required', 'string', 'max:32', 'unique:work_locations,code'.($id ? ','.$id : '')],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius_meters' => ['required', 'integer', 'min:1'],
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
