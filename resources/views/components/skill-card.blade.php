@props(['skill'])
@php
    // Ikon  Lucide
    $icons = [
        'layout'   => 'M3 4h18v14H3zM8 21h8M12 18v3',
        'server'   => 'M3 4h18v6H3zM3 14h18v6H3zM7 7h.01M7 17h.01',
        'database' => 'M4 6c0-1.7 3.6-3 8-3s8 1.3 8 3-3.6 3-8 3-8-1.3-8-3zM4 6v12c0 1.7 3.6 3 8 3s8-1.3 8-3V6M4 12c0 1.7 3.6 3 8 3s8-1.3 8-3',
        'palette'  => 'M12 3l9 9-9 9-9-9z',
        'phone'    => 'M7 2h10v20H7zM11 18h2',
        'pen'      => 'M4 20h4L19 9l-4-4L4 16v4zM13.5 6.5l4 4',
        'cloud'    => 'M7 18a4 4 0 010-8 5 5 0 019.6-1A4.5 4.5 0 0117 18z',
        'brain'    => 'M9 3a3 3 0 00-3 3 3 3 0 00-2 5 3 3 0 002 5 3 3 0 003 3zM15 3a3 3 0 013 3 3 3 0 012 5 3 3 0 01-2 5 3 3 0 01-3 3z',
        'users'    => 'M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8z',
    ];
@endphp
<div class="group w-[min(300px,80vw)] shrink-0 rounded-[20px] border border-cream-100/15 bg-ink-800 p-7 transition duration-500 hover:-translate-y-1.5 hover:border-wine-500 hover:bg-wine-700">
    <svg aria-hidden="true" class="size-[30px] transition duration-500 group-hover:rotate-90" viewBox="0 0 24 24" fill="none" stroke="#F3EBDD" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons[$skill->icon] ?? $icons['layout'] }}"/></svg>
    <h3 class="mb-3 mt-4 font-serif text-[28px] leading-tight">{{ $skill->title }}</h3>
    <ul class="flex flex-wrap gap-2">
        @foreach ($skill->items as $item)
            <li class="rounded-full border border-cream-100/30 px-3 py-1 text-xs tracking-wide">{{ $item }}</li>
        @endforeach
    </ul>
</div>