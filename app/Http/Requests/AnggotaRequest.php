<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class AnggotaRequest extends FormRequest
{
    public function authorize()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        return $user->isAdmin();
    }

    public function rules()
    {
        $userId = $this->route('anggota') ? $this->route('anggota')->id : null;

        return [
            'name'       => 'required|string|max:255',
            'username'   => ['required', 'string', 'max:255', Rule::unique('users')->ignore($userId)],
            'email'      => ['required', 'email', 'max:255', Rule::unique('users')->ignore($userId)],
            'password'   => $this->isMethod('post')
                ? 'required|string|min:8'  // untuk create, wajib
                : 'nullable|string|min:8', // untuk update, opsional
            'jabatan'    => 'required|string|in:Ketua,Wakil Ketua,Sekretaris,Bendahara,Anggota',
            'tgl_lahir'  => 'nullable|date',
            'alamat'     => 'nullable|string|max:500',
            'no_hp'      => 'nullable|string|max:20',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi saat menambah anggota.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'jabatan.required' => 'Jabatan wajib dipilih.',
            'jabatan.in' => 'Jabatan yang dipilih tidak valid.',
        ];
    }
}
