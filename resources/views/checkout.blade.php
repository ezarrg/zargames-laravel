@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
<main id="main" class="pt-32 pb-24">
<div class="mx-auto max-w-[1100px] px-6 lg:px-10">
<header class="mb-10">
<p class="mb-2 text-xs uppercase tracking-[0.2em] text-acid">{{ __('app.checkout.tag') }}</p>
<h1 class="font-display text-5xl font-medium">{{ __('app.checkout.title') }}</h1>
</header>

@if($errors->any())
<div class="mb-6 rounded-xl border border-danger/30 bg-danger/10 px-4 py-3 text-sm text-danger">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>
@endif

<form method="post" action="{{ route('checkout.process') }}" class="grid gap-8 lg:grid-cols-[1fr_360px]">
@csrf
<div class="space-y-6">
<div class="rounded-2xl border border-white/10 p-6">
<h2 class="mb-4 font-display text-lg">{{ __('app.checkout.account') }}</h2>
<div class="grid gap-3 sm:grid-cols-2">
<div><span class="text-xs text-mute">{{ __('app.checkout.name') }}</span><p class="text-sm">{{ auth()->user()->name }}</p></div>
<div><span class="text-xs text-mute">{{ __('app.checkout.email') }}</span><p class="text-sm">{{ auth()->user()->email }}</p></div>
</div>
</div>
<div class="rounded-2xl border border-white/10 p-6">
<h2 class="mb-4 font-display text-lg">{{ __('app.checkout.method') }}</h2>
<div class="grid gap-3 sm:grid-cols-3">
@foreach(['card' => __('app.checkout.card'), 'ewallet' => __('app.checkout.ewallet'), 'bank' => __('app.checkout.bank')] as $val => $label)
<label class="flex cursor-pointer items-center gap-3 rounded-xl border border-white/10 px-4 py-3 text-sm">
<input type="radio" name="method" value="{{ $val }}" @checked($val === 'card')>{{ $label }}
</label>
@endforeach
</div>
<p class="mt-4 text-xs text-mute">{{ __('app.checkout.demo') }}</p>
</div>
</div>

<aside>
<div class="rounded-2xl border border-white/10 p-6">
<h2 class="font-display text-xl">{{ __('app.cart.summary') }}</h2>
<ul class="mt-4 space-y-3 border-b border-white/10 pb-4 text-sm">
@foreach($games as $game)
<li class="flex justify-between gap-3"><span class="truncate text-mute">{{ $game->title }}</span><span>{{ rupiah($game->effectivePrice()) }}</span></li>
@endforeach
</ul>
<div class="mt-4 flex justify-between text-base"><span>{{ __('app.cart.total') }}</span><span class="font-display text-xl">{{ rupiah($total) }}</span></div>
<button class="mt-6 w-full rounded-full bg-acid px-6 py-3 font-medium text-ink">{{ __('app.checkout.pay') }} {{ rupiah($total) }}</button>
<p class="mt-3 text-center text-xs text-mute">{{ __('app.checkout.instantnote') }}</p>
</div>
</aside>
</form>
</div>
</main>
@endsection
