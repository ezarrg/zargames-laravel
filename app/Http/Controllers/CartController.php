<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $games = collect();
        $subtotal = 0;
        $savings = 0;

        if (! empty($cart)) {
            $games = Game::whereIn('id', array_keys($cart))->get();
            foreach ($games as $g) {
                $subtotal += $g->effectivePrice();
                $savings += (int) $g->price - $g->effectivePrice();
            }
        }

        return view('cart', compact('games', 'subtotal', 'savings'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'action' => 'required|in:add,buy_now',
            'game_id' => 'required|integer|exists:games,id',
        ]);

        $game = Game::findOrFail($data['game_id']);
        $user = $request->user();

        if ($user && $user->owns($game->id)) {
            return redirect()->route('game.show', $game->slug)
                ->with('error', 'You already own '.$game->title.'.');
        }

        $cart = $request->session()->get('cart', []);

        if ($data['action'] === 'buy_now') {
            $cart = [$game->id => 1];
            $request->session()->put('cart', $cart);
            return $user
                ? redirect()->route('checkout.show')
                : redirect()->route('login');
        }

        $cart[$game->id] = 1;
        $request->session()->put('cart', $cart);

        return redirect()->route('game.show', $game->slug)
            ->with('success', $game->title.' added to cart.');
    }

    public function remove(Request $request)
    {
        $data = $request->validate(['game_id' => 'required|integer']);
        $cart = $request->session()->get('cart', []);
        unset($cart[$data['game_id']]);
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Removed from cart.');
    }

    public function clear(Request $request)
    {
        $request->session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Cart cleared.');
    }
}
