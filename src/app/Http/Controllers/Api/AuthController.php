<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string'
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah'
            ], 401);
        }

        // Pastikan hanya admin yang boleh login API
        if (! $user->hasAnyRole(['Master Admin', 'Sentra Admin'])) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Anda bukan admin.'
            ], 403);
        }

        // Buat token
        $token = $user->createToken('api-token', ['*'])->plainTextToken;

        return response()->json([
            'success' => true,
            'token'   => $token,
            'type'    => 'Bearer',
            'user'    => $user
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil'
        ]);
    }
}
