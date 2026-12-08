{{-- resources/views/components/web/coverflow-card.blade.php --}}
@props(['index', 'label' => null, 'size' => 'original'])

@php
    $isSmall = $size === 'small';
    $widthClass = $isSmall 
        ? 'w-[240px] sm:w-[300px] lg:w-[340px]' 
        : 'w-[260px] sm:w-[400px] lg:w-[520px]';
@endphp

{{-- IKI UDAH GUE BERSIHIN TOTAL DARI CLASS GROUP/HOVER --}}
<article class="relative col-start-1 row-start-1 {{ $widthClass }} justify-self-center transition-all duration-500 ease-out"
         :style="cardStyle({{ $index }})"
         :aria-hidden="offset({{ $index }}) !== 0 ? 'true' : 'false'">
    
    <div class="relative aspect-[26/34] overflow-hidden rounded-[24px] bg-navy shadow-xl">
        {{ $slot }}
    </div>

    <button type="button" x-show="offset({{ $index }}) !== 0" x-on:click="go({{ $index }})"
            aria-label="Tampilkan {{ $label ?? 'kartu '.($index + 1) }}" class="absolute inset-0 z-10 cursor-pointer rounded-[24px]"></button>
</article>