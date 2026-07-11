<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class BestStaffRequest extends FormRequest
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
            'user_id'    => 'required|exists:users,id',
            'bulan'      => 'required|date_format:Y-m',
            'keterangan' => 'required|string|max:255',
        ];
    }
}
