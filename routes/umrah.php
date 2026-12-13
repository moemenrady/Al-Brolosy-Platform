<?php

use App\Http\Controllers\UmrahRaffleController;
use Illuminate\Support\Facades\Route;

Route::get('/umrah', [UmrahRaffleController::class, 'index'])->name('umrah.index');
Route::get('/umrah-raffle', function () {
    return redirect()->route('umrah.index');
})->name('umrah.raffle');

Route::post('/umrah', [UmrahRaffleController::class, 'store'])
    ->middleware('throttle:15,1')
    ->name('umrah.store');

Route::post('/umrah/check-device', [UmrahRaffleController::class, 'checkDevice'])
    ->name('umrah.check-device');
