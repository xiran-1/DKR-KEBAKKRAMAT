<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'jabatan'  => ['required', 'string', 'in:Ketua,Wakil Ketua,Sekretaris,Bendahara,Anggota'],
            'tgl_lahir' => ['nullable', 'date'],
            'alamat'   => ['nullable', 'string', 'max:500'],
            'no_hp'    => ['nullable', 'string', 'max:20'],
        ]);

        $user = User::create([
            'name'      => $request->name,
            'username'  => $request->username,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'jabatan'   => $request->jabatan,
            'tgl_lahir' => $request->tgl_lahir,
            'alamat'    => $request->alamat,
            'no_hp'     => $request->no_hp,
            'role'      => $request->jabatan === 'Ketua' ? 'admin' : 'anggota',
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
