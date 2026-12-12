<?php

use App\Models\Game;

if (! function_exists('rupiah')) {
    function rupiah(int $n): string
    {
        return 'Rp'.number_format($n, 0, ',', '.');
    }
}

if (! function_exists('cover_style')) {
    function cover_style(Game $game): string
    {
        return $game->coverStyle();
    }
}

if (! function_exists('cart_count')) {
    function cart_count(): int
    {
        return (int) array_sum(session('cart', []));
    }
}
