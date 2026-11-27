<section id="certs" class="section-pad bg-cream-100">
    <div class="wrap" data-certs data-reveal>

        {{-- HEADER --}}
        <div class="mb-8 flex flex-wrap items-end justify-between gap-x-10 gap-y-5">
            <x-section-heading number="04" label="Training and Certification" :dark="false" class="max-w-170 text-ink-900">
                Proven <em>Learning</em>.
            </x-section-heading>

            {{-- Layar lebar: tombol panah. Mobile: petunjuk geser. --}}
            <div class="flex items-center gap-2">
                <button type="button" data-certs-prev aria-label="Previous certificates"
                        class="hidden size-11 place-items-center rounded-full border border-ink-900/25 text-ink-900 transition hover:bg-ink-900/5 disabled:pointer-events-none disabled:opacity-30 sm:grid">
                    <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m11 6-6 6 6 6"/></svg>
                </button>
                <button type="button" data-certs-next aria-label="Next certificates"
                        class="hidden size-11 place-items-center rounded-full border border-ink-900/25 text-ink-900 transition hover:bg-ink-900/5 disabled:pointer-events-none disabled:opacity-30 sm:grid">
                    <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
                </button>

                <div class="flex items-center gap-3 text-[13px] uppercase tracking-[.2em] text-ink-700 sm:hidden">
                    Swipe
                    <svg aria-hidden="true" class="animate-nudge" width="34" height="14" viewBox="0 0 34 14" fill="none" stroke="#323238" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M1 7h31M26 1l6 6-6 6"/></svg>
                </div>
            </div>
        </div>

        {{-- CAROUSEL --}}
        <div data-certs-track class="hscroll pb-4!" tabindex="0" role="region" aria-label="List of certifications, swipe sideways">
            @foreach ($certifications as $cert)
                <x-cert-card :cert="$cert" />
            @endforeach
        </div>

    </div>
</section>