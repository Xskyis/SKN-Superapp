<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        return response()->json([
            'users' => User::with(['roles', 'employee'])->latest()->paginate($request->integer('per_page', 15)),
        ]);
    }

    public function updateStatus(Request $request, User $user)
    {
        $data = $request->validate(['is_active' => ['required', 'boolean']]);
        $user->update($data);

        return response()->json(['message' => 'Status user diperbarui.', 'user' => $user->fresh()]);
    }
}
