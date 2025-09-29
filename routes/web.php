<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DataKaryawanController;
use App\Http\Controllers\Admin\DataPresensiController;
use App\Http\Controllers\Admin\DataPengajuanIzinController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\User\RiwayatPresensiController;
use App\Http\Controllers\User\IzinController;
use App\Http\Controllers\User\PresensiController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN ONLY
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', fn() => to_route('admin.mode'));

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/stats', [DashboardController::class, 'stats'])->name('dashboard.stats');

        // MODE (pilih halaman)
        Route::get('/mode', fn() => view('admin.mode.mode', ['title' => 'Mode']))->name('mode');

        // Presensi
        // Presensi
        Route::get('/data-presensi', [DataPresensiController::class, 'index'])->name('data.presensi');
        Route::put('/data-presensi/{presensi}/status', [DataPresensiController::class, 'updateStatus'])->name('data.presensi.status.update');
        Route::get('/data-presensi/{presensi:id_presensi}/foto/{jenis}', [DataPresensiController::class, 'showPhoto'])
            ->where(['jenis' => 'masuk|pulang'])
            ->name('data.presensi.foto.show');

        // ✅ Export CSV
        Route::get('/data-presensi/export', [DataPresensiController::class, 'export'])->name('data.presensi.export');


        // Pengajuan Izin
        Route::get('/pengajuan-izin', [DataPengajuanIzinController::class, 'index'])->name('pengajuan.izin');
        Route::put('/izin/{izin:id_izin}/status', [DataPengajuanIzinController::class, 'updateStatus'])->name('izin.status.update');
        Route::get('/izin/{izin:id_izin}/bukti', [DataPengajuanIzinController::class, 'showBukti'])->name('izin.bukti.show');

        // CRUD Karyawan
        Route::get('/data-karyawan', [DataKaryawanController::class, 'index'])->name('data.karyawan');
        Route::post('/data-karyawan', [DataKaryawanController::class, 'store'])->name('data.karyawan.store');
        Route::put('/data-karyawan/{id}', [DataKaryawanController::class, 'update'])->name('data.karyawan.update');
        Route::put('/data-karyawan/{id}/password', [DataKaryawanController::class, 'updatePassword'])->name('data.karyawan.password.update');
        Route::delete('/data-karyawan/{id}', [DataKaryawanController::class, 'destroy'])->name('data.karyawan.destroy');

        // Foto privat karyawan (stream)
        Route::get('/data-karyawan/{id}/foto', [DataKaryawanController::class, 'photo'])->name('data.karyawan.foto');
    });

/*
|--------------------------------------------------------------------------
| USER AREA (Admin & Karyawan)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,karyawan'])->group(function () {

    Route::get('/home', fn() => view('user.home_user', ['title' => 'Home']))->name('user.home');

    // presensi (view)
    Route::get('/presensi', fn() => view('user.presensi_user', ['title' => 'Presensi']))->name('user.presensi');

    // Pengajuan izin (form & store)
    Route::get('/Izin', [IzinController::class, 'create'])->name('user.pengajuan_izin');
    Route::post('/izin', [IzinController::class, 'store'])->name('user.izin.store');

    // Lihat bukti (owner)
    Route::get('/izin/bukti/{izin:id_izin}', [IzinController::class, 'showBukti'])->name('user.izin.bukti.show');

    // Riwayat
    Route::get('/riwayat-absen', [RiwayatPresensiController::class, 'index'])->name('user.riwayat_absen');
    Route::get('/riwayat-izin', [IzinController::class, 'history'])->name('user.riwayat_izin');

    // Presensi actions
    Route::get('/presensi/status-today',  [PresensiController::class, 'statusToday'])->name('presensi.status.today');
    Route::post('/presensi/check-in',     [PresensiController::class, 'checkIn'])->name('presensi.checkin');
    Route::post('/presensi/check-out',    [PresensiController::class, 'checkOut'])->name('presensi.checkout');
});
