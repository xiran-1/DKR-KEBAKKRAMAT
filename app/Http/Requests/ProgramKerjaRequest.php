<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class ProgramKerjaRequest extends FormRequest
{
    public function authorize()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        return $user->isAdmin();
    }

    public function rules()
    {
        return [
            'nama'          => 'required|string|max:255',
            'deskripsi'     => 'nullable|string',
            'tanggal'       => 'required|date',
            'penanggung_jawab' => 'required|string|max:255',
            'status'        => 'required|in:Rencana,Berjalan,Selesai',
        ];
    }
}
