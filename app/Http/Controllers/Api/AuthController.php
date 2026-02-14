<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Login API
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $employee = Employee::where('email', $request->email)->first();

        if (!$employee || !Hash::check($request->password, $employee->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        if (!$employee->is_active) {
            return response()->json([
                'message' => 'Akun Anda tidak aktif. Hubungi admin.',
            ], 403);
        }

        // Hapus token lama
        $employee->tokens()->delete();

        // Buat token baru
        $token = $employee->createToken('mobile-app')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil',
            'token' => $token,
            'employee' => [
                'id' => $employee->id,
                'name' => $employee->name,
                'email' => $employee->email,
                'nip' => $employee->nip,
                'position' => $employee->position,
                'department' => $employee->department,
                'photo' => $employee->photo ? asset('storage/' . $employee->photo) : null,
            ],
        ]);
    }

    /**
     * Logout API
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil',
        ]);
    }

    /**
     * Get Profile
     */
    public function profile(Request $request)
    {
        $employee = $request->user();

        return response()->json([
            'employee' => [
                'id' => $employee->id,
                'name' => $employee->name,
                'email' => $employee->email,
                'nip' => $employee->nip,
                'position' => $employee->position,
                'department' => $employee->department,
                'phone' => $employee->phone,
                'photo' => $employee->photo ? asset('storage/' . $employee->photo) : null,
            ],
        ]);
    }
}
