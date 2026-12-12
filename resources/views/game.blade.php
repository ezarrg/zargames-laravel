@extends('layouts.app')
@section('title', $game->title)
@section('content')
<main id="main" class="pt-28 pb-24">
<div class="mx-auto max-w-[1400px] px-6 lg:px-10">
<nav class="mb-8 text-xs text-mute"><a href="{{ route('home') }}">{{ __('app.game.home') }}</a> / <a href="{{ route('catalog.index') }}">{{ __('app.nav.catalog') }}</a> / <span class="text-bone">{{ $game->title }}</span></nav>

<div class="grid gap-10 lg:grid-cols-[420px_1fr] lg:gap-16">
<div>
<div class="cover aspect-[3/4] overflow-hidden rounded-3xl border border-white/10" style="{{ cover_style($game) }}">
<div class="flex h-full flex-col justify-between p-8">
<div class="flex items-center justify-between">
<span class="rounded-full bg-black/30 px-2 py-0.5 text-xs text-white/80">{{ $game->genre }}</span>
@if($game->discount_percent > 0)<span class="rounded-full bg-acid px-2.5 py-1 text-xs font-bold text-ink">-{{ $game->discount_percent }}%</span>@endif
</div>
<div>
<h1 class="cover-title text-5xl text-white">{{ $game->title }}</h1>
<p class="mt-3 text-sm text-white/70">{{ $game->tagline }}</p>
</div>
</div>
</div>
</div>

<div>
<div class="flex flex-wrap gap-2">
@foreach($game->platforms() as $p)<span class="rounded-full border border-white/10 px-3 py-1 text-xs">{{ $p }}</span>@endforeach
<span class="rounded-full border border-acid/30 px-3 py-1 text-xs text-acid">{{ number_format($game->rating, 1) }}</span>
</div>
<h2 class="mt-6 font-display text-5xl font-medium">{{ $game->title }}</h2>
<p class="mt-4 text-lg text-mute">{{ $game->tagline }}</p>

<div class="mt-8 rounded-2xl border border-white/10 p-6">
<div class="flex items-baseline gap-3">
<span class="font-display text-4xl">{{ rupiah($game->effectivePrice()) }}</span>
@if($game->discount_percent > 0)<span class="text-lg text-mute line-through">{{ rupiah($game->price) }}</span><span class="rounded-full bg-acid/15 px-2 py-1 text-xs text-acid">{{ __('app.game.save') }} {{ $game->discount_percent }}%</span>@endif
</div>
<p class="mt-2 text-xs text-mute">{{ __('app.game.licensed') }}</p>
<div class="mt-6 flex flex-wrap gap-3">
@if($owned)
<a href="{{ route('library.index') }}" class="rounded-full border border-white/10 px-6 py-3">{{ __('app.game.owned') }}</a>
@else
<form method="post" action="{{ route('cart.store') }}">@csrf
<input type="hidden" name="action" value="add"><input type="hidden" name="game_id" value="{{ $game->id }}">
<button class="rounded-full bg-acid px-6 py-3 font-medium text-ink">{{ __('app.game.addcart') }}</button>
</form>
<form method="post" action="{{ route('cart.store') }}">@csrf
<input type="hidden" name="action" value="buy_now"><input type="hidden" name="game_id" value="{{ $game->id }}">
<button class="rounded-full border border-white/10 px-6 py-3">{{ __('app.game.buynow') }}</button>
</form>
@endif
</div>
</div>

<div class="mt-10">
<h3 class="mb-3 font-display text-xl">{{ __('app.game.about') }}</h3>
<p class="leading-relaxed text-mute">{!! nl2br(e($game->description)) !!}</p>
</div>

<div class="mt-10 grid gap-px overflow-hidden rounded-2xl border border-white/10 bg-white/[0.06] sm:grid-cols-2">
@foreach(['developer' => $game->developer, 'publisher' => $game->publisher, 'genre' => $game->genre, 'release' => $game->release_date->format('d M Y'), 'platforms' => implode(' Â· ', $game->platforms()), 'delivery' => __('app.game.deliveryval')] as $k => $v)
<div class="bg-ink px-5 py-4"><dt class="text-xs uppercase text-mute">{{ __('app.game.'.$k) }}</dt><dd class="mt-1 text-sm">{{ $v }}</dd></div>
@endforeach
</div>
</div>
</div>
</div>

@if($related->count())
<section class="mx-auto mt-24 max-w-[1400px] px-6 lg:px-10">
<h2 class="mb-8 font-display text-3xl">{{ __('app.game.more') }} {{ $game->genre }}</h2>
<div class="grid gap-4 sm:grid-cols-3">@foreach($related as $g)@include('partials.cover', ['game' => $g])@endforeach</div>
</section>
@endif
</main>
@endsection
