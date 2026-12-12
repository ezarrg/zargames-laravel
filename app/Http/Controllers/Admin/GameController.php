<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GameController extends Controller
{
    private const PLATFORMS = ['PC', 'PS5', 'XBOX', 'SWITCH'];

    public function create()
    {
        $game = null;
        $platforms = self::PLATFORMS;
        return view('admin.edit', compact('game', 'platforms'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Game::create($data);

        return redirect()->route('admin.index')->with('success', 'Game created.');
    }

    public function edit(Game $game)
    {
        $platforms = self::PLATFORMS;
        return view('admin.edit', compact('game', 'platforms'));
    }

    public function update(Request $request, Game $game)
    {
        $data = $this->validated($request, $game);
        $game->update($data);

        return redirect()->route('admin.index')->with('success', 'Game updated.');
    }

    public function destroy(Game $game)
    {
        $title = $game->title;
        $game->delete();

        return redirect()->route('admin.index')->with('success', 'Deleted '.$title.'.');
    }

    private function validated(Request $request, ?Game $game = null): array
    {
        $request->merge([
            'slug' => Str::slug($request->input('slug') ?: $request->input('title', '')),
            'platform' => implode(',', array_intersect((array) $request->input('platform', []), self::PLATFORMS)),
            'featured' => $request->boolean('featured') ? 1 : 0,
        ]);

        $data = $request->validate([
            'title' => 'required|string|max:160',
            'slug' => 'required|string|max:160|unique:games,slug'.($game ? ','.$game->id : ''),
            'tagline' => 'required|string|max:220',
            'description' => 'required|string',
            'genre' => 'required|string|max:60',
            'platform' => 'required|string',
            'developer' => 'required|string|max:120',
            'publisher' => 'required|string|max:120',
            'release_date' => 'required|date',
            'price' => 'required|integer|min:0',
            'discount_percent' => 'nullable|integer|min:0|max:90',
            'rating' => 'nullable|numeric|min:0|max:10',
            'accent' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'accent2' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'featured' => 'integer',
        ]);

        $data['discount_percent'] = (int) ($data['discount_percent'] ?? 0);
        $data['rating'] = (float) ($data['rating'] ?? 0);
        $data['accent'] = $data['accent'] ?? '#d4ff3f';
        $data['accent2'] = $data['accent2'] ?? '#0b0d10';

        return $data;
    }
}
