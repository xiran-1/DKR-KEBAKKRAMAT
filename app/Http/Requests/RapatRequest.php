<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class RapatRequest extends FormRequest
{
    /**
     * Tentukan apakah user diizinkan mengakses request ini.
     */
    public function authorize()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        return $user->isAdmin();
    }

    /**
     * Aturan validasi.
     */
    public function rules()
    {
        return [
            'tanggal' => 'required|date|after_or_equal:today',
            'waktu'   => 'required|date_format:H:i',
            'tempat'  => 'required|string|max:255',
            'agenda'  => 'required|string|max:255',
        ];
    }

    /**
     * Pesan validasi kustom.
     */
    public function messages()
    {
        return [
            'tanggal.required' => 'Tanggal rapat wajib diisi.',
            'tanggal.after_or_equal' => 'Tanggal rapat tidak boleh kurang dari hari ini.',
            'waktu.required' => 'Waktu rapat wajib diisi.',
            'waktu.date_format' => 'Format waktu harus HH:MM (contoh: 19:00).',
            'tempat.required' => 'Tempat rapat wajib diisi.',
            'agenda.required' => 'Agenda rapat wajib diisi.',
        ];
    }
}
