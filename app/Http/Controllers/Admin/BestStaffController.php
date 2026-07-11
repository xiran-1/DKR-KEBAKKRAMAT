<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BestStaff;
use App\Models\User;
use App\Models\Notifikasi;
use App\Http\Requests\BestStaffRequest;
use Illuminate\Support\Facades\Auth;

class BestStaffController extends Controller
{
    /**
     * Menampilkan daftar Best Staff
     */
    public function index()
    {
        $bestStaffs = BestStaff::with('user')->latest()->get();
        return view('best_staff.index', compact('bestStaffs'));
    }

    /**
     * Menampilkan form tambah Best Staff
     */
    public function create()
    {
        $users = User::all();
        return view('best_staff.create', compact('users'));
    }

    /**
     * Menyimpan Best Staff baru
     */
    public function store(BestStaffRequest $request)
    {
        $data = $request->validated();

        // Simpan Best Staff
        $bestStaff = BestStaff::create($data);

        // Kirim notifikasi ke user yang terpilih
        $user = User::find($data['user_id']);
        Notifikasi::create([
            'user_id' => $data['user_id'],
            'pesan' => "⭐ Selamat! Anda terpilih sebagai Best Staff untuk bulan {$data['bulan']}. {$data['keterangan']}",
            'tanggal' => now()->toDateString(),
            'dibaca' => false,
        ]);

        return redirect()->route('best-staff.index')
            ->with('success', 'Best Staff berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit Best Staff
     */
    public function edit(BestStaff $bestStaff)
    {
        $users = User::all();
        return view('best_staff.edit', compact('bestStaff', 'users'));
    }

    /**
     * Memperbarui Best Staff
     */
    public function update(BestStaffRequest $request, BestStaff $bestStaff)
    {
        $data = $request->validated();

        // Cek jika user_id berubah, kirim notifikasi baru
        if ($bestStaff->user_id != $data['user_id']) {
            $user = User::find($data['user_id']);
            Notifikasi::create([
                'user_id' => $data['user_id'],
                'pesan' => "⭐ Anda terpilih sebagai Best Staff untuk bulan {$data['bulan']}. {$data['keterangan']}",
                'tanggal' => now()->toDateString(),
                'dibaca' => false,
            ]);
        }

        $bestStaff->update($data);

        return redirect()->route('best-staff.index')
            ->with('success', 'Best Staff berhasil diperbarui.');
    }

    /**
     * Menghapus Best Staff
     */
    public function destroy(BestStaff $bestStaff)
    {
        $bestStaff->delete();

        return redirect()->route('best-staff.index')
            ->with('success', 'Best Staff berhasil dihapus.');
    }
}
