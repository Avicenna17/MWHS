<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\LokasiController;
use App\Http\Controllers\Api\TipeLayananController;
use App\Http\Controllers\Api\UnitFasilitasController;
use App\Http\Controllers\Api\PemilikController;
use App\Http\Controllers\Api\BidangKeahlianController;
use App\Http\Controllers\Api\FasilitasKesehatanController;
use App\Http\Controllers\Api\TenagaKesehatanJiwaController;
use App\Http\Controllers\Api\LayananLintasSektorController;
use App\Http\Controllers\Api\KomunitasController;
use App\Http\Controllers\Api\HotlineController;
use App\Http\Controllers\Api\ArtikelController;
use App\Http\Controllers\Api\FaqController;
use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\HeroSlideController;
use App\Http\Controllers\Api\MasukanController;
use App\Http\Controllers\Api\CurhatController;
use App\Http\Controllers\Api\WhatsAppIncomingController;
use App\Http\Controllers\Api\TeleponController;
use App\Http\Controllers\Api\AuthController;

Route::prefix('v1')->group(function () {

    // Login untuk ADMIN (master admin, sentra admin)
    Route::post('/auth/login', [AuthController::class, 'login']);

    // Logout membutuhkan token
    Route::post('/auth/logout', [AuthController::class, 'logout'])
        ->middleware('auth:sanctum');
});

Route::prefix('v1')->group(function () {

    // -----------------------
    // API GET Publik
    // -----------------------
    Route::get('artikels', [ArtikelController::class, 'index']);
    Route::get('artikels/{artikel}', [ArtikelController::class, 'show']);

    Route::get('bidang-keahlians', [BidangKeahlianController::class, 'index']);
    Route::get('faqs', [FaqController::class, 'index']);
    Route::get('fasilitas-kesehatans', [FasilitasKesehatanController::class, 'index']);
    Route::get('hero-slides', [HeroSlideController::class, 'index']);
    Route::get('hotlines', [HotlineController::class, 'index']);
    Route::get('komunitas', [KomunitasController::class, 'index']);
    Route::get('layanan-lintas-sektors', [LayananLintasSektorController::class, 'index']);
    Route::get('lokasis', [LokasiController::class, 'index']);
    Route::get('lokasis/aktif', [LokasiController::class, 'aktif']);
    Route::get('media', [MediaController::class, 'index']);
    Route::get('pemiliks', [PemilikController::class, 'index']);
    Route::get('tenaga-kesehatan-jiwas', [TenagaKesehatanJiwaController::class, 'index']);
    Route::get('tipe-layanans', [TipeLayananController::class, 'index']);
    Route::get('unit-fasilitas', [UnitFasilitasController::class, 'index']);
    Route::get('telepon', [TeleponController::class, 'telepon']);

    // -----------------------
    // API POST Publik
    // -----------------------
    Route::post('tenaga-kesehatan-jiwas', [TenagaKesehatanJiwaController::class, 'store']);
    Route::post('masukan', [MasukanController::class, 'store']);
    Route::post('curhat', [CurhatController::class, 'store']);
    Route::post('whatsapp/incoming', [WhatsAppIncomingController::class, 'incoming']);
});

Route::prefix('v1')
    ->middleware(['auth:sanctum', 'role:Master Admin|Sentra Admin'])
    ->group(function () {

        Route::apiResource('users', UserController::class);

        Route::apiResource('lokasis', LokasiController::class)->except(['index']);
        Route::apiResource('tipe-layanans', TipeLayananController::class)->except(['index']);
        Route::apiResource('unit-fasilitas', UnitFasilitasController::class)->except(['index']);

        Route::apiResource('pemiliks', PemilikController::class)->except(['index']);
        Route::apiResource('bidang-keahlians', BidangKeahlianController::class)->except(['index']);

        Route::apiResource('fasilitas-kesehatans', FasilitasKesehatanController::class)->except(['index']);

        Route::apiResource('tenaga-kesehatan-jiwas', TenagaKesehatanJiwaController::class)->except(['index', 'store']);
        Route::apiResource('layanan-lintas-sektors', LayananLintasSektorController::class)->except(['index']);
        Route::apiResource('komunitas', KomunitasController::class)->except(['index']);
        Route::apiResource('hotlines', HotlineController::class)->except(['index']);

        Route::apiResource('artikels', ArtikelController::class)->except(['index', 'show']);
        Route::apiResource('faqs', FaqController::class)->except(['index']);
        Route::apiResource('media', MediaController::class)->except(['index']);
        Route::apiResource('hero-slides', HeroSlideController::class)->except(['index']);

        Route::apiResource('masukan', MasukanController::class)->only(['index', 'show']);
});
