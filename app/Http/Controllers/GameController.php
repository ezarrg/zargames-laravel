<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function show(Request $request, string $slug)
    {
        $game = Game::where('slug', $slug)->first();

        if (! $game) {
            abort(404);
        }

        $related = Game::where('genre', $game->genre)
            ->where('id', '!=', $game->id)
            ->orderByDesc('rating')
            ->limit(3)
            ->get();

        $owned = $request->user() ? $request->user()->owns($game->id) : false;

        return view('game', compact('game', 'related', 'owned'));
    }
}
