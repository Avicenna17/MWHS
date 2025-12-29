<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TenagaKesehatanJiwaController;
use App\Http\Controllers\FasilitasKesehatanController;
use App\Http\Controllers\LayananLintasSektorController;
use App\Http\Controllers\KomunitasController;
use App\Http\Controllers\HotlineController;

/**
 * TEMPLATE DOWNLOAD
 * Master Admin & Sentra Admin
 */
Route::middleware(['auth', 'role:Master Admin|Sentra Admin'])->group(function () {

    // Tenaga Kesehatan Jiwa
    Route::prefix('tenaga-kesehatan-jiwa')->group(function () {
        Route::get('/template', [TenagaKesehatanJiwaController::class, 'downloadTemplate'])
            ->name('tenaga.template');
    });

    // Faskes
    Route::get('/faskes/template', [FasilitasKesehatanController::class, 'downloadTemplate'])
        ->name('faskes.template');

    // Layanan Lintas Sektor
    Route::get('/layanan-lintas-sektor/template', [LayananLintasSektorController::class, 'downloadTemplate'])
        ->name('layanan.template');

    // Komunitas
    Route::prefix('komunitas')->group(function () {
        Route::get('/template', [KomunitasController::class, 'downloadTemplate'])
            ->name('komunitas.template');
    });

    // Hotline
    Route::prefix('hotline')->group(function () {
        Route::get('/template', [HotlineController::class, 'downloadTemplate'])
            ->name('hotline.template');
    });
});

/**
 * IMPORT & EXPORT
 * Hanya Master Admin
 */
Route::middleware(['auth', 'role:Master Admin'])->group(function () {

    // Tenaga Kesehatan Jiwa
    Route::prefix('tenaga-kesehatan-jiwa')->group(function () {
        Route::post('/import', [TenagaKesehatanJiwaController::class, 'importData'])
            ->name('tenaga.import');
        Route::get('/export', [TenagaKesehatanJiwaController::class, 'exportData'])
            ->name('tenaga.export');
    });

    // Faskes
    Route::post('/faskes/import', [FasilitasKesehatanController::class, 'importData'])
        ->name('faskes.import');
    Route::get('/faskes/export', [FasilitasKesehatanController::class, 'exportData'])
        ->name('faskes.export');

    // Layanan Lintas Sektor
    Route::post('/layanan-lintas-sektor/import', [LayananLintasSektorController::class, 'importData'])
        ->name('layanan.import');
    Route::post('/layanan-lintas-sektor/export', [LayananLintasSektorController::class, 'exportData'])
        ->name('layanan.export');

    // Komunitas
    Route::prefix('komunitas')->group(function () {
        Route::post('/import', [KomunitasController::class, 'importData'])
            ->name('komunitas.import');
        Route::get('/export', [KomunitasController::class, 'exportData'])
            ->name('komunitas.export');
    });

    // Hotline
    Route::prefix('hotline')->group(function () {
        Route::post('/import', [HotlineController::class, 'importData'])
            ->name('hotline.import');
        Route::get('/export', [HotlineController::class, 'exportData'])
            ->name('hotline.export');
    });
});
