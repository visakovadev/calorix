<?php
use App\Http\Controllers\UserInfoController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/profile/info', [UserInfoController::class, 'show']);
    Route::post('/profile/info', [UserInfoController::class, 'store']);
    Route::delete('/profile/info/{id}', [UserInfoController::class, 'destroy']);
});
