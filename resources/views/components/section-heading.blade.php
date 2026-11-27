@props(['number', 'label', 'dark' => true])
<div {{ $attributes->class('mb-10 md:mb-14') }} data-reveal>
    <div class="mb-5 flex items-center gap-3 md:mb-6 md:gap-[18px]">
        <span aria-hidden="true" class="block h-px w-10 md:w-16 {{ $dark ? 'bg-wine-500' : 'bg-wine-700' }}"></span>
        <span class="text-[12px] uppercase tracking-[.3em] md:text-[13px] {{ $dark ? 'text-mute' : 'text-wine-700' }}">{{ $number }} — {{ $label }}</span>
    </div>
    <h2 class="text-balance font-serif text-[clamp(40px,5.6vw,80px)] font-medium leading-[1.02] tracking-tight">{{ $slot }}</h2>
</div>