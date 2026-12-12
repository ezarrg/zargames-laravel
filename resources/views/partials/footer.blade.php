<footer class="mt-24 border-t border-white/10">
<div class="mx-auto max-w-[1400px] px-6 py-12 lg:px-10">
<div class="grid gap-8 md:grid-cols-4">
<div>
<p class="font-display text-lg">Zar<span class="text-acid">Games</span></p>
<p class="mt-3 max-w-xs text-sm text-mute">{{ __('app.footer.tagline') }}</p>
</div>
<div>
<h3 class="mb-3 text-xs uppercase text-mute">{{ __('app.footer.store') }}</h3>
<ul class="space-y-2 text-sm">
<li><a href="{{ route('catalog.index') }}">{{ __('app.footer.allgames') }}</a></li>
<li><a href="{{ route('catalog.index', ['sort' => 'new']) }}">{{ __('app.footer.new') }}</a></li>
<li><a href="{{ route('catalog.index', ['sort' => 'discount']) }}">{{ __('app.footer.deals') }}</a></li>
</ul>
</div>
<div>
<h3 class="mb-3 text-xs uppercase text-mute">{{ __('app.footer.company') }}</h3>
<ul class="space-y-2 text-sm">
<li><a href="#">{{ __('app.footer.support') }}</a></li>
<li><a href="#">{{ __('app.footer.terms') }}</a></li>
</ul>
</div>
<div>
<h3 class="mb-3 text-xs uppercase text-mute">{{ __('app.footer.follow') }}</h3>
<ul class="space-y-2 text-sm"><li><a href="#">Discord</a></li><li><a href="#">X</a></li></ul>
</div>
</div>
<div class="mt-10 flex justify-between border-t border-white/10 pt-6 text-xs text-mute">
<p>&copy; {{ date('Y') }} ZarGames. {{ __('app.footer.rights') }}</p>
<p>{{ __('app.footer.built') }}</p>
</div>
</div>
</footer>
