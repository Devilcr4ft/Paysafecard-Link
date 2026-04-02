<?php

use Azuriom\Plugin\PscLink\Controllers\PscLinkController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/pay', [PscLinkController::class, 'showForm'])->name('pay');
    Route::post('/pay', [PscLinkController::class, 'submit'])->name('submit');
    Route::get('/payments', [PscLinkController::class, 'pending'])->name('pending');
});
