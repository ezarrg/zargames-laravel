<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LibraryController extends Controller
{
    public function index(Request $request)
    {
        $items = $request->user()
            ->library()
            ->with('game')
            ->orderByDesc('acquired_at')
            ->get();

        $justOrdered = $request->has('order');

        return view('library', compact('items', 'justOrdered'));
    }
}
