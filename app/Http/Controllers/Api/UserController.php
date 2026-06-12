<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return response()->json(User::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|string|in:Super Admin,Operations Manager,Operator',
        ]);

        $data['password'] = \Illuminate\Support\Facades\Hash::make($data['password']);

        $user = User::create($data);
        return response()->json($user, 201);
    }

    public function show(string $id)
    {
        return response()->json(User::findOrFail($id));
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        $data = $request->validate([
            'name' => 'string|max:255',
            'email' => 'string|email|max:255|unique:users,email,'.$id,
            'password' => 'nullable|string|min:8',
            'role' => 'string|in:Super Admin,Operations Manager,Operator',
        ]);

        if ($user->isSuperAdmin()
            && isset($data['role'])
            && $data['role'] !== User::ROLE_SUPER_ADMIN
            && $this->isLastSuperAdmin($user)) {
            return response()->json([
                'message' => 'At least one Super Admin account must remain active.',
            ], 422);
        }

        if (isset($data['password'])) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);
        return response()->json($user);
    }

    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        if ((int) $id === auth()->id()) {
            return response()->json(['message' => 'You cannot delete yourself.'], 422);
        }

        if ($user->isSuperAdmin() && $this->isLastSuperAdmin($user)) {
            return response()->json([
                'message' => 'At least one Super Admin account must remain active.',
            ], 422);
        }

        $user->delete();
        return response()->json(null, 204);
    }

    private function isLastSuperAdmin(User $user): bool
    {
        return User::where('role', User::ROLE_SUPER_ADMIN)
            ->whereKeyNot($user->id)
            ->doesntExist();
    }
}
