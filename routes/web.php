<?php

use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\RiwayatPerubahanController;
use App\Http\Controllers\SppdBiayaController;
use App\Http\Controllers\SppdBuktiController;
use App\Http\Controllers\SppdController;
use App\Http\Controllers\SppdLaporanController;
use App\Http\Controllers\StandarBiayaController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SuratTugasController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ValidasiDokumenController;
use Illuminate\Support\Facades\Route;

Route::get('/validasi/surat-tugas/{suratTugas}', [ValidasiDokumenController::class, 'suratTugas'])->name('validasi.surat-tugas');
Route::get('/validasi/sppd/{sppd}', [ValidasiDokumenController::class, 'sppd'])->name('validasi.sppd');

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('pegawai', PegawaiController::class)->middleware('role:admin,operator,pimpinan,bendahara,pegawai');
    Route::resource('users', UserController::class)->except('show')->middleware('role:admin');
    Route::resource('surat-tugas', SuratTugasController::class)->middleware('role:admin,operator,pimpinan');
    Route::resource('sppd', SppdController::class)->middleware('role:admin,operator,bendahara,pimpinan,pegawai');
    Route::resource('standar-biaya', StandarBiayaController::class)->except('show')->middleware('role:admin,operator,bendahara');

    Route::get('/sppd/{sppd}/biaya', [SppdBiayaController::class, 'edit'])->name('sppd.biaya.edit')->middleware('role:admin,operator,bendahara');
    Route::put('/sppd/{sppd}/biaya', [SppdBiayaController::class, 'update'])->name('sppd.biaya.update')->middleware('role:admin,operator,bendahara');
    Route::post('/sppd/{sppd}/bukti', [SppdBuktiController::class, 'store'])->name('sppd.bukti.store')->middleware('role:admin,operator,bendahara,pimpinan,pegawai');
    Route::delete('/bukti-sppd/{bukti}', [SppdBuktiController::class, 'destroy'])->name('sppd.bukti.destroy')->middleware('role:admin,operator,bendahara,pimpinan,pegawai');
    Route::get('/sppd/{sppd}/laporan', [SppdLaporanController::class, 'edit'])->name('sppd.laporan.edit')->middleware('role:admin,operator,bendahara,pimpinan,pegawai');
    Route::put('/sppd/{sppd}/laporan', [SppdLaporanController::class, 'update'])->name('sppd.laporan.update')->middleware('role:admin,operator,bendahara,pimpinan,pegawai');

    Route::post('/approval/surat-tugas/{suratTugas}/{aksi}', [ApprovalController::class, 'suratTugas'])->name('approval.surat-tugas');
    Route::post('/approval/biaya/{biaya}/{aksi}', [ApprovalController::class, 'biaya'])->name('approval.biaya');

    Route::get('/dokumen/surat-tugas/{suratTugas}', [DokumenController::class, 'suratTugas'])->name('dokumen.surat-tugas');
    Route::get('/dokumen/surat-tugas/{suratTugas}/review', [DokumenController::class, 'suratTugasReview'])->name('dokumen.surat-tugas.review');
    Route::get('/dokumen/sppd/{sppd}', [DokumenController::class, 'sppd'])->name('dokumen.sppd');
    Route::get('/dokumen/sppd/{sppd}/review', [DokumenController::class, 'sppdReview'])->name('dokumen.sppd.review');
    Route::get('/dokumen/kwitansi/{sppd}', [DokumenController::class, 'kwitansi'])->name('dokumen.kwitansi');
    Route::get('/dokumen/kwitansi/{sppd}/pdf', [DokumenController::class, 'kwitansiPdf'])->name('dokumen.kwitansi.pdf');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index')->middleware('role:admin,operator,pimpinan,bendahara');
    Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export')->middleware('role:admin,operator,pimpinan,bendahara');

    Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit')->middleware('role:admin');
    Route::match(['post', 'put'], '/settings/preview/{jenis}', [SettingController::class, 'preview'])->name('settings.preview')->middleware('role:admin');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update')->middleware('role:admin');
    Route::get('/riwayat-perubahan', [RiwayatPerubahanController::class, 'index'])->name('riwayat.index')->middleware('role:admin,pimpinan');
});
