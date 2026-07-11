<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keuangan;

class RekapanController extends Controller
{
    public function index()
    {
        $rekapan = [];
        $keuangans = Keuangan::all();
        foreach ($keuangans as $k) {
            $bulan = substr($k->tanggal, 0, 7);
            if (!isset($rekapan[$bulan])) {
                $rekapan[$bulan] = ['pemasukan' => 0, 'pengeluaran' => 0];
            }
            $rekapan[$bulan][$k->tipe] += $k->nominal;
        }
        return view('rekapan.index', compact('rekapan'));
    }
}
