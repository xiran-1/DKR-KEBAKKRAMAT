<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    public function tandaiBaca(Notifikasi $notifikasi)
    {
        if ($notifikasi->user_id && $notifikasi->user_id !== Auth::id()) {
            abort(403);
        }
        $notifikasi->update(['dibaca' => true]);
        return back();
    }

    public function hapusSemua()
    {
        Notifikasi::where('user_id', Auth::id())->orWhereNull('user_id')->delete();
        return back();
    }
}
