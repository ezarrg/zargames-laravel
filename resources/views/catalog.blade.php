@extends('layouts.app')
@section('title', 'Catalog')
@section('content')
<main id="main" class="pt-32 pb-24">
<div class="mx-auto max-w-[1400px] px-6 lg:px-10">
<header class="mb-8">
<p class="mb-2 text-xs uppercase tracking-[0.2em] text-acid">{{ __('app.catalog.tag') }}</p>
<h1 class="font-display text-5xl font-medium">{{ __('app.catalog.title') }}</h1>
<p class="mt-2 text-sm text-mute">{{ $games->count() }} {{ __('app.catalog.found') }}</p>
</header>

<form method="get" action="{{ route('catalog.index') }}" class="mb-8 flex flex-wrap items-center gap-3 rounded-2xl border border-white/10 p-4">
<input class="rounded-lg border border-white/10 bg-ink px-3 py-2" type="search" name="q" value="{{ $q }}" placeholder="{{ __('app.catalog.search') }}">
<select name="genre" class="rounded-lg border border-white/10 bg-ink px-3 py-2">
<option value="">{{ __('app.catalog.allgenres') }}</option>
@foreach($genres as $g)<option value="{{ $g }}" @selected($genre === $g)>{{ $g }}</option>@endforeach
</select>
<select name="platform" class="rounded-lg border border-white/10 bg-ink px-3 py-2">
<option value="">{{ __('app.catalog.allplatforms') }}</option>
@foreach($platforms as $p)<option value="{{ $p }}" @selected($platform === $p)>{{ $p }}</option>@endforeach
</select>
<select name="sort" class="rounded-lg border border-white/10 bg-ink px-3 py-2">
<option value="featured" @selected($sort==='featured')>{{ __('app.catalog.sort.featured') }}</option>
<option value="new" @selected($sort==='new')>{{ __('app.catalog.sort.new') }}</option>
<option value="discount" @selected($sort==='discount')>{{ __('app.catalog.sort.discount') }}</option>
<option value="price_low" @selected($sort==='price_low')>{{ __('app.catalog.sort.pricelow') }}</option>
<option value="price_high" @selected($sort==='price_high')>{{ __('app.catalog.sort.pricehigh') }}</option>
<option value="rating" @selected($sort==='rating')>{{ __('app.catalog.sort.rating') }}</option>
</select>
<button class="rounded-full bg-acid px-5 py-2 text-sm font-medium text-ink">{{ __('app.catalog.filter') }}</button>
<a href="{{ route('catalog.index') }}" class="text-sm text-mute">{{ __('app.catalog.clear') }}</a>
</form>

@if($games->isEmpty())
<div class="rounded-2xl border border-white/10 p-16 text-center">
<h2 class="font-display text-2xl">{{ __('app.catalog.empty') }}</h2>
<p class="mt-2 text-mute">{{ __('app.catalog.emptyhint') }}</p>
<a href="{{ route('catalog.index') }}" class="mt-6 inline-block rounded-full border border-white/10 px-5 py-2">{{ __('app.catalog.reset') }}</a>
</div>
@else
<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
@foreach($games as $game)
@include('partials.cover', ['game' => $game])
@endforeach
</div>
@endif
</div>
</main>
@endsection
