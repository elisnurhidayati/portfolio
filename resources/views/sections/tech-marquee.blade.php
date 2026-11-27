@php
    $techs = ['Laravel', 'Livewire', 'Next.js', 'React', 'Flutter', 'Tailwind CSS', 'MySQL', 'MongoDB', 'Hono', 'Figma', 'Azure', 'Python', 'GraphCodeBERT'];
@endphp

<section
    aria-label="Teknologi yang saya gunakan"
    class="overflow-hidden border-y border-cream-100/20 bg-wine-700"
    data-tech-marquee
    data-speed="100"
>
    {{-- Versi teks untuk screen reader --}}
    <ul class="sr-only">
        @foreach ($techs as $tech)
            <li>{{ $tech }}</li>
        @endforeach
    </ul>

    <div
        aria-hidden="true"
        class="py-6"
        style="-webkit-mask-image:linear-gradient(to right,transparent,#000 6%,#000 94%,transparent);mask-image:linear-gradient(to right,transparent,#000 6%,#000 94%,transparent)"
    >
        <div
            data-marquee-track
            class="flex w-max font-serif text-[26px] italic text-cream-100 md:text-[34px]"
            style="will-change:transform"
        >
            {{-- 2 salinan identik. Padding kanan = gap, sehingga satu "periode" loop
                 = lebar 1 grup → pergeseran sebesar lebar grup lalu ulang = tanpa putus --}}
            @foreach ([1, 2] as $copy)
                <div class="flex shrink-0 items-center gap-8 pr-8 md:gap-12 md:pr-12" data-marquee-group>
                    @foreach ($techs as $tech)
                        <span class="whitespace-nowrap">{{ $tech }}</span>
                        <span class="size-2 shrink-0 rounded-full bg-cream-100"></span>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</section>