<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $genre = trim((string) $request->query('genre', ''));
        $platform = trim((string) $request->query('platform', ''));
        $q = trim((string) $request->query('q', ''));
        $sort = (string) $request->query('sort', 'featured');

        $query = Game::query();

        if ($genre !== '') {
            $query->where('genre', $genre);
        }
        if ($platform !== '') {
            $query->whereRaw('FIND_IN_SET(?, platform)', [$platform]);
        }
        if ($q !== '') {
            $like = '%'.$q.'%';
            $query->where(function ($w) use ($like) {
                $w->where('title', 'like', $like)
                  ->orWhere('developer', 'like', $like)
                  ->orWhere('tagline', 'like', $like);
            });
        }

        $orderMap = [
            'featured' => ['featured', 'desc', 'rating', 'desc'],
            'new' => ['release_date', 'desc'],
            'price_low' => ['price', 'asc'],
            'price_high' => ['price', 'desc'],
            'discount' => ['discount_percent', 'desc', 'rating', 'desc'],
            'rating' => ['rating', 'desc'],
        ];
        $order = $orderMap[$sort] ?? $orderMap['featured'];
        for ($i = 0; $i < count($order); $i += 2) {
            $query->orderBy($order[$i], $order[$i + 1]);
        }

        $games = $query->get();
        $genres = Game::distinct()->orderBy('genre')->pluck('genre');
        $platforms = ['PC', 'PS5', 'XBOX', 'SWITCH'];

        return view('catalog', compact('games', 'genres', 'platforms', 'genre', 'platform', 'q', 'sort'));
    }
}
