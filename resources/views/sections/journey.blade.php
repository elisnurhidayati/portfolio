<section id="journey" class="section-pad bg-ink-900 text-cream-100">
    <div class="wrap">
        <!-- Section Heading -->
        <div class="mb-16">
            <x-section-heading number="02" label="Journey">
                Step by <em>step</em>.
            </x-section-heading>
        </div>

        @php
            $categories = [
                'education' => [
                    'title' => 'Education',
                    'icon'  => '<path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>',
                ],
                'work' => [
                    'title' => 'Experience',
                    'icon'  => '<rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>',
                ],
                'organization' => [
                    'title' => 'Organization',
                    'icon'  => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
                ],
            ];

            $groupedExperiences = $experiences->groupBy('category');
        @endphp

        <!-- 3 Columns Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 lg:gap-8">
            @foreach ($categories as $key => $cat)
                @php
                    $items = $groupedExperiences->get($key, collect());
                    $count = $items->count();
                @endphp
                <div class="flex flex-col">
                    <!-- Column Header -->
                    <div class="flex items-center justify-between border-b border-cream-100/15 pb-6 mb-10">
                        <div class="flex items-center gap-4">
                            <div class="flex size-12 items-center justify-center rounded-full bg-wine-500/15 text-wine-500 border border-wine-500/30">
                                <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    {!! $cat['icon'] !!}
                                </svg>
                            </div>
                            <h3 class="font-serif text-[26px] tracking-wide">{{ $cat['title'] }}</h3>
                        </div>
                        <span class="text-[11px] uppercase tracking-[.2em] text-mute">{{ $count }} {{ $count > 1 ? 'ENTRIES' : 'ENTRY' }}</span>
                    </div>

                    <!-- Column Timeline List -->
                    <div class="relative pl-6 overflow-y-auto scrollbar-minimal" style="max-height: 350px;">
                        <div aria-hidden="true" class="absolute bottom-2 left-0 top-2 w-px bg-cream-100/15"></div>
                        <div data-timeline-line aria-hidden="true" class="absolute bottom-2 left-0 top-2 w-px origin-top bg-wine-500"></div>

                        @foreach ($items as $item)
                            <x-timeline-item :item="$item" />
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>