@php
    // Kategori untuk filter. Butuh atribut `category` pada model Project
    // (mis. Web, Mobile, Riset & AI, UI/UX). Jika kosong, filter tidak ditampilkan.
    $categories = $projects->pluck('category')->filter()->unique()->values();
@endphp

<section id="work" class="section-pad bg-ink-800">
    <div class="wrap">

        {{-- HEADER --}}
        <div class="mb-8 flex flex-wrap items-end justify-between gap-6">
            <x-section-heading number="03" label="Project" class="!mb-0 max-w-[720px]">
                Selected <em>Works</em>.
            </x-section-heading>
            <a href="#contact" class="link-underline text-sm uppercase tracking-[.14em]">Diskusikan proyek</a>
        </div>

        <div data-work data-reveal>

            {{-- FILTER + PANAH --}}
            <div class="mb-6 flex items-center justify-between gap-4">
                @if ($categories->isNotEmpty())
                    <div role="group" aria-label="Filter proyek" class="flex flex-wrap gap-2">
                        <button type="button" data-work-filter="all" aria-pressed="true"
                                class="min-h-11 rounded-full border border-cream-100/30 px-4 text-sm transition hover:border-cream-100/60 aria-pressed:border-cream-100 aria-pressed:bg-cream-100 aria-pressed:text-ink-900">
                            Semua <span class="ml-1 opacity-70">{{ $projects->count() }}</span>
                        </button>

                        @foreach ($categories as $category)
                            <button type="button" data-work-filter="{{ $category }}" aria-pressed="false"
                                    class="min-h-11 rounded-full border border-cream-100/30 px-4 text-sm transition hover:border-cream-100/60 aria-pressed:border-cream-100 aria-pressed:bg-cream-100 aria-pressed:text-ink-900">
                                {{ $category }}
                                <span class="ml-1 opacity-70">{{ $projects->where('category', $category)->count() }}</span>
                            </button>
                        @endforeach
                    </div>
                @else
                    <span></span>
                @endif

                {{-- Panah hanya di layar lebar; di mobile cukup geser dengan jari --}}
                <div class="hidden shrink-0 gap-2 sm:flex">
                    <button type="button" data-work-prev aria-label="Proyek sebelumnya"
                            class="grid size-11 place-items-center rounded-full border border-cream-100/30 transition hover:bg-cream-100/10 disabled:pointer-events-none disabled:opacity-30">
                        <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m11 6-6 6 6 6"/></svg>
                    </button>
                    <button type="button" data-work-next aria-label="Proyek berikutnya"
                            class="grid size-11 place-items-center rounded-full border border-cream-100/30 transition hover:bg-cream-100/10 disabled:pointer-events-none disabled:opacity-30">
                        <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
                    </button>
                </div>
            </div>

            {{-- CAROUSEL: satu baris, geser horizontal (memakai utility .hscroll) --}}
            <div data-work-track class="hscroll pb-4! pr-0!" tabindex="-1">
                @foreach ($projects as $project)
                    <x-project-card :project="$project" />
                @endforeach
            </div>

        </div>
    </div>
</section>