<?php

use App\Actions\Fortify\CreateNewUser;
use App\Http\Controllers\AdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/registerAdmin', function () {
        return view('auth.registerAdmin');
    })->name('registerAdmin');

    Route::post('/registerAdmin', function (Request $request, CreateNewUser $createNewUser) {
        $createNewUser->create($request->all());

        return redirect('/')->with('status', 'Het account is aangemaakt.');
    })->name('registerAdmin.store');

    Route::get('/admin', [AdminController::class, 'index']);
});

// -_-
