<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\PlayerController;
use App\Http\Controllers\Admin\GameController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// PLAYER LOBBY
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // GAME LIBRARY
    Route::get('/games', function () {
        return view('games');
    })->name('games');

    // SNAKE GAME
    Route::get('/snake-game', function () {
        return view('games.snake');
    })->name('snake.game');

    // TRAFFIC BIKE RACING
    Route::get('/traffic-bike-racing', function () {
        return view('games.racing');
    })->name('racing.game');

    // BATTLE ARENA
    Route::get('/battle-arena', function () {
        return view('games.action');
    })->name('action.game');

    // LEADERBOARD
    Route::get('/leaderboard', function () {
        return view('leaderboard');
    })->name('leaderboard');

    // OFFROAD MADNESS
    Route::get('/offroad-madness', function () {
        return view('games.offroad');
    })->name('offroad.game');


    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// ADMIN ROUTES
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // ADMIN DASHBOARD
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // PLAYERS
        Route::get('/players', [PlayerController::class, 'index'])
            ->name('players.index');

        Route::delete('/players/{player}', [PlayerController::class, 'destroy'])
            ->name('players.destroy');

        // GAMES CRUD
        Route::resource('games', GameController::class);

        // ADMIN LEADERBOARD
        Route::get('/leaderboard', function () {
            return view('admin.leaderboard');
        })->name('leaderboard');
    });

require __DIR__.'/auth.php';
