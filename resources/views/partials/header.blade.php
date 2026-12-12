<header class="fixed inset-x-0 top-0 z-50">
<div class="mx-auto flex max-w-[1400px] items-center justify-between gap-6 px-6 py-5 lg:px-10">
<a href="{{ route('home') }}" class="font-display text-lg">Zar<span class="text-acid">Games</span></a>
<nav class="hidden items-center gap-4 text-sm md:flex">
<a href="{{ route('home') }}">{{ __('app.nav.home') }}</a>
<a href="{{ route('catalog.index') }}">{{ __('app.nav.catalog') }}</a>
<a href="{{ route('library.index') }}">{{ __('app.nav.library') }}</a>
</nav>
<div class="flex items-center gap-2">
<a href="{{ route('cart.index') }}" class="relative rounded-full border border-white/10 px-3 py-2 text-sm">Cart @if(cart_count()>0)<span class="text-acid">({{ cart_count() }})</span>@endif</a>
@auth
@if(auth()->user()->is_admin)<a href="{{ route('admin.index') }}" class="text-sm">{{ __('app.nav.admin') }}</a>@endif
<form method="post" action="{{ route('logout') }}" class="inline">@csrf<button class="text-sm text-danger">{{ __('app.nav.signout') }}</button></form>
@else
<a href="{{ route('login') }}" class="text-sm">{{ __('app.nav.signin') }}</a>
<a href="{{ route('register') }}" class="rounded-full bg-acid px-4 py-2 text-sm text-ink">{{ __('app.nav.getstarted') }}</a>
@endauth
<a href="{{ route('lang.switch', ($currentLang ?? 'en') === 'en' ? 'id' : 'en') }}" class="rounded-full border border-white/10 px-3 py-2 text-xs uppercase">{{ $currentLang ?? 'en' }}</a>
</div>
</div>
</header>
