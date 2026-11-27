@props(['item'])
<div data-reveal class="relative pl-7 pb-12 last:pb-0">
    <span class="absolute -left-[6.5px] top-1.5 size-[13px] rounded-full border-2 border-ink-900 bg-wine-500"></span>
    <div class="text-[12px] uppercase tracking-[.2em] text-mute">{{ $item->period }}</div>
    <h3 class="mb-1 mt-1.5 font-serif text-[22px] leading-tight">{{ $item->title }}</h3>
    @if ($item->org)
        <div class="text-sm text-mute">{{ $item->org }}</div>
    @endif
    <p class="mt-2.5 text-sm text-soft">{{ $item->summary }}</p>
    @if ($item->points)
        <ul class="mt-2.5 list-disc space-y-1 pl-4 text-sm text-soft marker:text-wine-500">
            @foreach ($item->points as $point)
                <li>{{ $point }}</li>
            @endforeach
        </ul>
    @endif
    @if ($item->link_url)
        <a href="{{ $item->link_url }}" target="_blank" rel="noopener"
           class="mt-4 inline-flex items-center gap-2 border-b border-wine-500 pb-1 text-[12px] uppercase tracking-[.16em] transition-all duration-300 hover:gap-3 hover:border-cream-100">
            {{ $item->link_label }}
            <svg aria-hidden="true" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M8 7h9v9"/></svg>
        </a>
    @endif
</div>