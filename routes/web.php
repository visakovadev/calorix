<?php

use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserInfoController;
use App\Http\Controllers\FluidIntakeController;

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
    // Маршруты Drink — переименованы под drink.*
    Route::get('/drink', [FluidIntakeController::class, 'index'])->name('drink.index');
    Route::post('/drink', [FluidIntakeController::class, 'store'])->name('drink.store');
    Route::delete('/drink/{fluid_intake}', [FluidIntakeController::class, 'destroy'])->name('drink.destroy');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
