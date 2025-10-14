<?php

use App\Http\Controllers\TestController;
use App\Http\Controllers\UserInfoController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('test',[TestController::class, 'index']);

Route::get('/home', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware(['auth'])->group(function () {
    Route::get('/profile/info',[UserInfoController::class, 'show'])->name('profile.info');
    Route::post('/profile/info',[UserInfoController::class, 'store'])->name('profile.info.store');
    Route::delete('/profile/info/{id}',[UserInfoController::class, 'destroy'])->name('profile.info.destroy');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
