<?php

use Azuriom\Plugin\PscLink\Controllers\Admin\AdminPscLinkController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AdminPscLinkController::class, 'config'])->name('config');
Route::post('/', [AdminPscLinkController::class, 'saveConfig'])->name('config.save');
Route::get('/pending', [AdminPscLinkController::class, 'pending'])->name('pending');
Route::get('/approved', [AdminPscLinkController::class, 'approved'])->name('approved');
Route::get('/denied', [AdminPscLinkController::class, 'denied'])->name('denied');
Route::post('/payments/{pscPayment}/approve', [AdminPscLinkController::class, 'approve'])->name('approve');
Route::post('/payments/{pscPayment}/deny', [AdminPscLinkController::class, 'deny'])->name('deny');
