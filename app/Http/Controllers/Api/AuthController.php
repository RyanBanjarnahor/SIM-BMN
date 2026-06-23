<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * API REGISTRASI AKUN BARU
     */
    public function register(Request $request)
    {
        // 1. Validasi inputan
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()], 422);
        }

        // 2. Buat User baru di database
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'admin' // Default role
        ]);

        // 3. Buatkan Tiket/Token Akses
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Registrasi Berhasil!',
            'data'    => $user,
            'token'   => $token
        ], 201);
    }

    /**
     * API LOGIN AKUN
     */
    public function login(Request $request)
    {
        // 1. Cek apakah email terdaftar
        $user = User::where('email', $request->email)->first();

        // 2. Cek kecocokan password
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau Password salah!'
            ], 401);
        }

        // 3. Jika cocok, buatkan Tiket/Token Akses baru
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login Berhasil!',
            'data'    => $user,
            'token'   => $token
        ], 200);
    }

    /**
     * API LOGOUT (Hapus Token)
     */
    public function logout(Request $request)
    {
        // Hapus tiket/token yang sedang dipakai
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout Berhasil, Token dihapus!'
        ], 200);
    }
}

