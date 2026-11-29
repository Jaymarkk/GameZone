<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Game;

class DashboardController extends Controller
{
    public function index()
    {
        // TOTAL PLAYERS
        $totalPlayers = User::where('role', 'player')->count();

        // TOTAL GAMES
        $totalGames = Game::count();

        // ACTIVE GAMES
        $activeGames = Game::where('status', 'active')->count();

        // INACTIVE GAMES
        $inactiveGames = Game::where('status', 'inactive')->count();

        // TOTAL ADMINISTRATORS
        $totalAdmins = User::where('role', 'admin')->count();

        // RECENT GAMES
        $recentGames = Game::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalPlayers',
            'totalGames',
            'activeGames',
            'inactiveGames',
            'totalAdmins',
            'recentGames'
        ));
    }
}