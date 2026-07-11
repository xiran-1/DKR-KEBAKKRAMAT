<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    /**
     * Menampilkan halaman profil user yang sedang login
     */
    public function edit()
    {
        $user = Auth::user();
        return view('profil.edit', compact('user'));
    }

    /**
     * Memperbarui profil user
     */
    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'jabatan'    => 'required|string|max:255',
            'tgl_lahir'  => 'nullable|date',
            'alamat'     => 'nullable|string|max:500',
            'no_hp'      => 'nullable|string|max:20',
            'email'      => 'required|email|max:255|unique:users,email,' . $user->id,
            'password'   => 'nullable|string|min:8|confirmed',
        ]);

        // Jika password diisi, hash dan simpan
        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        } else {
            unset($validated['password']);
        }

        // Jika jabatan diubah menjadi "Ketua", set role menjadi admin
        if ($request->jabatan === 'Ketua') {
            $validated['role'] = 'admin';
        } else {
            // Cek apakah user saat ini adalah Ketua? Jika ya, jangan ubah role-nya.
            // Biarkan role tetap seperti sebelumnya (admin) agar tidak kehilangan akses.
            // Tapi jika user bukan Ketua, role tetap sesuai.
            // Kita biarkan role tidak diubah kecuali ada logika khusus.
        }

        $user->update($validated);

        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Memperbarui foto profil
     */
    public function updateFoto(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $request->validate([
            'foto' => 'required|image|max:512', // max 512KB
        ]);

        // Hapus foto lama jika ada
        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        // Simpan foto baru
        $path = $request->file('foto')->store('foto_profil', 'public');
        $user->foto_profil = $path;
        $user->save();

        return redirect()->route('profile.edit')->with('success', 'Foto profil berhasil diperbarui.');
    }
}
