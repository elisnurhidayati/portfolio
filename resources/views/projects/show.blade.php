@extends('layouts.app')

@section('title', $project->title.' — '.$profile['name'])
@section('description', $project->summary)
@php
    $slides = collect($project->slide ?? [])
        ->filter(fn ($path) => is_string($path) && $path !== '' && file_exists(public_path($path)))
        ->values();
@endphp
@section('content')
{{-- Header + hero --}}
<section class="relative overflow-hidden bg-ink-900 px-[clamp(20px,6vw,96px)]">
    <div aria-hidden="true" class="absolute -right-[8%] -top-[14%] size-[600px] animate-drift rounded-full bg-[radial-gradient(circle,rgb(109_26_43/.7),transparent_68%)] blur-[10px]"></div>

    <div class="wrap relative">
        <nav class="flex flex-wrap items-center justify-between gap-x-10 gap-y-5 py-9">
            <a href="{{ route('home') }}" aria-label="Back to home" class="flex items-center gap-3.5">
                <span class="grid size-12 place-items-center rounded-full border border-wine-500 font-serif text-[22px] font-semibold">EN</span>
                <span class="text-[13px] uppercase tracking-[.24em] text-mute">{{ $profile['name'] }}</span>
            </a>
            <div class="flex flex-wrap items-center gap-x-8 gap-y-3 text-sm uppercase tracking-[.12em]">
                <a href="{{ route('home') }}#work" class="link-underline inline-flex items-center gap-2.5 py-1.5">
                    <svg aria-hidden="true" width="22" height="12" viewBox="0 0 22 12" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M21 6H1M6 1L1 6l5 5"/></svg>
                    All projects
                </a>
                <x-button :href="route('home').'#contact'" variant="line" class="!px-6 !py-3">Contact</x-button>
            </div>
        </nav>

        <div class="pb-20 pt-16">
            <div data-hero-fade class="mb-8 flex items-center gap-[18px]">
                <span class="block h-px w-16 bg-wine-500"></span>
                <span class="text-[13px] uppercase tracking-[.3em] text-mute">Case study {{ str_pad($project->position, 2, '0', STR_PAD_LEFT) }} / {{ str_pad($project::count(), 2, '0', STR_PAD_LEFT) }}</span>
            </div>

            <h1 class="max-w-[1000px] font-serif text-[clamp(44px,7vw,104px)] font-medium leading-[.98] tracking-[-.02em]">
                <span class="block overflow-hidden pb-[.08em]"><span data-hero-line class="block">{{ $project->title }}</span></span>
            </h1>
            <p data-hero-fade class="mt-9 max-w-[640px] text-[20px] text-soft">{{ $project->summary }}</p>

            <dl data-hero-fade class="mt-16 grid gap-0 border-t border-cream-100/20 sm:grid-cols-2 lg:grid-cols-3">
                <div class="py-6 pr-6">
                    <dt class="text-xs uppercase tracking-[.24em] text-mute">Type of Works</dt>
                    <dd class="mt-1.5 font-serif text-[24px] leading-tight">{{ $project->kind }}</dd>
                </div>
                <div class="py-6 pr-6">
                    <dt class="text-xs uppercase tracking-[.24em] text-mute">Period</dt>
                    <dd class="mt-1.5 font-serif text-[24px] leading-tight">{{ $project->period }}</dd>
                </div>
                <div class="py-6">
                    <dt class="text-xs uppercase tracking-[.24em] text-mute">Technology</dt>
                    <dd>
                        <ul class="flex flex-wrap gap-2 mt-1.5 leading-tight">
                            @foreach ($project->tags as $tag)
                                <li class="rounded-full border border-cream-100/30 px-4 py-1.5 font-serif text-[20px] tracking-wide">{{ $tag }}</li>
                            @endforeach
                        </ul>
                    </dd>


                </div>
            </dl>
        </div>
    </div>
</section>

