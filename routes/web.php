<?php

use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

Route::get('test',[TestController::class, 'index']);

Route::get('/', function () {
    return view('Welcome');
});

Route::get('dashboard', function () {
    return view('Dashboard');
})->name('dashboard');
//->middleware(['auth', 'verified'])


require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
