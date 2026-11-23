<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    use ApiResponse;

    /** GET /api/users */
    public function index()
    {
        return $this->sukses('Daftar user berhasil diambil', [
            'data' => UserResource::collection(User::orderBy('id')->get()),
        ]);
    }

    /** POST /api/users */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'username' => ['nullable', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
        ], $this->pesanValidasi(), $this->namaAtribut());

        $user = User::create($data + ['role' => 'user']);

        return $this->sukses('User berhasil ditambahkan', ['data' => new UserResource($user)], 201);
    }

    /** GET /api/users/{id} */
    public function show(User $user)
    {
        return $this->sukses('Detail user berhasil diambil', ['data' => new UserResource($user)]);
    }

    /** PUT/PATCH /api/users/{id} — hanya field yang dikirim yang diubah. */
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['sometimes', 'required', 'string', 'min:8'],
            'username' => ['sometimes', 'nullable', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'phone' => ['sometimes', 'nullable', 'string', 'max:20'],
            'address' => ['sometimes', 'nullable', 'string', 'max:255'],
        ], $this->pesanValidasi(), $this->namaAtribut());

        $user->update($data);

        return $this->sukses('User berhasil diubah', ['data' => new UserResource($user->fresh())]);
    }

    /** DELETE /api/users/{id} */
    public function destroy(Request $request, User $user)
    {
        if ($request->user()->is($user)) {
            return $this->gagal('Kamu tidak bisa menghapus akunmu sendiri.', 422);
        }

        $user->tokens()->delete();
        $user->delete();

        return $this->sukses('User berhasil dihapus');
    }
}