{{-- Sampul --}}
<section class="bg-ink-900 px-[clamp(20px,6vw,96px)] pb-[clamp(72px,9vw,120px)]">
    <div data-reveal class="wrap">
        <div
            x-data="projectSlider({{ $slides->count() }}, 1500)"
            @mouseenter="stopAutoplay()"
            @mouseleave="startAutoplay()"
            @keydown.left.prevent="prev()"
            @keydown.right.prevent="next()"
            tabindex="0"
            class="group relative aspect-video max-h-[620px] w-full overflow-hidden rounded-[28px] border border-cream-100/15 bg-linear-to-br from-wine-900 to-ink-800 focus:outline-none"
        >
            @if ($slides->isNotEmpty())
                <div
                    class="flex h-full w-full transition-transform duration-500 ease-out"
                    :style="`transform: translateX(-${active * 100}%)`"
                >
                    @foreach ($slides as $index => $slidePath)
                        <div class="h-full w-full shrink-0">
                            <img
                                src="{{ asset($slidePath) }}"
                                alt="{{ $project->title }} — Slide {{ $index + 1 }}"
                                class="size-full object-cover object-top"
                            >
                        </div>
                    @endforeach
                </div>

                @if ($slides->count() > 1)
                    <button
                        type="button"
                        @click="prev()"
                        aria-label="Slide sebelumnya"
                        class="absolute left-4 top-1/2 z-10 -translate-y-1/2 rounded-full border border-cream-100/20 bg-ink-900/75 px-3.5 py-2 text-sm text-cream-100 opacity-80 backdrop-blur-sm transition hover:bg-ink-900 hover:opacity-100 group-hover:opacity-100"
                    >
                        &#8592;
                    </button>

                    <button
                        type="button"
                        @click="next()"
                        aria-label="Slide berikutnya"
                        class="absolute right-4 top-1/2 z-10 -translate-y-1/2 rounded-full border border-cream-100/20 bg-ink-900/75 px-3.5 py-2 text-sm text-cream-100 opacity-80 backdrop-blur-sm transition hover:bg-ink-900 hover:opacity-100 group-hover:opacity-100"
                    >
                        &#8594;
                    </button>

                    <div class="absolute bottom-3 left-1/2 z-10 flex -translate-x-1/2 items-center gap-1.5 rounded-full border border-cream-100/15 bg-ink-900/80 px-3 py-1 backdrop-blur-sm">
                        @foreach ($slides as $index => $_)
                            <button
                                type="button"
                                @click="goTo({{ $index }})"
                                :class="active === {{ $index }} ? 'w-5 bg-cream-100' : 'w-2 bg-cream-100/40 hover:bg-cream-100/70'"
                                class="h-1.5 rounded-full transition-all duration-300"
                                aria-label="Ke slide {{ $index + 1 }}"
                            ></button>
                        @endforeach
                        <span class="ml-1 text-[11px] tabular-nums text-cream-100/80" x-text="`${active + 1} / ${total}`"></span>
                    </div>
                @endif
            @else
                <span aria-hidden="true" class="absolute -bottom-[6%] left-[5%] font-serif text-[clamp(140px,26vw,380px)] italic leading-none text-cream-100/10">
                    {{ str_pad($project->position, 2, '0', STR_PAD_LEFT) }}
                </span>
            @endif
        </div>
    </div>
</section>

{{-- Ringkasan (cream) --}}
<section class="section-pad bg-cream-100 text-ink-900">
    <div class="wrap flex flex-wrap gap-x-24 gap-y-14">
        <div data-reveal class="min-w-0 flex-[1_1_400px]">
            <div class="mb-6 flex items-center gap-[18px]">
                <span class="block h-px w-16 bg-wine-700"></span>
                <span class="text-[13px] uppercase tracking-[.3em] text-wine-700">Summary</span>
            </div>
            <h2 class="font-serif text-[clamp(36px,4.6vw,64px)] font-medium leading-[1.04]">{{ $project->title }}</h2>
        </div>
        <div data-reveal class="min-w-0 flex-[1_1_400px]">
            {{-- overview berisi beberapa paragraf yang dipisah baris kosong --}}
            <div class="space-y-5 text-left text-[20px] text-[#3a3033] hyphens-auto sm:text-justify">                @foreach (preg_split('/\n{2,}/', $project->overview) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
            @if ($project->link_url)
                <a href="{{ $project->link_url }}" target="_blank" rel="noopener"
                   class="mt-9 inline-flex items-center gap-2 border-b border-wine-700 pb-1 text-[13px] uppercase tracking-[.16em] text-wine-700 transition-all duration-300 hover:gap-4">
                    {{ $project->link_label }}
                    <svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7M8 7h9v9"/></svg>
                </a>
            @endif
        </div>
    </div>
</section>

{{-- Sorotan pencapaian --}}
<section class="section-pad bg-ink-900">
    <div class="wrap">
        @php $heading = $project->highlightsHeading(); @endphp

        <x-section-heading number="●" :label="$heading['label']" class="max-w-[720px]">
            {{ $heading['lead'] }} <em>{{ $heading['accent'] }}</em>.
        </x-section-heading>

        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($project->highlights as $i => $text)
                <div data-reveal class="rounded-[20px] border border-cream-100/15 bg-ink-800 p-8 transition duration-500 hover:-translate-y-2 hover:border-wine-500 hover:bg-wine-700">
                    <div class="font-serif text-[44px] italic leading-none text-wine-500">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</div>
                    <p class="mt-5 text-soft">{{ $text }}</p>
                </div>
            @endforeach
        </div>

    </div>
</section>

{{-- Karya berikutnya --}}
@if ($next && $next->isNot($project))
    <section class="section-pad bg-linear-to-br from-wine-700 to-wine-900">
        <div class="wrap">
            <div class="mb-6 text-[13px] uppercase tracking-[.3em]">Next project</div>
            <a href="{{ route('projects.show', $next) }}" class="group inline-flex flex-wrap items-center gap-4 font-serif text-[clamp(24px,3.5vw,48px)] font-medium leading-[1.05] tracking-tight">
                <span>{{ $next->title }}</span>
                <svg aria-hidden="true" class="transition duration-500 group-hover:translate-x-3" width="44" height="18" viewBox="0 0 64 24" fill="none" stroke="#F3EBDD" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12h60M50 2l11 10-11 10"/>
                </svg>
            </a>
        </div>
    </section>
@endif
@endsection