<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $players = User::where('role', 'player')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalPlayers = User::where('role', 'player')->count();

        return view('admin.players', compact('players', 'totalPlayers', 'search'));
    }

    public function destroy(User $player)
    {
        if ($player->role !== 'player') {
            abort(403, 'Only player accounts can be deleted here.');
        }

        $player->delete();

        return redirect()
            ->route('admin.players.index')
            ->with('success', 'Player account deleted successfully.');
    }
}