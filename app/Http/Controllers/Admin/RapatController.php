<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rapat;
use App\Http\Requests\RapatRequest;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;

class RapatController extends Controller
{
    /**
     * Menampilkan daftar semua jadwal rapat
     */
    public function index()
    {
        $rapats = Rapat::orderBy('tanggal', 'asc')->orderBy('waktu', 'asc')->get();
        return view('rapat.index', compact('rapats'));
    }

    /**
     * Menampilkan form tambah rapat
     */
    public function create()
    {
        return view('rapat.create');
    }

    /**
     * Menyimpan jadwal rapat baru
     */
    public function store(RapatRequest $request)
    {
        $rapat = Rapat::create($request->validated());

        // Buat notifikasi untuk semua user
        Notifikasi::create([
            'user_id' => null, // null = untuk semua user
            'pesan' => "📅 Rapat baru: {$rapat->agenda} pada " .
                \Carbon\Carbon::parse($rapat->tanggal)->translatedFormat('d M Y') .
                " pukul {$rapat->waktu} di {$rapat->tempat}",
            'tanggal' => now()->toDateString(),
            'dibaca' => false,
        ]);

        return redirect()->route('rapat.index')
            ->with('success', 'Jadwal rapat berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit rapat
     */
    public function edit(Rapat $rapat)
    {
        return view('rapat.edit', compact('rapat'));
    }

    /**
     * Memperbarui jadwal rapat
     */
    public function update(RapatRequest $request, Rapat $rapat)
    {
        $rapat->update($request->validated());

        return redirect()->route('rapat.index')
            ->with('success', 'Jadwal rapat berhasil diperbarui.');
    }

    /**
     * Menghapus jadwal rapat
     */
    public function destroy(Rapat $rapat)
    {
        $rapat->delete();

        return redirect()->route('rapat.index')
            ->with('success', 'Jadwal rapat berhasil dihapus.');
    }
}
