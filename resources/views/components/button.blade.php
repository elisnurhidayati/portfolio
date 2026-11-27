@props(['href' => '#', 'variant' => 'fill'])
@php
    $styles = [
        'fill'  => 'bg-wine-700 text-cream-100 hover:bg-wine-500',
        'line'  => 'border border-cream-100/50 text-cream-100 hover:bg-cream-100 hover:text-ink-900',
        'cream' => 'bg-cream-100 text-wine-900 hover:bg-ink-900 hover:text-cream-100',
    ];
@endphp
<a href="{{ $href }}" {{ $attributes->class(['inline-block rounded-full px-9 py-4 font-medium tracking-wide transition duration-300 hover:-translate-y-0.5', $styles[$variant]]) }}>{{ $slot }}</a>