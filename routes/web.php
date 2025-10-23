<?php

use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserInfoController;

Route::get('test',[TestController::class, 'index']);

Route::get('/', function () {
    return view('welcome');
});

Route::get('dashboard', function () {
    return redirect()->route('profile.info');
})->name('dashboard')->middleware(['auth']);
//, 'verified'

Route::middleware('auth')->group(function () {
    Route::get('profile/info', [UserInfoController::class, 'show'])->name('profile.info');
    Route::post('profile/info', [UserInfoController::class, 'store'])->name('profile.info.store');
    Route::delete('profile/info', [UserInfoController::class, 'destroy'])->name('profile.info.destroy');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
