<?php

use App\Http\Controllers\RaportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RaportController::class, 'loginForm'])->name('login');
Route::post('/login', [RaportController::class, 'login'])->name('login.post');
Route::post('/logout', [RaportController::class, 'logout'])->name('logout');

// Halaman Publik Verifikasi QR Code Keaslian Raport (Tanpa Login)
Route::get('/verifikasi-raport/{penempatan}', [RaportController::class, 'verifikasiQr'])->name('raport.verifikasi');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [RaportController::class, 'dashboard'])->name('dashboard');
    Route::post('/profil/password', [RaportController::class, 'updatePassword'])->name('profil.password');
    Route::post('/wali-asrama', [RaportController::class, 'storeWali'])->name('wali.store');
    Route::post('/wali-asrama/{wali}/update', [RaportController::class, 'updateWali'])->name('wali.update');
    Route::delete('/wali-asrama/{wali}', [RaportController::class, 'destroyWali'])->name('wali.destroy');
    Route::post('/tahun-ajaran', [RaportController::class, 'storeTahunAjaran'])->name('ta.store');
    Route::post('/tahun-ajaran/{ta}/update', [RaportController::class, 'updateTahunAjaran'])->name('ta.update');
    Route::post('/tahun-ajaran/{ta}/aktifkan', [RaportController::class, 'aktifkanTahunAjaran'])->name('ta.aktifkan');
    Route::post('/tahun-ajaran/salin-santri', [RaportController::class, 'salinSantriSemester'])->name('ta.salin.santri');
    Route::post('/kamar', [RaportController::class, 'storeKamar'])->name('kamar.store');
    Route::post('/kamar/{kamar}/update', [RaportController::class, 'updateKamar'])->name('kamar.update');
    Route::delete('/kamar/{kamar}', [RaportController::class, 'destroyKamar'])->name('kamar.destroy');
    Route::post('/santri', [RaportController::class, 'storeSantri'])->name('santri.store');
    Route::get('/santri/template-csv', [RaportController::class, 'downloadTemplateCsv'])->name('santri.template.csv');
    Route::post('/santri/import-csv', [RaportController::class, 'importSantriCsv'])->name('santri.import.csv');
    Route::post('/santri/{penempatan}/update', [RaportController::class, 'updateSantri'])->name('santri.update');
    Route::delete('/santri/{penempatan}', [RaportController::class, 'destroySantri'])->name('santri.destroy');
    Route::get('/santri/{santri}/perkembangan', [RaportController::class, 'perkembanganSantri'])->name('santri.perkembangan');
    Route::get('/penempatan/{penempatan}/nilai', [RaportController::class, 'editNilai'])->name('nilai.edit');
    Route::post('/penempatan/{penempatan}/nilai', [RaportController::class, 'updateNilai'])->name('nilai.update');
    Route::get('/penempatan/{penempatan}/pdf', [RaportController::class, 'cetakPdf'])->name('raport.pdf');
    Route::get('/kamar/{kamar}/pdf-massal', [RaportController::class, 'cetakPdfKamar'])->name('kamar.pdf.massal');
    Route::get('/kamar/{kamar}/pleno', [RaportController::class, 'legerPleno'])->name('kamar.pleno');
    Route::get('/kamar/{kamar}/pleno-excel', [RaportController::class, 'exportLegerPlenoExcel'])->name('kamar.pleno.excel');
    Route::get('/kamar/{kamar}/pleno-pdf', [RaportController::class, 'legerPlenoPdf'])->name('kamar.pleno.pdf');
});
