@extends('layouts.app')
@section('title', 'My library')
@section('content')
<main id="main" class="pt-32 pb-24">
<div class="mx-auto max-w-[1200px] px-6 lg:px-10">
<header class="mb-10 flex flex-wrap items-end justify-between gap-4">
<div>
<p class="mb-2 text-xs uppercase tracking-[0.2em] text-acid">{{ __('app.library.tag') }}</p>
<h1 class="font-display text-5xl font-medium">{{ __('app.library.title') }}</h1>
</div>
<p class="text-sm text-mute"><span class="text-bone">{{ $items->count() }}</span> {{ __('app.library.owned') }}</p>
</header>

@if($justOrdered)
<div class="mb-6 rounded-xl border border-acid/30 bg-acid/10 px-4 py-3 text-sm text-acid">{{ __('app.library.confirmed') }}</div>
@endif

@if($items->isEmpty())
<div class="rounded-2xl border border-white/10 p-16 text-center">
<h2 class="font-display text-2xl">{{ __('app.library.empty') }}</h2>
<p class="mt-2 text-mute">{{ __('app.library.emptyhint') }}</p>
<a href="{{ route('catalog.index') }}" class="mt-8 inline-block rounded-full bg-acid px-6 py-3 font-medium text-ink">{{ __('app.library.find') }}</a>
</div>
@else
<div class="space-y-3">
@foreach($items as $item)
<div class="flex flex-col gap-4 rounded-2xl border border-white/10 p-4 sm:flex-row sm:items-center">
<div class="min-w-0 flex-1">
<a href="{{ route('game.show', $item->game->slug) }}" class="font-display text-xl">{{ $item->game->title }}</a>
<p class="text-xs text-mute">{{ $item->game->genre }}</p>
<p class="mt-1 text-xs text-mute">{{ __('app.library.acquired') }} {{ $item->acquired_at->format('d M Y') }}</p>
</div>
<div class="sm:text-right">
<span class="text-xs text-mute">{{ __('app.library.license') }}</span>
<code class="ml-2 rounded-lg border border-white/10 px-3 py-2 text-sm text-acid">{{ $item->license_key }}</code>
</div>
</div>
@endforeach
</div>
@endif
</div>
</main>
@endsection
