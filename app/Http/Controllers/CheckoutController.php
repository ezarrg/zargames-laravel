<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\LibraryItem;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function show(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('catalog.index')->with('error', 'Your cart is empty.');
        }

        $games = Game::whereIn('id', array_keys($cart))->get();
        $total = $games->sum(fn ($g) => $g->effectivePrice());

        return view('checkout', compact('games', 'total'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'method' => 'required|in:card,ewallet,bank',
        ]);

        $cart = $request->session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('catalog.index')->with('error', 'Your cart is empty.');
        }

        $user = $request->user();
        $games = Game::whereIn('id', array_keys($cart))->get();
        $total = $games->sum(fn ($g) => $g->effectivePrice());

        try {
            $order = DB::transaction(function () use ($user, $games, $total) {
                $order = Order::create([
                    'user_id' => $user->id,
                    'total' => $total,
                    'status' => 'paid',
                ]);

                foreach ($games as $game) {
                    $order->items()->create([
                        'game_id' => $game->id,
                        'price' => $game->effectivePrice(),
                    ]);

                    LibraryItem::firstOrCreate(
                        ['user_id' => $user->id, 'game_id' => $game->id],
                        ['license_key' => $this->generateKey()]
                    );
                }

                return $order;
            });
        } catch (\Throwable $e) {
            return back()->with('error', 'Checkout failed. Please try again.');
        }

        $request->session()->forget('cart');

        return redirect()->route('library.index', ['order' => $order->id])
            ->with('success', 'Order confirmed. Your keys are in your library.');
    }

    private function generateKey(): string
    {
        return strtoupper(Str::random(8)).'-'.strtoupper(Str::random(8)).'-'.strtoupper(Str::random(8));
    }
}
