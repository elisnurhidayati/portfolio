<section id="skills" class="bg-ink-900 px-[clamp(20px,6vw,96px)] py-[clamp(56px,7vw,96px)]">
    <div class="wrap" data-skills>

        {{-- HEADER --}}
        <div class="mb-8 flex flex-wrap items-end justify-between gap-x-10 gap-y-5">
            <x-section-heading number="05" label="Skill" class="mb-0! max-w-180">
                Tools & <em>Technologies</em>.
            </x-section-heading>

            {{-- Layar lebar: tombol panah. Mobile: petunjuk geser. --}}
            <div class="flex items-center gap-2">
                <button type="button" data-skills-prev aria-label="Previous skills"
                        class="hidden size-11 place-items-center rounded-full border border-cream-100/30 text-cream-100 transition hover:bg-cream-100/10 disabled:pointer-events-none disabled:opacity-30 sm:grid">
                    <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m11 6-6 6 6 6"/></svg>
                </button>
                <button type="button" data-skills-next aria-label="Next skills"
                        class="hidden size-11 place-items-center rounded-full border border-cream-100/30 text-cream-100 transition hover:bg-cream-100/10 disabled:pointer-events-none disabled:opacity-30 sm:grid">
                    <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
                </button>

                <div class="flex items-center gap-3 text-[13px] uppercase tracking-[.2em] text-mute sm:hidden">
                    Swipe
                    <svg aria-hidden="true" class="animate-nudge" width="34" height="14" viewBox="0 0 34 14" fill="none" stroke="#F3EBDD" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M1 7h31M26 1l6 6-6 6"/></svg>
                </div>
            </div>
        </div>

        {{-- CAROUSEL --}}
        <div data-skills-track class="hscroll pb-4!" tabindex="0" role="region" aria-label="List of skills, swipe sideways">
            @foreach ($skills as $skill)
                <x-skill-card :skill="$skill" />
            @endforeach
        </div>

    </div>
</section>