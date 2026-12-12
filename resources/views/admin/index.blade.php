@extends('layouts.app')
@section('title', 'Admin')
@section('content')
<main id="main" class="pt-32 pb-24">
<div class="mx-auto max-w-[1300px] px-6 lg:px-10">
<header class="mb-8 flex flex-wrap items-center justify-between gap-4 border-b border-white/10 pb-6">
<div>
<a href="{{ route('home') }}" class="text-xs uppercase text-mute">&larr; Back to store</a>
<h1 class="mt-2 font-display text-3xl font-medium">Admin panel</h1>
</div>
<span class="text-sm text-mute">{{ auth()->user()->name }}</span>
</header>

<div class="mb-10 grid grid-cols-2 gap-px overflow-hidden rounded-2xl border border-white/10 bg-white/[0.06] lg:grid-cols-4">
@foreach(['Games' => $stats['games'], 'Users' => $stats['users'], 'Orders' => $stats['orders'], 'Revenue' => rupiah($stats['revenue'])] as $label => $val)
<div class="bg-ink px-6 py-6"><div class="font-display text-2xl">{{ $val }}</div><div class="mt-1 text-xs uppercase text-mute">{{ $label }}</div></div>
@endforeach
</div>

<div class="mb-4 flex items-center justify-between">
<h2 class="font-display text-xl">Games</h2>
<a href="{{ route('admin.games.create') }}" class="rounded-full bg-acid px-5 py-2.5 text-xs font-medium text-ink">+ Add game</a>
</div>

<div class="overflow-x-auto rounded-2xl border border-white/10">
<table class="w-full text-left text-sm">
<thead class="bg-ink-2 text-xs uppercase text-mute"><tr>
<th class="px-4 py-3">Title</th><th class="px-4 py-3">Genre</th><th class="px-4 py-3">Platforms</th><th class="px-4 py-3">Price</th><th class="px-4 py-3">Disc.</th><th class="px-4 py-3">Featured</th><th class="px-4 py-3 text-right">Actions</th>
</tr></thead>
<tbody class="divide-y divide-white/5">
@foreach($games as $game)
<tr>
<td class="px-4 py-3 font-medium">{{ $game->title }}</td>
<td class="px-4 py-3 text-mute">{{ $game->genre }}</td>
<td class="px-4 py-3 text-mute">{{ $game->platform }}</td>
<td class="px-4 py-3">{{ rupiah($game->price) }}</td>
<td class="px-4 py-3">{{ $game->discount_percent }}%</td>
<td class="px-4 py-3">{{ $game->featured ? 'Yes' : 'No' }}</td>
<td class="px-4 py-3 text-right">
<a href="{{ route('admin.games.edit', $game) }}" class="text-acid">Edit</a>
<form method="post" action="{{ route('admin.games.destroy', $game) }}" class="inline" onsubmit="return confirm('Delete this game?');">@csrf @method('DELETE')
<button class="ml-3 text-danger">Delete</button>
</form>
</td>
</tr>
@endforeach
</tbody>
</table>
</div>
</div>
</main>
@endsection
