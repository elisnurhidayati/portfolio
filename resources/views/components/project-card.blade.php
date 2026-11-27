@props(['project'])

@php
    $tags      = collect($project->tags);
    $tagsShown = $tags->take(3);
    $tagsExtra = $tags->count() - $tagsShown->count();
@endphp

<a
    href="{{ route('projects.show', $project) }}"
    data-work-card
    data-category="{{ $project->category }}"
    class="group flex shrink-0 basis-[78%] max-w-[320px] flex-col rounded-3xl border border-cream-100/15 bg-ink-900 p-2.5 transition-colors duration-300 hover:border-text-wine-300/40 sm:max-w-none sm:basis-85"
>
    {{-- THUMBNAIL (tanpa lapisan gelap & tanpa angka raksasa) --}}
    <div class="relative aspect-video overflow-hidden rounded-2xl bg-linear-to-br from-wine-900 to-ink-800">
        @if ($project->cover && file_exists(public_path($project->cover)))
            <img
                src="{{ asset($project->cover) }}"
                alt="{{ $project->title }}"
                loading="lazy"
                class="absolute inset-0 size-full object-cover transition duration-700 group-hover:scale-105"
            >
        @endif

        <span class="absolute left-2.5 top-2.5 rounded-full bg-ink-900/80 px-2.5 py-1 text-xs font-semibold">
            {{ str_pad($project->position, 2, '0', STR_PAD_LEFT) }}
        </span>
    </div>

    {{-- ISI --}}
    <div class="flex grow flex-col gap-2.5 px-2.5 pb-1.5 pt-4">
        <span class="text-[13px] leading-snug text-mute">{{ $project->kind }} · {{ $project->period }}</span>

        <h3 class="line-clamp-2 font-serif text-[26px] leading-[1.1]">{{ $project->title }}</h3>

        <div class="flex flex-wrap items-center gap-1.5">
            @foreach ($tagsShown as $tag)
                <span class="rounded-full border border-cream-100/25 px-2.5 py-1 text-xs text-cream-100/90">{{ $tag }}</span>
            @endforeach

            @if ($tagsExtra > 0)
                <span class="px-1.5 text-xs text-mute">+{{ $tagsExtra }}</span>
            @endif
        </div>

        <div class="mt-auto flex items-center justify-between pt-3 text-sm font-semibold">
            <span>View case study</span>
            <svg class="size-4 text-wine-300 transition duration-300 group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
        </div>
    </div>
</a>