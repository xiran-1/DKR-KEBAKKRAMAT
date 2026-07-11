<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Requests\AnggotaRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AnggotaController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('anggota.index', compact('users'));
    }

    public function create()
    {
        return view('anggota.create');
    }

    public function store(AnggotaRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $data['role'] = $data['jabatan'] === 'Ketua' ? 'admin' : 'anggota';
        User::create($data);
        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function edit(User $anggota)
    {
        return view('anggota.edit', compact('anggota'));
    }

    public function update(AnggotaRequest $request, User $anggota)
    {
        $data = $request->validated();

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $data['role'] = $data['jabatan'] === 'Ketua' ? 'admin' : 'anggota';

        $anggota->update($data);

        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil diperbarui.');
    }

    public function destroy(User $anggota)
    {
        if ($anggota->id === Auth::id()) {
            return redirect()->route('anggota.index')->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $anggota->delete();

        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil dihapus.');
    }
}
