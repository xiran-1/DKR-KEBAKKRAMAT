<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class KeuanganRequest extends FormRequest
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
            'tipe'      => 'required|in:pemasukan,pengeluaran',
            'nominal'   => 'required|integer|min:1',
            'keterangan' => 'required|string|max:255',
            'tanggal'   => 'required|date',
        ];
    }
}
