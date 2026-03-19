<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'data' => null,
                'message' => 'Credenciales incorrectas',
                'errors' => ['email' => ['Las credenciales no coinciden con nuestros registros.']],
            ], 401);
        }

        if (!$user->active) {
            return response()->json([
                'success' => false,
                'data' => null,
                'message' => 'Usuario inactivo',
                'errors' => null,
            ], 403);
        }

        $token = $user->createToken('auth_token')->plainTextToken;
        $role = $user->getRoleNames()->first();

        return response()->json([
            'success' => true,
            'data' => [
                'token' => $token,
                'user' => $user,
                'role' => $role,
            ],
            'message' => 'Login exitoso',
            'errors' => null,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'data' => null,
            'message' => 'Sesión cerrada exitosamente',
            'errors' => null,
        ]);
    }

    public function me(Request $request)
    {
        $user = $request->user();
        $role = $user->getRoleNames()->first();

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $user,
                'role' => $role,
            ],
            'message' => 'Usuario autenticado',
            'errors' => null,
        ]);
    }
}
