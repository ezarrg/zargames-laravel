<?php

namespace App\Http\Controllers;

use App\Models\Game;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Game::where('featured', true)->orderByDesc('rating')->limit(4)->get();
        $newest = Game::orderByDesc('release_date')->limit(8)->get();
        $deals = Game::where('discount_percent', '>', 0)->orderByDesc('discount_percent')->limit(3)->get();
        $genres = Game::selectRaw('genre, COUNT(*) as c')->groupBy('genre')->orderByDesc('c')->orderBy('genre')->get();

        return view('home', compact('featured', 'newest', 'deals', 'genres'));
    }
}
