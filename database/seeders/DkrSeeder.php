<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\ProgramKerja;
use App\Models\Rapat;
use App\Models\Tagihan;
use App\Models\BestStaff;
use App\Models\Keuangan;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Hash;

class DkrSeeder extends Seeder
{
    public function run()
    {
        // Admin
        $admin = User::create([
            'name' => 'Budi Santoso',
            'username' => 'admin',
            'email' => 'admin@dkr.id',
            'password' => Hash::make('admin123'),
            'jabatan' => 'Ketua',
            'role' => 'admin',
            'tgl_lahir' => '1995-03-15',
            'alamat' => 'Jl. Pramuka No.1 Kebakkramat',
            'no_hp' => '081234567890',
        ]);

        $sekretaris = User::create([
            'name' => 'Ani Lestari',
            'username' => 'sekretaris',
            'email' => 'sekretaris@dkr.id',
            'password' => Hash::make('sekretaris123'),
            'jabatan' => 'Sekretaris',
            'role' => 'admin',
            'tgl_lahir' => '1997-07-22',
            'alamat' => 'Jl. Melati 12',
            'no_hp' => '081234567891',
        ]);

        $user1 = User::create([
            'name' => 'Dedi Prasetyo',
            'username' => 'anggota1',
            'email' => 'dedi@dkr.id',
            'password' => Hash::make('anggota123'),
            'jabatan' => 'Bendahara',
            'role' => 'anggota',
            'tgl_lahir' => '1998-11-08',
            'alamat' => 'Dusun Sukamaju RT03',
            'no_hp' => '081234567892',
        ]);

        $user2 = User::create([
            'name' => 'Rina Marlina',
            'username' => 'anggota2',
            'email' => 'rina@dkr.id',
            'password' => Hash::make('anggota123'),
            'jabatan' => 'Anggota',
            'role' => 'anggota',
            'tgl_lahir' => now()->toDateString(),
            'alamat' => 'Perum Asri Blok B2',
            'no_hp' => '081234567893',
        ]);

        ProgramKerja::create([
            'nama' => 'Perkemahan Sabtu Minggu',
            'deskripsi' => 'Kegiatan Persami rutin untuk anggota baru',
            'tanggal' => '2026-06-15',
            'penanggung_jawab' => 'Budi Santoso',
            'status' => 'Rencana',
        ]);

        Rapat::create([
            'tanggal' => '2026-05-10',
            'waktu' => '19:00:00',
            'tempat' => 'Sekretariat DKR',
            'agenda' => 'Evaluasi Program Bulanan',
        ]);

        Tagihan::create([
            'user_id' => $user1->id,
            'nominal' => 25000,
            'bulan' => '2026-05',
            'keterangan' => 'Kas Bulanan Mei',
            'status' => 'belum',
        ]);

        BestStaff::create([
            'user_id' => $user1->id,
            'bulan' => '2026-04',
            'keterangan' => 'Staff teraktif bulan April',
        ]);

        Keuangan::create([
            'tipe' => 'pemasukan',
            'nominal' => 200000,
            'keterangan' => 'Iuran Kas April',
            'tanggal' => '2026-04-05',
        ]);

        Notifikasi::create([
            'user_id' => $admin->id,
            'pesan' => 'Selamat datang di DKR Kebakkramat!',
            'tanggal' => now()->toDateString(),
            'dibaca' => false,
        ]);
    }
}
