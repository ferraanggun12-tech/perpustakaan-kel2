<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $pengguna = Pengguna::where('email', $data['email'])->first();

        if (!$pengguna || !Hash::check($data['password'], $pengguna->kata_sandi)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password tidak sesuai.',
            ], 401);
        }

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil.',
            'data'    => [
                'token'    => $pengguna->createToken('api-sibiner')->plainTextToken,
                'tipe'     => 'Bearer',
                'pengguna' => $this->ringkas($pengguna),
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil. Token sudah dicabut.',
        ]);
    }

    public function me(Request $request)
    {
        return response()->json([
            'success' => true,
            'data'    => $this->ringkas($request->user()),
        ]);
    }

    private function ringkas(Pengguna $p): array
    {
        return [
            'id'    => $p->id_pengguna,
            'nama'  => $p->nama,
            'email' => $p->email,
            'peran' => $p->peran,
        ];
    }
}
