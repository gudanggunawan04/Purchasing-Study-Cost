<?php

use App\Http\Controllers\StudyController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StudyController::class, 'index'])->name('studies.index');
Route::post('/studies', [StudyController::class, 'store'])->name('studies.store');
Route::get('/studies/{study}', [StudyController::class, 'edit'])->name('studies.edit');
Route::put('/studies/{study}', [StudyController::class, 'update'])->name('studies.update');
Route::post('/studies/{study}/preview', [StudyController::class, 'preview'])->name('studies.preview');
Route::get('/studies/{study}/report', [StudyController::class, 'report'])->name('studies.report');
