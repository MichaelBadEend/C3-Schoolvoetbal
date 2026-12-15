<?php

use App\Actions\Fortify\CreateNewUser;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CoachController;
use App\Http\Controllers\MatchesController;
use Illuminate\Http\Request;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MatchesController::class, 'home']);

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

    Route::resource('/admin', AdminController::class);
});

Route::middleware(['auth', 'coach'])->group(function() {
    Route::get('/coach', [CoachController::class, 'createTeam']);
});

Route::get('/teams', [TeamController::class, 'index'])->name('teams');
Route::get('/teams/{team}/edit', [TeamController::class, 'edit'])->name('teams.edit');
Route::put('/teams/{team}', [TeamController::class, 'update'])->name('teams.update');
//Route::put('/teams/{team}', [TeamController::class, 'deletePlayer'])->name('teams.deletePlayer');


Route::get('/comingGames', [MatchesController::class, 'index']);
Route::get('/leaderbord', [TeamController::class, 'leaderboard'])->name('leaderbord');
Route::get('/creategame', function () {
    return view('createGame');
});

Route::resource('/coach', CoachController::class);
// -_-
//whitewolf69!
