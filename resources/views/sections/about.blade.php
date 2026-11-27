<section id="about" class="section-pad bg-cream-100 text-ink-900">
    <div class="wrap flex flex-wrap gap-x-24 gap-y-14">
        <div class="min-w-0 flex-[1_1_360px]">
            <x-section-heading number="01" label="About" :dark="false" class="mb-0">
                Thoughtful in process, <em class="text-wine-700">precise</em> in execution.
            </x-section-heading>
        </div>

        <div data-reveal class="min-w-0 flex-[1_1_440px]">
            <p class="mb-6 text-[20px] text-[#3a3033]">
                I am passionate about building meaningful digital solutions through software engineering, interface design, and artificial intelligence. I enjoy exploring technical challenges, developing structured approaches, and transforming ideas into functional and user-centered applications.            </p>
            <p class="mb-8 text-[17px] text-[#5a4a4e]">
                I value attention to detail, analytical thinking, and continuous learning. My goal is to create technology-driven solutions that are not only functional and efficient but also practical and impactful.            </p>

            {{-- dua sorotan tipis --}}
            <div class="mb-10 grid gap-4 sm:grid-cols-2">
                @foreach ($profile['highlights'] as $h)
                    <div class="rounded-2xl border border-wine-700/30 bg-ink-900 p-5 text-cream-100">
                        <div class="text-[11px] uppercase tracking-[.24em] text-mute">{{ $h['label'] }}</div>
                        <div class="mt-1.5 font-serif text-[24px] leading-tight">{{ $h['title'] }}</div>
                        <p class="mt-2 text-sm text-soft">{{ $h['text'] }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Personal Attributes --}}
            <div class="grid grid-cols-3 border-t border-wine-700/35">

                @foreach ([
                    ['INTEREST', 'Digital Products'],
                    ['APPROACH', 'Problem Solving'],
                    ['MINDSET', 'Continuous Learning']
                ] as [$label, $value])

                    <div class="min-w-0 border-b border-wine-700/35 py-6 pr-3 sm:pr-6">
                        <div class="text-[8px] uppercase tracking-[.18em] text-wine-700 sm:text-xs sm:tracking-[.24em]">
                            {{ $label }}
                        </div>

                        <div class="mt-2 font-serif text-[clamp(15px,2vw,20px)] leading-tight">
                            {{ $value }}
                        </div>
                    </div>

                @endforeach

            </div>
        </div>
    </div>
</section>