<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponse
{
    protected function sukses(string $pesan, array $tambahan = [], int $kode = 200): JsonResponse
    {
        return response()->json(['status' => true, 'message' => $pesan] + $tambahan, $kode);
    }

    protected function gagal(string $pesan, int $kode = 400, ?array $errors = null): JsonResponse
    {
        $isi = ['status' => false, 'message' => $pesan];

        if ($errors !== null) {
            $isi['errors'] = $errors;
        }

        return response()->json($isi, $kode);
    }

    protected function pesanValidasi(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'required_without' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max' => ':attribute maksimal :max karakter.',
            'min' => ':attribute minimal :min karakter.',
            'email' => ':attribute harus berupa email yang valid.',
            'unique' => ':attribute sudah dipakai.',
            'confirmed' => 'Konfirmasi :attribute tidak cocok.',
            'alpha_dash' => ':attribute hanya boleh berisi huruf, angka, strip (-) dan underscore (_).',
        ];
    }

    protected function namaAtribut(): array
    {
        return [
            'name' => 'Nama',
            'username' => 'Username',
            'email' => 'Email',
            'password' => 'Password',
            'phone' => 'No. HP',
            'address' => 'Alamat',
        ];
    }
}
