<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('portfolio.name').' — Portofolio')</title>
    <meta name="description" content="@yield('description', config('portfolio.intro'))">
    <link rel="icon" href="/logo.png" type="image/png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    <script>document.documentElement.classList.add('js')</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body id="top">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-10000 focus:rounded focus:bg-cream-100 focus:px-4 focus:py-2 focus:text-ink-900">Lompat ke konten</a>

    <x-glow-cursor />

    <main id="main">
        @yield('content')
    </main>

    <footer class="bg-ink-900 px-[clamp(20px,6vw,96px)] py-12">
        <div class="wrap flex flex-wrap items-center justify-between gap-5 text-sm text-mute">
            <span class="flex items-center gap-3.5">
                <span class="grid size-8 md:size-9 place-items-center rounded-full border border-wine-500 font-serif text-[22px] font-semibold overflow-hidden p-1.5">
                    <img src="/logo.png" alt="" class="h-full w-full object-contain">
                </span>
                © {{ date('Y') }} {{ config('portfolio.name') }}
            </span>
            <button type="button" href="#top" class="link-underline uppercase tracking-[.14em] text-cream-100">Back to top</button>
        </div>
    </footer>
</body>
</html>