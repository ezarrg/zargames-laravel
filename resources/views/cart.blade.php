@extends('layouts.app')
@section('title', 'Cart')
@section('content')
<main id="main" class="pt-32 pb-24">
<div class="mx-auto max-w-[1100px] px-6 lg:px-10">
<header class="mb-10">
<p class="mb-2 text-xs uppercase tracking-[0.2em] text-acid">{{ __('app.cart.tag') }}</p>
<h1 class="font-display text-5xl font-medium">{{ __('app.cart.title') }}</h1>
</header>

@if($games->isEmpty())
<div class="rounded-2xl border border-white/10 p-16 text-center">
<h2 class="font-display text-2xl">{{ __('app.cart.empty') }}</h2>
<p class="mt-2 text-mute">{{ __('app.cart.emptyhint') }}</p>
<a href="{{ route('catalog.index') }}" class="mt-8 inline-block rounded-full bg-acid px-6 py-3 font-medium text-ink">{{ __('app.cart.browse') }}</a>
</div>
@else
<div class="grid gap-8 lg:grid-cols-[1fr_360px]">
<div class="space-y-3">
@foreach($games as $game)
<div class="flex items-center gap-4 rounded-2xl border border-white/10 p-4">
<div class="min-w-0 flex-1">
<a href="{{ route('game.show', $game->slug) }}" class="font-display text-lg">{{ $game->title }}</a>
<p class="text-xs text-mute">{{ $game->genre }}</p>
<span class="mt-1 block">{{ rupiah($game->effectivePrice()) }}</span>
</div>
<form method="post" action="{{ route('cart.remove') }}">@csrf
<input type="hidden" name="game_id" value="{{ $game->id }}">
<button class="text-sm text-danger">{{ __('app.cart.remove') }}</button>
</form>
</div>
@endforeach
<div class="flex justify-between pt-2">
<a href="{{ route('catalog.index') }}" class="text-sm text-mute">{{ __('app.cart.continue') }}</a>
<form method="post" action="{{ route('cart.clear') }}">@csrf<button class="text-sm text-mute">{{ __('app.cart.clear') }}</button></form>
</div>
</div>

<aside>
<div class="rounded-2xl border border-white/10 p-6">
<h2 class="font-display text-xl">{{ __('app.cart.summary') }}</h2>
<dl class="mt-5 space-y-3 text-sm">
<div class="flex justify-between"><dt class="text-mute">{{ __('app.cart.subtotal') }}</dt><dd>{{ rupiah($subtotal + $savings) }}</dd></div>
@if($savings > 0)<div class="flex justify-between"><dt class="text-mute">{{ __('app.cart.discount') }}</dt><dd class="text-acid">-{{ rupiah($savings) }}</dd></div>@endif
<div class="flex justify-between"><dt class="text-mute">{{ __('app.cart.delivery') }}</dt><dd class="text-acid">{{ __('app.cart.instant') }}</dd></div>
<div class="flex justify-between border-t border-white/10 pt-3 text-base"><dt>{{ __('app.cart.total') }}</dt><dd class="font-display text-xl">{{ rupiah($subtotal) }}</dd></div>
</dl>
<a href="{{ route('checkout.show') }}" class="mt-6 block rounded-full bg-acid px-6 py-3 text-center font-medium text-ink">{{ __('app.cart.checkout') }}</a>
<p class="mt-3 text-center text-xs text-mute">{{ __('app.cart.note') }}</p>
</div>
</aside>
</div>
@endif
</div>
</main>
@endsection
