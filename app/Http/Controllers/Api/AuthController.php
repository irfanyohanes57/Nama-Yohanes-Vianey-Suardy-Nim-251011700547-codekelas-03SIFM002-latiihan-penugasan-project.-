<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    use ApiResponse;

    /**
     * POST /api/register
     * Body: name, email, password, password_confirmation
     * (phone & address boleh ditambah, username opsional)
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'username' => ['nullable', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
        ], $this->pesanValidasi(), $this->namaAtribut());

        $user = User::create($data + ['role' => 'user']);

        return $this->sukses('User berhasil didaftarkan', [
            'user' => new UserResource($user),
            'access_token' => $user->createToken('auth_token')->plainTextToken,
            'token_type' => 'Bearer',
        ], 201);
    }

    /**
     * POST /api/login
     * Body: email + password  (boleh juga pakai username + password)
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required_without:username', 'string'],
            'username' => ['required_without:email', 'string'],
            'password' => ['required', 'string'],
        ], $this->pesanValidasi(), $this->namaAtribut());

        $akun = $request->input('email', $request->input('username'));

        $user = User::where('email', $akun)->orWhere('username', $akun)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return $this->gagal('Email/username atau password salah.', 401);
        }

        return $this->sukses('Login berhasil', [
            'user' => new UserResource($user),
            'access_token' => $user->createToken('auth_token')->plainTextToken,
            'token_type' => 'Bearer',
        ]);
    }

    /** POST /api/logout  (wajib token) — hapus token yang sedang dipakai. */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return $this->sukses('Logout berhasil');
    }
}
