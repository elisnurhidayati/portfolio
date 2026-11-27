@php
    $cutoutPath = 'images/profile/profile.png';
    $fallbackPath = 'images/profile/elis3.jpeg';

    $hasCutout = file_exists(public_path($cutoutPath));
    $photoPath = $hasCutout ? $cutoutPath : $fallbackPath;
    $hasPhoto = file_exists(public_path($photoPath));

    $ghostWords = $profile['ghost_words'] ?? ['Developer'];
@endphp

<section id="top" class="relative overflow-hidden bg-ink-900 px-[clamp(20px,6vw,96px)] pt-28 md:pt-36">

    {{-- Panggil Component Navbar Floating --}}
    <x-navbar :profile="$profile" />

    {{-- Background Decoration --}}
    <div aria-hidden="true"
         class="absolute -right-[8%] -top-[10%] size-[640px] animate-drift rounded-full bg-[radial-gradient(circle,rgb(109_26_43/.75),transparent_68%)] blur-[10px]">
    </div>
    <div aria-hidden="true"
         class="absolute -bottom-[18%] -left-[10%] size-[420px] animate-drift rounded-full bg-[radial-gradient(circle,rgb(74_18_32/.7),transparent_70%)] blur-[20px] [animation-direction:alternate-reverse]">
    </div>

    <div class="wrap relative">

        {{-- HERO CONTENT --}}
        <div class="flex flex-col items-center gap-14 pb-20 pt-8 text-center md:flex-row md:items-center md:justify-between md:gap-16 md:pb-28 md:pt-10 md:text-left">

            {{-- Identity / Introduction --}}
            <div class="w-full min-w-0 md:flex-1">

                <div data-hero-fade class="mb-8 flex items-center justify-center gap-[18px] md:justify-start">
                    <span class="block h-px w-12 bg-wine-500 md:w-16"></span>
                    <span class="text-[12px] uppercase tracking-[.3em] text-mute md:text-[13px]">
                        Hello, I'm
                    </span>
                    <span class="block h-px w-12 bg-wine-500 md:hidden"></span>
                </div>

                <h1 class="font-serif text-[clamp(54px,9vw,128px)] font-medium leading-[.95] tracking-[-.02em]">
                    <span class="block overflow-hidden pb-[.08em]">
                        <span data-hero-line class="block">Elis</span>
                    </span>

                    <span class="block overflow-hidden pb-[.08em]">
                        <span data-hero-line
                              class="block animate-sheen bg-linear-to-r from-cream-100 via-[#ecbcc5] to-cream-100 bg-[length:220%_100%] bg-clip-text italic text-transparent">
                            Nurhidayati
                        </span>
                    </span>
                </h1>

                <p data-hero-fade
                   class="mx-auto mt-8 max-w-[540px] text-base leading-relaxed text-soft md:mx-0 md:mt-9 md:text-[19px]">
                    {{ $profile['intro'] }}
                </p>

                {{-- CTA Buttons --}}
                <div data-hero-fade class="mt-9 flex flex-wrap justify-center gap-3 md:mt-11 md:justify-start md:gap-4">
                    <x-button href="#work">
                        View Project
                    </x-button>

                    <x-button :href="$profile['cv']" variant="line" target="_blank" rel="noopener noreferrer">
                        View CV
                    </x-button>
                </div>

            </div>


            {{-- Profile Image --}}
            <div data-hero-fade
                 class="relative mx-auto w-full max-w-[320px] sm:max-w-[380px] md:mx-0 md:max-w-[460px] md:flex-[0_1_460px]">

                <div id="hero-stage"
                     data-mode="{{ $hasCutout ? 'cut' : 'soft' }}"
                     class="relative aspect-[4/5]">

                    <div class="absolute inset-0 animate-float">

                        {{-- Aura di belakang foto --}}
                        <div aria-hidden="true" style="--d:-14"
                             class="hero-layer absolute inset-x-[-6%] bottom-0 top-[6%] rounded-full bg-[radial-gradient(closest-side,rgb(109_26_43/.6),transparent_75%)] blur-[30px]">
                        </div>

                        {{-- Lengkungan: cincin tipis (soft) / solid (cut) --}}
                        <div aria-hidden="true" style="--d:-18"
                             class="hero-layer hero-disc absolute inset-x-[6%] bottom-0 top-[18%] rounded-t-full">
                        </div>

                        {{-- Teks outline di belakang kepala (hanya mode cut), berganti tiap 3 detik --}}
                        <span aria-hidden="true" style="--d:-8" id="hero-ghost"
                              class="hero-layer hero-ghost pointer-events-none absolute left-1/2 top-[2%] grid -translate-x-1/2 place-items-center whitespace-nowrap font-serif text-[clamp(44px,6vw,83px)] font-medium italic leading-none">
                            @foreach ($ghostWords as $i => $word)
                                <span class="hero-ghost-word"
                                      data-ghost-word
                                      data-state="{{ $i === 0 ? 'in' : 'idle' }}">{{ $word }}</span>
                            @endforeach
                        </span>

                        {{-- Foto --}}
                        <div style="--d:10" class="hero-layer hero-photo absolute inset-0">
                            @if ($hasPhoto)
                                <img
                                    src="{{ asset($photoPath) }}"
                                    alt="Potret {{ $profile['name'] }}"
                                    width="840"
                                    height="1050"
                                    fetchpriority="high"
                                    class="absolute inset-0 size-full object-cover object-top"
                                >
                            @else
                                <span class="absolute inset-x-0 bottom-14 text-center text-xs uppercase tracking-[.28em] text-mute">
                                    Foto potret
                                </span>
                            @endif
                        </div>

                        {{-- Circular Text Decoration --}}
                        <div style="--d:22"
                             class="hero-layer absolute -left-6 bottom-[12%] size-[100px] sm:-left-10 sm:size-[124px] md:-left-14 md:size-[144px]">
                            <svg aria-hidden="true"
                                 viewBox="0 0 200 200"
                                 class="size-full animate-spin-slow rounded-full bg-ink-900 ring-1 ring-wine-500/60 shadow-[0_10px_30px_rgb(0_0_0/.5)]">

                                <defs>
                                    <path id="ring"
                                          d="M100,100 m-76,0 a76,76 0 1,1 152,0 a76,76 0 1,1 -152,0"/>
                                </defs>

                                <text fill="#F3EBDD"
                                      font-size="12"
                                      letter-spacing="2">
                                    <textPath href="#ring"
                                              textLength="470"
                                              lengthAdjust="spacing">LET'S BUILD SOMETHING AWESOME TOGETHER-
                                    </textPath>
                                </text>

                                <circle cx="100" cy="100" r="6" fill="#8C2A3D"/>
                            </svg>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        (() => {
            const root = document.getElementById('top');
            if (!root) return;

            const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

            /* ---- Teks belakang foto: berganti tiap 3 detik ---- */
            const words = root.querySelectorAll('[data-ghost-word]');

            if (words.length > 1) {
                let current = 0;

                setInterval(() => {
                    const prev = words[current];
                    current = (current + 1) % words.length;
                    const next = words[current];

                    // Kata lama naik & memudar, kata baru muncul dari bawah
                    prev.dataset.state = 'out';
                    next.dataset.state = 'in';

                    // Kembalikan kata lama ke posisi awal (di bawah) setelah transisi selesai
                    setTimeout(() => {
                        if (prev !== words[current]) prev.dataset.state = 'idle';
                    }, 900);
                }, 2000);
            }

            /* ---- Parallax berlapis mengikuti kursor ---- */
            const stage = document.getElementById('hero-stage');
            if (!stage || reduce || !matchMedia('(hover: hover)').matches) return;

            root.addEventListener('mousemove', (e) => {
                const b = root.getBoundingClientRect();
                stage.style.setProperty('--px', ((e.clientX - b.left) / b.width - .5).toFixed(3));
                stage.style.setProperty('--py', ((e.clientY - b.top) / b.height - .5).toFixed(3));
            });

            root.addEventListener('mouseleave', () => {
                stage.style.setProperty('--px', 0);
                stage.style.setProperty('--py', 0);
            });
        })();
    </script>
</section>