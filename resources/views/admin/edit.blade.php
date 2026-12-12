@extends('layouts.app')
@section('title', $game ? 'Edit game' : 'Add game')
@section('content')
<main id="main" class="pt-32 pb-24">
<div class="mx-auto max-w-[1100px] px-6 lg:px-10">
<header class="mb-8 border-b border-white/10 pb-6">
<a href="{{ route('admin.index') }}" class="text-xs uppercase text-mute">&larr; Back to games</a>
<h1 class="mt-2 font-display text-3xl font-medium">{{ $game ? 'Edit game' : 'Add game' }}</h1>
</header>

@if($errors->any())
<div class="mb-6 rounded-xl border border-danger/30 bg-danger/10 px-4 py-3 text-sm text-danger">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>
@endif

<form method="post" action="{{ $game ? route('admin.games.update', $game) : route('admin.games.store') }}" class="grid gap-8 lg:grid-cols-[1fr_300px]">
@csrf
@if($game) @method('PUT') @endif
<div class="space-y-5">
<div class="grid gap-5 sm:grid-cols-2">
<div><label class="text-xs text-mute">Title</label><input class="w-full rounded-lg border border-white/10 bg-ink px-3 py-2" name="title" value="{{ old('title', $game->title ?? '') }}" required></div>
<div><label class="text-xs text-mute">Slug</label><input class="w-full rounded-lg border border-white/10 bg-ink px-3 py-2" name="slug" value="{{ old('slug', $game->slug ?? '') }}" placeholder="auto from title"></div>
</div>
<div><label class="text-xs text-mute">Tagline</label><input class="w-full rounded-lg border border-white/10 bg-ink px-3 py-2" name="tagline" value="{{ old('tagline', $game->tagline ?? '') }}" required></div>
<div><label class="text-xs text-mute">Description</label><textarea class="min-h-32 w-full rounded-lg border border-white/10 bg-ink px-3 py-2" name="description" required>{{ old('description', $game->description ?? '') }}</textarea></div>
<div class="grid gap-5 sm:grid-cols-2">
<div><label class="text-xs text-mute">Genre</label><input class="w-full rounded-lg border border-white/10 bg-ink px-3 py-2" name="genre" value="{{ old('genre', $game->genre ?? '') }}" required></div>
<div><label class="text-xs text-mute">Release date</label><input class="w-full rounded-lg border border-white/10 bg-ink px-3 py-2" type="date" name="release_date" value="{{ old('release_date', isset($game) ? $game->release_date->format('Y-m-d') : date('Y-m-d')) }}" required></div>
</div>
<div>
<label class="text-xs text-mute">Platforms</label>
<div class="flex flex-wrap gap-2">
@php $sel = old('platform', isset($game) ? $game->platforms() : ['PC']); @endphp
@foreach($platforms as $p)
<label class="flex items-center gap-2 rounded-full border border-white/10 px-4 py-2 text-sm"><input type="checkbox" name="platform[]" value="{{ $p }}" @checked(in_array($p, $sel))>{{ $p }}</label>
@endforeach
</div>
</div>
<div class="grid gap-5 sm:grid-cols-2">
<div><label class="text-xs text-mute">Developer</label><input class="w-full rounded-lg border border-white/10 bg-ink px-3 py-2" name="developer" value="{{ old('developer', $game->developer ?? '') }}" required></div>
<div><label class="text-xs text-mute">Publisher</label><input class="w-full rounded-lg border border-white/10 bg-ink px-3 py-2" name="publisher" value="{{ old('publisher', $game->publisher ?? '') }}" required></div>
</div>
<div class="grid gap-5 sm:grid-cols-3">
<div><label class="text-xs text-mute">Price (IDR)</label><input class="w-full rounded-lg border border-white/10 bg-ink px-3 py-2" type="number" name="price" value="{{ old('price', $game->price ?? 0) }}" min="0" required></div>
<div><label class="text-xs text-mute">Discount %</label><input class="w-full rounded-lg border border-white/10 bg-ink px-3 py-2" type="number" name="discount_percent" value="{{ old('discount_percent', $game->discount_percent ?? 0) }}" min="0" max="90"></div>
<div><label class="text-xs text-mute">Rating</label><input class="w-full rounded-lg border border-white/10 bg-ink px-3 py-2" type="number" name="rating" value="{{ old('rating', $game->rating ?? 0) }}" min="0" max="10" step="0.1"></div>
</div>
<div class="grid gap-5 sm:grid-cols-3">
<div><label class="text-xs text-mute">Accent</label><input class="h-12 w-full" type="color" name="accent" value="{{ old('accent', $game->accent ?? '#d4ff3f') }}"></div>
<div><label class="text-xs text-mute">Background</label><input class="h-12 w-full" type="color" name="accent2" value="{{ old('accent2', $game->accent2 ?? '#0b0d10') }}"></div>
<div class="flex items-end"><label class="flex items-center gap-2 text-sm"><input type="checkbox" name="featured" value="1" @checked(old('featured', $game->featured ?? false))> Featured</label></div>
</div>
</div>
<aside class="space-y-4">
<button class="w-full rounded-full bg-acid px-6 py-3 font-medium text-ink" type="submit">{{ $game ? 'Save changes' : 'Create game' }}</button>
<a href="{{ route('admin.index') }}" class="block w-full rounded-full border border-white/10 px-6 py-3 text-center">Cancel</a>
</aside>
</form>
</div>
</main>
@endsection
