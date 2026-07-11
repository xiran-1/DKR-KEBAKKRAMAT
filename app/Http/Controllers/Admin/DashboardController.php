<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\BestStaff;
use App\Models\Tagihan;
use App\Models\Rapat;
use App\Models\ProgramKerja;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {

        // Best Staff bulan ini
        $thisMonth = now()->format('Y-m');
        $bestStaffThisMonth = BestStaff::with('user')->where('bulan', $thisMonth)->get();

        // Rapat terdekat (3 rapat berikutnya)
        $upcomingRapat = Rapat::where('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal', 'asc')
            ->limit(3)
            ->get();

        // Program Kerja terbaru (3 terakhir)
        $latestPrograms = ProgramKerja::orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        // STATISTIK
        $totalAnggota = User::count();
        $totalProgram = ProgramKerja::count();
        $totalRapat = Rapat::count();

        return view('dashboard.index', compact(
            'bestStaffThisMonth',
            'upcomingRapat',
            'latestPrograms',
            'totalAnggota',
            'totalProgram',
            'totalRapat'
        ));
    }
}
