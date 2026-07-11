<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProgramKerjaController;
use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Admin\BestStaffController;
use App\Http\Controllers\Admin\RapatController;
use App\Http\Controllers\Admin\TagihanController;
use App\Http\Controllers\Admin\KeuanganController;
use App\Http\Controllers\Admin\RekapanController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\NotifikasiController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::middleware(['auth'])->group(function () {
    Route::get('/', function () {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    });
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('program-kerja', ProgramKerjaController::class)->except(['show']);
    // Route::resource('anggota', AnggotaController::class)->except(['show']);
    Route::get('/anggota', [AnggotaController::class, 'index'])->name('anggota.index');
    Route::get('/anggota/create', [AnggotaController::class, 'create'])->name('anggota.create');
    Route::post('/anggota', [AnggotaController::class, 'store'])->name('anggota.store');
    Route::get('/anggota/{anggota}/edit', [AnggotaController::class, 'edit'])->name('anggota.edit');
    Route::put('/anggota/{anggota}', [AnggotaController::class, 'update'])->name('anggota.update');
    Route::delete('/anggota/{anggota}', [AnggotaController::class, 'destroy'])->name('anggota.destroy');
    Route::resource('best-staff', BestStaffController::class)->except(['show']);
    Route::get('/rapat', [RapatController::class, 'index'])->name('rapat.index');
    Route::get('/rapat/create', [RapatController::class, 'create'])->name('rapat.create');
    Route::post('/rapat', [RapatController::class, 'store'])->name('rapat.store');
    Route::get('/rapat/{rapat}/edit', [RapatController::class, 'edit'])->name('rapat.edit');
    Route::put('/rapat/{rapat}', [RapatController::class, 'update'])->name('rapat.update');
    Route::delete('/rapat/{rapat}', [RapatController::class, 'destroy'])->name('rapat.destroy');

    Route::get('/profile', [ProfilController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfilController::class, 'update'])->name('profile.update');
    Route::post('/profile/foto', [ProfilController::class, 'updateFoto'])->name('profile.foto');

    Route::patch('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'tandaiBaca'])->name('notifikasi.baca');
    Route::delete('/notifikasi/hapus-semua', [NotifikasiController::class, 'hapusSemua'])->name('notifikasi.hapus-semua');
});

require __DIR__ . '/auth.php';
