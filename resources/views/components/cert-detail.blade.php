@props(['cert', 'modalId'])

@php
    $images = is_array($cert->images ?? null) ? $cert->images : ($cert->image ? [$cert->image] : []);
    // hanya gambar yang benar-benar ada, agar tidak muncul ikon gambar rusak
    $images = array_values(array_filter($images, fn ($img) => $img && file_exists(public_path($img))));
    $text   = $cert->description ?? $cert->summary ?? null;
@endphp

<dialog
    id="{{ $modalId }}"
    data-cert-dialog
    aria-labelledby="{{ $modalId }}-title"
    class="m-auto w-[92vw] max-w-3xl bg-transparent p-0 text-cream-100 opacity-0 transition-[opacity,display,overlay] transition-discrete duration-300 open:opacity-100 starting:open:opacity-0 backdrop:bg-ink-900/85 backdrop:backdrop-blur-md"
>
    <div class="relative flex max-h-[88vh] flex-col overflow-hidden rounded-3xl border border-cream-100/15 bg-linear-to-b from-ink-800 to-ink-900 p-6 shadow-2xl md:p-8">

        <div class="pointer-events-none absolute -right-24 -top-24 size-64 rounded-full bg-wine-500/15 blur-3xl"></div>

        {{-- HEADER --}}
        <div class="relative z-10 mb-6 flex items-start justify-between gap-4 border-b border-cream-100/10 pb-5">
            <div>
                <span class="mb-2 inline-block rounded-full bg-wine-500/25 px-3 py-1 text-xs font-medium text-cream-100">
                    {{ $cert->issued_at }}
                </span>
                <h3 id="{{ $modalId }}-title" class="font-serif text-2xl leading-snug md:text-3xl">{{ $cert->title }}</h3>
            </div>

            <button type="button" data-cert-close aria-label="Close"
                    class="group grid size-11 shrink-0 place-items-center rounded-full border border-cream-100/15 bg-ink-800/80 transition duration-300 hover:border-wine-500 hover:bg-wine-500">
                <svg class="size-5 transition-transform duration-300 group-hover:rotate-90" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- BODY (scroll) --}}
        <div class="scrollbar-minimal relative z-10 space-y-5 overflow-y-auto pr-1">

            {{-- Slider gambar --}}
            <div class="relative overflow-hidden rounded-2xl border border-cream-100/10 bg-ink-900/60">
                @if (!empty($images))
                    <div data-cert-slider
                         class="flex snap-x snap-mandatory overflow-x-auto scroll-smooth [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                        @foreach ($images as $img)
                            <div class="flex w-full shrink-0 snap-center items-center justify-center p-4">
                                <img src="{{ asset($img) }}" alt="{{ $cert->title }} ({{ $loop->iteration }} of {{ count($images) }})"
                                     class="max-h-[380px] w-auto max-w-full rounded-xl object-contain shadow-lg">
                            </div>
                        @endforeach
                    </div>

                    @if (count($images) > 1)
                        <button type="button" data-cert-slide-prev aria-label="Previous image"
                                class="absolute left-3 top-1/2 grid size-11 -translate-y-1/2 place-items-center rounded-full border border-cream-100/20 bg-ink-900/80 transition hover:border-wine-500 hover:bg-wine-500">
                            <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m11 6-6 6 6 6"/></svg>
                        </button>
                        <button type="button" data-cert-slide-next aria-label="Next image"
                                class="absolute right-3 top-1/2 grid size-11 -translate-y-1/2 place-items-center rounded-full border border-cream-100/20 bg-ink-900/80 transition hover:border-wine-500 hover:bg-wine-500">
                            <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
                        </button>
                        <span data-cert-counter aria-live="polite"
                              class="absolute bottom-3 right-3 rounded-full bg-ink-900/80 px-3 py-1 text-xs font-medium">1 / {{ count($images) }}</span>
                    @endif
                @else
                    <div class="grid h-56 place-items-center font-serif text-xl italic text-cream-100/50">No image preview</div>
                @endif
            </div>

            {{-- Penerbit & deskripsi --}}
            <div class="space-y-3 rounded-2xl border border-cream-100/10 bg-ink-900/50 p-5">
                <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-sm font-medium text-mute">
                    <svg class="size-4 shrink-0 text-wine-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                    <span>{{ $cert->issuer }}</span>
                    @if ($cert->note)
                        <span aria-hidden="true" class="text-cream-100/40">•</span>
                        <span class="text-cream-100/80">{{ $cert->note }}</span>
                    @endif
                </div>

                @if (filled($text))
                    <p class="border-t border-cream-100/10 pt-3 text-[15px] leading-relaxed text-soft">{{ $text }}</p>
                @endif
            </div>
        </div>

        {{-- FOOTER --}}
        @if ($cert->credential_url)
            <div class="relative z-10 mt-6 flex flex-wrap items-center gap-4 border-t border-cream-100/10 pt-5">
                <a href="{{ $cert->credential_url }}" target="_blank" rel="noopener"
                   class="inline-flex min-h-11 items-center gap-2.5 rounded-full bg-wine-500 px-6 text-xs font-medium uppercase tracking-[.18em] transition duration-300 hover:bg-wine-700 hover:shadow-lg hover:shadow-wine-500/25">
                    <span>View original credential</span>
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7"/><path d="M8 7h9v9"/></svg>
                </a>
            </div>
        @endif

    </div>
</dialog>