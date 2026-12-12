<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'games' => Game::count(),
            'users' => User::count(),
            'orders' => Order::count(),
            'revenue' => (int) Order::sum('total'),
        ];

        $games = Game::orderByDesc('id')->get();

        return view('admin.index', compact('stats', 'games'));
    }
}
