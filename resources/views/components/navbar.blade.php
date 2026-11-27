@php
    $navLinks = [
        'About'         => '#about',
        'Journey'       => '#journey',
        'Project'       => '#work',
        'Certification' => '#certs',
        'Skill'         => '#skills',
    ];

    // Tab bar mobile: label pendek + ikon (path SVG, stroke 1.8)
    $tabs = [
        ['About',   '#about',   '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>'],
        ['Journey', '#journey', '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>'],
        ['Work',    '#work',    '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>'],
        ['Certs',   '#certs',   '<circle cx="12" cy="9" r="6"/><path d="M8.5 14.5 7 22l5-3 5 3-1.5-7.5"/>'],
        ['Skills',  '#skills',  '<path d="m16 18 6-6-6-6"/><path d="m8 6-6 6 6 6"/>'],
        ['Contact', '#contact', '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 7L2 7"/>'],
    ];
@endphp

<header
    class="floating-navbar"
    data-floating-navbar
    data-scroll-threshold="40"
    data-collapsed="false"
    data-scrolled="false"
>
    {{-- SHELL: area hover/focus (mencakup panel + dropdown mobile) --}}
    <div class="floating-navbar__shell" data-navbar-shell>

        <nav class="floating-navbar__panel" aria-label="Main navigation">

            {{-- BRAND / LOGO --}}
            <a
                href="#top"
                class="floating-navbar__brand"
                data-navbar-brand
                aria-label="Toggle navigation"
                aria-expanded="true"
            >
                <span class="floating-navbar__logo">
                    <img src="/logo.png" alt="">
                </span>

                <span class="floating-navbar__brand-name floating-navbar__expandable">
                    {{ data_get($profile ?? null, 'name', 'Your Name') }}
                </span>
            </a>

            {{-- DESKTOP NAVIGATION --}}
            <div class="floating-navbar__desktop floating-navbar__expandable">
                @foreach ($navLinks as $label => $url)
                    <a
                        href="{{ $url }}"
                        class="floating-navbar__link"
                        data-navbar-link
                    >{{ $label }}</a>
                @endforeach

                <a
                    href="#contact"
                    class="floating-navbar__contact"
                    data-navbar-link
                >Contact</a>
            </div>
        </nav>
    </div>
</header>

{{-- MOBILE: BOTTOM TAB BAR (mudah dijangkau jempol) --}}
<nav
    class="floating-tabbar"
    data-floating-tabbar
    aria-label="Mobile navigation"
>
    <ul class="floating-tabbar__list">
        @foreach ($tabs as [$label, $url, $icon])
            <li class="floating-tabbar__item">
                <a
                    href="{{ $url }}"
                    class="floating-tabbar__link"
                    data-navbar-link
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                         aria-hidden="true">{!! $icon !!}</svg>
                    <span>{{ $label }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</nav>