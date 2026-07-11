<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BestStaff extends Model
{
    use HasFactory;

    // Jika ada baris ini, hapus atau ubah ke 'best_staffs'
    protected $table = 'best_staffs';

    // Biarkan Laravel menentukan nama tabel otomatis (best_staffs)
    protected $fillable = ['user_id', 'bulan', 'keterangan'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
