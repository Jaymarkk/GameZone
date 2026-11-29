<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GameController extends Controller
{
    // SHOW ALL GAMES
    public function index(Request $request)
    {
        $search = $request->input('search');

        $games = Game::when($search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                      ->orWhere('category', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalGames = Game::count();

        return view('admin.games', compact('games', 'totalGames', 'search'));
    }

    // SHOW ADD GAME FORM
    public function create()
    {
        return view('admin.games-create');
    }

    // SAVE NEW GAME
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'game_url' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('games', 'public');
        }

        Game::create($validated);

        return redirect()
            ->route('admin.games.index')
            ->with('success', 'Game added successfully!');
    }

    // SHOW EDIT GAME FORM
    public function edit(Game $game)
    {
        return view('admin.games-edit', compact('game'));
    }

    // UPDATE GAME
    public function update(Request $request, Game $game)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'game_url' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        if ($request->hasFile('image')) {

            if ($game->image) {
                Storage::disk('public')->delete($game->image);
            }

            $validated['image'] = $request->file('image')->store('games', 'public');
        }

        $game->update($validated);

        return redirect()
            ->route('admin.games.index')
            ->with('success', 'Game updated successfully!');
    }

    // DELETE GAME
    public function destroy(Game $game)
    {
        if ($game->image) {
            Storage::disk('public')->delete($game->image);
        }

        $game->delete();

        return redirect()
            ->route('admin.games.index')
            ->with('success', 'Game deleted successfully!');
    }
}