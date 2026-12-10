<?php

use App\Http\Controllers\StudyController;
use App\Http\Controllers\Tooling\OfferController;
use App\Http\Controllers\Tooling\RequestController;
use App\Http\Controllers\Tooling\SessionController;
use App\Http\Controllers\Tooling\SupplierController;
use App\Http\Middleware\RequireRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [SessionController::class, 'login'])->name('login');
    Route::post('/masuk', [SessionController::class, 'authenticate'])->middleware('throttle:10,1');
    Route::get('/aktivasi/{token}', [SessionController::class, 'activation'])->where('token', '[A-Za-z0-9]{64}')->name('activation');
    Route::post('/aktivasi/{token}', [SessionController::class, 'activate'])->where('token', '[A-Za-z0-9]{64}')->middleware('throttle:10,1');
});
Route::middleware('auth')->group(function () {
    Route::get('/', fn (Request $request) => to_route($request->user()->isBuyer() ? 'rfqs.index' : 'offers.index'))->name('home');
    Route::post('/keluar', [SessionController::class, 'logout'])->name('logout');
    Route::get('/penawaran/{offer}', [OfferController::class, 'show'])->name('offers.show');

    Route::middleware(RequireRole::class.':purchasing')->group(function () {
        Route::get('/rfq', [RequestController::class, 'index'])->name('rfqs.index');
        Route::get('/rfq/baru', [RequestController::class, 'create'])->name('rfqs.create');
        Route::post('/rfq', [RequestController::class, 'store'])->name('rfqs.store');
        Route::get('/rfq/{rfq}', [RequestController::class, 'show'])->name('rfqs.show');
        Route::put('/penawaran/{offer}/logo', [OfferController::class, 'updateLogo'])->name('offers.logo');
        Route::get('/supplier', [SupplierController::class, 'index'])->name('suppliers.index');
        Route::post('/supplier', [SupplierController::class, 'store'])->name('suppliers.store');
        Route::post('/supplier/{supplier}/aktivasi', [SupplierController::class, 'renew'])->name('suppliers.renew');
        Route::get('/studies', [StudyController::class, 'index'])->name('studies.index');
        Route::post('/studies', [StudyController::class, 'store'])->name('studies.store');
        Route::get('/studies/{study}', [StudyController::class, 'edit'])->name('studies.edit');
        Route::put('/studies/{study}', [StudyController::class, 'update'])->name('studies.update');
        Route::post('/studies/{study}/preview', [StudyController::class, 'preview'])->name('studies.preview');
        Route::get('/studies/{study}/report', [StudyController::class, 'report'])->name('studies.report');
    });
    Route::middleware(RequireRole::class.':supplier')->group(function () {
        Route::get('/permintaan', [OfferController::class, 'index'])->name('offers.index');
        Route::put('/penawaran/{offer}', [OfferController::class, 'update'])->name('offers.update');
    });
});
