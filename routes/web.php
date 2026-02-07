<?php

use App\Http\Controllers\CalonMahasiswaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FakultasController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramStudiController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::resource('fakultas', FakultasController::class);
    Route::resource('program-studi', ProgramStudiController::class);
    Route::resource('calon_mahasiswa', CalonMahasiswaController::class);
    Route::resource('calon-mahasiswa', CalonMahasiswaController::class)->except(['create', 'store']);
    // Routes yang bisa diakses semua user
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('/pembayaran/create', [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
    Route::get('/pembayaran/{pembayaran}', [PembayaranController::class, 'show'])->name('pembayaran.show');


    Route::get('/pembayaran/{pembayaran}/edit', [PembayaranController::class, 'edit'])->name('pembayaran.edit');
    Route::put('/pembayaran/{pembayaran}', [PembayaranController::class, 'update'])->name('pembayaran.update');
    Route::delete('/pembayaran/{pembayaran}', [PembayaranController::class, 'destroy'])->name('pembayaran.destroy');
    Route::post('/pembayaran/{pembayaran}/verify', [PembayaranController::class, 'verify'])->name('pembayaran.verify');


    Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});

Route::middleware(['auth', 'role:mahasiswa'])->group(function () {

    Route::get(
        '/mahasiswa/dashboard',
        [MahasiswaController::class, 'dashboard']
    )->name('mahasiswa.dashboard');

    // Biodata
    Route::get(
        '/mahasiswa/biodata/create',
        [MahasiswaController::class, 'biodataCreate']
    )->name('mahasiswa.biodata.create');

    Route::post(
        '/mahasiswa/biodata/store',
        [MahasiswaController::class, 'biodataStore']
    )->name('mahasiswa.biodata.store');

    Route::get(
        '/mahasiswa/biodata',
        [MahasiswaController::class, 'biodataShow']
    )->name('mahasiswa.biodata.show');

    Route::get(
        '/mahasiswa/biodata/edit',
        [MahasiswaController::class, 'biodataEdit']
    )->name('mahasiswa.biodata.edit');

    Route::put(
        '/mahasiswa/biodata/update',
        [MahasiswaController::class, 'biodataUpdate']
    )->name('mahasiswa.biodata.update');

    // Pembayaran
    Route::get(
        '/mahasiswa/pembayaran/create',
        [MahasiswaController::class, 'pembayaranCreate']
    )->name('mahasiswa.pembayaran.create');

    Route::post(
        '/mahasiswa/pembayaran/store',
        [MahasiswaController::class, 'pembayaranStore']
    )->name('mahasiswa.pembayaran.store');

    Route::get(
        '/mahasiswa/pembayaran',
        [MahasiswaController::class, 'pembayaranShow']
    )->name('mahasiswa.pembayaran.show');
});

require __DIR__ . '/auth.php';
