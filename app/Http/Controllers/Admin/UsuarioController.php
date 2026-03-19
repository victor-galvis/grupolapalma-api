<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::with('roles')->get();
        return response()->json(['success' => true, 'data' => $usuarios, 'message' => 'Usuarios obtenidos', 'errors' => null]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => ['required', Rules\Password::defaults()],
            'phone' => 'nullable|string',
            'cedula' => 'nullable|string',
            'role' => 'required|in:admin,cliente',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'cedula' => $request->cedula,
            'active' => true,
        ]);

        $user->assignRole($request->role);

        return response()->json(['success' => true, 'data' => $user->load('roles'), 'message' => 'Usuario creado', 'errors' => null], 201);
    }

    public function show($id)
    {
        $user = User::with('roles')->findOrFail($id);
        return response()->json(['success' => true, 'data' => $user, 'message' => 'Usuario obtenido', 'errors' => null]);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $id,
            'phone' => 'nullable|string',
            'cedula' => 'nullable|string',
            'active' => 'sometimes|boolean',
            'role' => 'sometimes|in:admin,cliente',
        ]);

        $user->update($request->only(['name', 'email', 'phone', 'cedula', 'active']));

        if ($request->has('role')) {
            $user->syncRoles([$request->role]);
        }

        return response()->json(['success' => true, 'data' => $user->load('roles'), 'message' => 'Usuario actualizado', 'errors' => null]);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return response()->json(['success' => true, 'data' => null, 'message' => 'Usuario eliminado', 'errors' => null]);
    }
}
