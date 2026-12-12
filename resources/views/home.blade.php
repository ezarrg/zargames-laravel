@extends('layouts.app')
@section('title', 'Licensed games, verified keys')
@section('content')
<main id="main">
<section class="pt-36 pb-16">
<div class="mx-auto max-w-[1400px] px-6 lg:px-10">
<h1 class="font-display text-5xl font-medium lg:text-7xl">{{ __('app.hero.line1') }} {{ __('app.hero.line2') }} <span class="text-acid">{{ __('app.hero.line3') }}</span></h1>
<p class="mt-6 max-w-xl text-lg text-mute">{{ __('app.hero.desc') }}</p>
<div class="mt-8 flex gap-3">
<a href="{{ route('catalog.index') }}" class="rounded-full bg-acid px-6 py-3 font-medium text-ink">{{ __('app.hero.browse') }}</a>
<a href="{{ route('catalog.index', ['sort' => 'discount']) }}" class="rounded-full border border-white/10 px-6 py-3">{{ __('app.hero.deals') }}</a>
</div>
</div>
</section>

<section class="mx-auto max-w-[1400px] px-6 py-12 lg:px-10">
<h2 class="mb-6 font-display text-3xl">{{ __('app.featured.title') }}</h2>
<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
@foreach($featured as $game)
@include('partials.cover', ['game' => $game])
@endforeach
</div>
</section>

@if($deals->count())
<section class="mx-auto max-w-[1400px] px-6 py-12 lg:px-10">
<h2 class="mb-6 font-display text-3xl">{{ __('app.deals.title') }} <span class="text-acid">{{ __('app.deals.title2') }}</span></h2>
<div class="grid gap-4 sm:grid-cols-3">
@foreach($deals as $game)
@include('partials.cover', ['game' => $game])
@endforeach
</div>
</section>
@endif

<section class="mx-auto max-w-[1400px] px-6 py-12 lg:px-10">
<h2 class="mb-6 font-display text-3xl">{{ __('app.genres.title') }}</h2>
<div class="flex flex-wrap gap-3">
@foreach($genres as $gn)
<a href="{{ route('catalog.index', ['genre' => $gn->genre]) }}" class="rounded-full border border-white/10 px-5 py-3">{{ $gn->genre }} <span class="text-mute">{{ $gn->c }}</span></a>
@endforeach
</div>
</section>

<section class="mx-auto max-w-[1400px] px-6 py-12 lg:px-10">
<h2 class="mb-6 font-display text-3xl">{{ __('app.new.title') }}</h2>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
@foreach($newest as $game)
<a href="{{ route('game.show', $game->slug) }}" class="flex items-center gap-4 rounded-xl border border-white/10 p-3">
<div class="min-w-0"><h3 class="truncate font-display">{{ $game->title }}</h3><p class="text-xs text-mute">{{ $game->genre }}</p><span class="text-sm">{{ rupiah($game->effectivePrice()) }}</span></div>
</a>
@endforeach
</div>
</section>
</main>
@endsection
