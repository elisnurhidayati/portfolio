<section id="contact" class="section-pad relative overflow-hidden bg-linear-to-br from-wine-700 to-wine-900 text-cream-100">
    <div aria-hidden="true" class="absolute -left-[10%] -top-[30%] size-[620px] animate-drift rounded-full bg-[radial-gradient(circle,rgb(243_235_221/.12),transparent_68%)]"></div>

    <div class="wrap relative flex flex-wrap gap-x-24 gap-y-16">
        <div data-reveal class="min-w-0 flex-[1_1_400px]">
            <div class="mb-7 flex items-center gap-[18px]">
                <span class="block h-px w-16 bg-cream-100"></span>
                <span class="text-[13px] uppercase tracking-[.3em]">06 — Contact</span>
            </div>
            <h2 class="mb-9 font-serif text-[clamp(52px,7vw,104px)] font-medium leading-[.98] tracking-[-.02em]">Let’s <em>Collaborate</em>.</h2>

            <div class="flex flex-col gap-4 text-lg">

                {{-- Email --}}
                <a class="group inline-flex items-center gap-3 transition hover:translate-x-1.5"
                   href="mailto:{{ $profile['email'] }}">
                    <svg class="h-5 w-5 shrink-0 text-current opacity-70 transition group-hover:opacity-100"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <span>{{ $profile['email'] }}</span>
                </a>

                {{-- LinkedIn --}}
                <a class="group inline-flex items-center gap-3 transition hover:translate-x-1.5"
                   href="{{ $profile['linkedin'] }}" target="_blank" rel="noopener noreferrer">
                    <svg class="h-5 w-5 shrink-0 text-current opacity-70 transition group-hover:opacity-100"
                         fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 3a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h14zM8.34 18V9.7H5.6V18h2.74zM6.97 8.56a1.58 1.58 0 110-3.16 1.58 1.58 0 010 3.16zM18.4 18v-4.55c0-2.44-1.3-3.58-3.04-3.58a2.63 2.63 0 00-2.37 1.3V9.7h-2.73V18H13v-4.1c0-1.08.2-2.13 1.55-2.13 1.33 0 1.35 1.24 1.35 2.2V18h2.5z"/>
                    </svg>
                    <span>LinkedIn · elis-nurhidayati</span>
                </a>

                {{-- GitHub --}}
                @if (! empty($profile['github']))
                    <a class="group inline-flex items-center gap-3 transition hover:translate-x-1.5"
                       href="{{ $profile['github'] }}" target="_blank" rel="noopener noreferrer">
                        <svg class="h-5 w-5 shrink-0 text-current opacity-70 transition group-hover:opacity-100"
                             fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                  d="M12 2a10 10 0 00-3.16 19.49c.5.09.68-.22.68-.48v-1.7c-2.78.61-3.37-1.18-3.37-1.18-.45-1.15-1.11-1.46-1.11-1.46-.91-.62.07-.61.07-.61 1 .07 1.53 1.03 1.53 1.03.9 1.53 2.36 1.09 2.94.83.09-.65.35-1.09.64-1.34-2.22-.25-4.56-1.11-4.56-4.94 0-1.09.39-1.98 1.03-2.68-.1-.25-.45-1.27.1-2.65 0 0 .84-.27 2.75 1.02a9.58 9.58 0 015 0c1.91-1.29 2.75-1.02 2.75-1.02.55 1.38.2 2.4.1 2.65.64.7 1.03 1.59 1.03 2.68 0 3.84-2.34 4.68-4.57 4.93.36.31.68.92.68 1.85v2.59c0 .26.18.57.69.47A10 10 0 0012 2z"/>
                        </svg>
                        <span>GitHub · elisnurhidayati</span>
                    </a>
                @endif

                {{-- Location --}}
                <div class="inline-flex items-center gap-3 text-cream-100/80">
                    <svg class="h-5 w-5 shrink-0 opacity-70"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1116 0z"/>
                        <circle cx="12" cy="10" r="2.5"/>
                    </svg>
                    <span>{{ $profile['location'] }}</span>
                </div>

            </div>
        </div>

        <div data-reveal class="min-w-0 flex-[1_1_400px]">
            @if (session('sent'))
                <p role="status" class="mb-8 rounded-xl border border-cream-100/40 p-4">{{ session('sent') }}</p>
            @endif

            @error('send')
                <p role="alert" class="mb-8 rounded-xl border border-cream-100/40 p-4">{{ $message }}</p>
            @enderror

            <form method="POST" action="{{ route('contact.store') }}#contact" class="flex flex-col gap-8"
            onsubmit="const b=this.querySelector('button[type=submit]'); b.disabled=true; b.textContent='Send...';">
                @csrf
                <div class="hidden" aria-hidden="true">
                    <label>Situs web <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                @foreach ([['name', 'Name', 'text', 'Your full name'], ['email', 'Email', 'email', 'name@email.com']] as [$id, $label, $type, $ph])
                    <div>
                        <label for="{{ $id }}" class="block text-xs uppercase tracking-[.24em]">{{ $label }}</label>
                        <input id="{{ $id }}" name="{{ $id }}" type="{{ $type }}" value="{{ old($id) }}" placeholder="{{ $ph }}" required class="field" maxlength="{{ $id === 'name' ? 80 : 120 }}">
                        @error($id)<p class="mt-1 text-sm text-cream-300">{{ $message }}</p>@enderror
                    </div>
                @endforeach

                <div>
                    <label for="message" class="block text-xs uppercase tracking-[.24em]">Message</label>
                    <textarea id="message" name="message" rows="4" required placeholder="Briefly describe your needs" class="field resize-y" required minlength="10" maxlength="2000">{{ old('message') }}</textarea>
                    @error('message')<p class="mt-1 text-sm text-cream-300">{{ $message }}</p>@enderror
                </div>

                <div>
                    <button type="submit" class="cursor-pointer rounded-full bg-cream-100 px-11 py-[18px] font-semibold tracking-wide text-wine-900 transition duration-300 hover:-translate-y-0.5 hover:bg-ink-900 hover:text-cream-100">Send message</button>
                </div>
            </form>
        </div>
    </div>
</section>