@props(['cert'])

@php
    $modalId  = 'cert-modal-' . ($cert->id ?? uniqid());
    $hasImage = $cert->image && file_exists(public_path($cert->image));
@endphp

{{-- <button> sungguhan: bisa difokus & dibuka dengan Enter/Space (sebelumnya <article onclick>) --}}
<button
    type="button"
    data-cert-open="{{ $modalId }}"
    aria-haspopup="dialog"
    class="group flex w-[300px] shrink-0 flex-col rounded-3xl border border-ink-900 bg-ink-900 p-2.5 text-left text-cream-100 transition duration-300 hover:-translate-y-1 hover:border-wine-500 hover:shadow-xl sm:w-[320px]"
>
    {{-- Thumbnail: seluruh sertifikat terlihat (object-contain), tidak terpotong --}}
    <span class="relative block aspect-[16/10] overflow-hidden rounded-2xl bg-cream-100">
        @if ($hasImage)
            <img
                src="{{ asset($cert->image) }}"
                alt="Certificate: {{ $cert->title }}"
                width="640" height="400" loading="lazy"
                class="size-full object-contain p-1 transition duration-700 group-hover:scale-105"
            >
        @else
            <span class="grid size-full place-items-center font-serif text-2xl italic text-wine-700">Certificate</span>
        @endif
    </span>

    <span class="flex grow flex-col gap-2 px-2.5 pb-1.5 pt-4">
        <span class="text-[13px] leading-snug text-mute">{{ $cert->issued_at }}</span>

        <span class="line-clamp-2 font-serif text-[24px] leading-[1.1]">{{ $cert->title }}</span>

        <span class="line-clamp-1 text-[14px] text-soft">
            {{ $cert->issuer }}@if ($cert->note) · {{ $cert->note }}@endif
        </span>

        <span class="mt-auto flex items-center justify-between pt-3 text-sm font-semibold">
            <span>View details</span>
            <svg class="size-4 text-wine-300 transition duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7"/><path d="M8 7h9v9"/></svg>
        </span>
    </span>
</button>

{{-- Pop-up detail --}}
<x-cert-detail :cert="$cert" :modalId="$modalId" />