<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users');
    }

    // Data JSON untuk DataTables (AJAX)
    public function list()
    {
        return response()->json([
            'message' => 'Data user berhasil diambil.',
            'data' => User::orderBy('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        User::create($this->validasi($request));

        return response()->json(['message' => 'User berhasil ditambahkan.']);
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validasi($request, $user);

        // Password kosong berarti tidak diganti
        if (empty($data['password'])) {
            unset($data['password']);
        }

        // Cegah admin mencabut hak admin miliknya sendiri
        if ($user->is($request->user()) && $data['role'] !== 'admin') {
            return response()->json(['message' => 'Role akun yang sedang dipakai tidak boleh diubah.'], 403);
        }

        $user->update($data);

        return response()->json(['message' => 'User berhasil diubah.']);
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return response()->json(['message' => 'Akun yang sedang dipakai tidak bisa dihapus.'], 403);
        }

        $user->delete();

        return response()->json(['message' => 'User berhasil dihapus.']);
    }

    private function validasi(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['nullable', 'required_if:role,admin', 'string', 'max:255', Rule::unique('users')->ignore($user)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'role' => ['required', 'in:admin,user'],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:6'],
        ], [
            'required' => ':attribute wajib diisi.',
            'required_if' => ':attribute wajib diisi untuk admin.',
            'unique' => ':attribute sudah dipakai.',
            'email' => 'Format email tidak valid.',
            'min' => ':attribute minimal :min karakter.',
            'max' => ':attribute maksimal :max karakter.',
        ], [
            'name' => 'Nama',
            'username' => 'Username',
            'email' => 'Email',
            'phone' => 'Phone',
            'address' => 'Address',
            'role' => 'Role',
            'password' => 'Password',
        ]);
    }
}
