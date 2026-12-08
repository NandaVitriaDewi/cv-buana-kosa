{{-- resources/views/components/web/coverflow-card.blade.php --}}
@props(['index', 'label' => null, 'size' => 'original'])

@php
    $widthClass = $size === 'small' 
        ? 'w-[220px] sm:w-[300px] lg:w-[380px]' 
        : 'w-[260px] sm:w-[400px] lg:w-[520px]';
@endphp

<article class="relative col-start-1 row-start-1 {{ $widthClass }} justify-self-center"
         :style="cardStyle({{ $index }})"
         :aria-hidden="offset({{ $index }}) !== 0 ? 'true' : 'false'">
    <div class="relative aspect-[26/34] overflow-hidden rounded-[24px] bg-navy shadow-2xl">
        {{ $slot }}
    </div>

    <button type="button" x-show="offset({{ $index }}) !== 0" x-on:click="go({{ $index }})"
            aria-label="Tampilkan {{ $label ?? 'kartu '.($index + 1) }}" class="absolute inset-0 z-10 cursor-pointer rounded-[24px]"></button>
</article>