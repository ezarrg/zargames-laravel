<a href="{{ route('game.show', $game->slug) }}" class="cover block overflow-hidden rounded-xl border border-white/10" style="{{ cover_style($game) }}">
  <div class="flex aspect-[3/4] flex-col justify-between p-4">
    <div class="flex items-center justify-between">
      <span class="rounded-full bg-black/30 px-2 py-0.5 text-[11px] text-white/80">{{ $game->genre }}</span>
      @if($game->discount_percent > 0)<span class="rounded-full bg-acid px-2 py-0.5 text-[11px] font-bold text-ink">-{{ $game->discount_percent }}%</span>@endif
    </div>
    <div>
      <span class="cover-title text-2xl text-white">{{ $game->title }}</span>
      <p class="mt-1 text-xs text-white/60">{{ $game->tagline }}</p>
    </div>
  </div>
</a>
