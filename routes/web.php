<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::middleware(['auth', 'admin'])->group(function() {
    Route::get('/admin', [AdminController::class, 'index']);
});
Route::get('/teams', [TeamController::class, 'index'])->name('teams');

Route::get('/k-w', function () {
    return view('komendeWedstrijden');
});
Route::get('/leaderbord', function () {
    return view('leaderbord');
});
Route::get('/creategame', function () {
    return view('createGame');
});
