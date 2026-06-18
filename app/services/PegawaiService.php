<?php

namespace App\Services;

use App\Models\Pegawai;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class PegawaiService
{
    public function getAll()
    {
        return Pegawai::all();
    }

    public function getById(int $id)
    {
        return Pegawai::findOrFail($id);
    }

    public function create(array $data): Pegawai
    {
        $validator = Validator::make($data, [
            'nip'          => 'required|numeric|digits_between:8,18|unique:pegawais,nip',
            'nama_lengkap' => 'required|string|min:3|max:100',
            'jabatan'      => 'required|string|min:3|max:50',
            'email'        => 'required|email|unique:pegawais,email',
        ], $this->messages());

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return Pegawai::create($validator->validated());
    }

    public function update(int $id, array $data): Pegawai
    {
        $pegawai = Pegawai::findOrFail($id);

        $validator = Validator::make($data, [
            'nip'          => 'required|numeric|digits_between:8,18|unique:pegawais,nip,' . $id,
            'nama_lengkap' => 'required|string|min:3|max:100',
            'jabatan'      => 'required|string|min:3|max:50',
            'email'        => 'required|email|unique:pegawais,email,' . $id,
        ], $this->messages());

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $pegawai->update($validator->validated());

        return $pegawai->fresh();
    }

    public function delete(int $id): bool
    {
        $pegawai = Pegawai::findOrFail($id);
        return $pegawai->delete();
    }

    private function messages(): array
    {
        return [
            'nip.required'          => 'NIP wajib diisi.',
            'nip.numeric'           => 'NIP hanya boleh berisi angka.',
            'nip.digits_between'    => 'NIP harus memiliki panjang 8 hingga 18 digit.',
            'nip.unique'            => 'NIP sudah terdaftar.',
            'nama_lengkap.required' => 'Nama Lengkap wajib diisi.',
            'nama_lengkap.string'   => 'Nama Lengkap harus berupa teks.',
            'nama_lengkap.min'      => 'Nama Lengkap minimal 3 karakter.',
            'nama_lengkap.max'      => 'Nama Lengkap maksimal 100 karakter.',
            'jabatan.required'      => 'Jabatan wajib diisi.',
            'jabatan.string'        => 'Jabatan harus berupa teks.',
            'jabatan.min'           => 'Jabatan minimal 3 karakter.',
            'jabatan.max'           => 'Jabatan maksimal 50 karakter.',
            'email.required'        => 'Email wajib diisi.',
            'email.email'           => 'Format email tidak valid.',
            'email.unique'          => 'Email sudah terdaftar.',
        ];
    }
}