<?php

use App\Http\Controllers\TopAchieversController;
use Illuminate\Support\Facades\Route;

Route::get('/top-achievers', [TopAchieversController::class, 'index'])->name('top-achievers.index');
Route::get('/voting', function () {
    return redirect()->route('top-achievers.index');
})->name('top-achievers.voting');

Route::post('/top-achievers/vote', [TopAchieversController::class, 'vote'])
    ->middleware('throttle:30,1')
    ->name('top-achievers.vote');

Route::post('/top-achievers/check-device', [TopAchieversController::class, 'checkDevice'])
    ->name('top-achievers.check-device');
