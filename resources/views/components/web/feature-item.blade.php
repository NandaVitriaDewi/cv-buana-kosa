{{-- resources/views/components/web/feature-item.blade.php --}}
@props(['icon', 'title', 'description', 'variant' => 'card'])

@php
    $isStrip = $variant === 'strip';
    
    // Warna adaptif
    $iconColor = $isStrip ? 'text-primary' : 'text-accent';
    $titleColor = 'text-black'; 
    $descColor = $isStrip ? 'text-black' : 'text-gray-600'; 
@endphp

<div {{ $attributes->class('flex flex-col') }}>
    {{-- Ikon diseragamkan jadi size-9 --}}
    <x-ui.icon :name="$icon" class="size-9 shrink-0 {{ $iconColor }}" />

    {{-- Margin top dikurangi biar gak terlalu turun --}}
    <h3 @class([
        'mt-3 ' . $titleColor,
        'text-lg font-semibold' => $isStrip, // text-lg biar gak terlalu gede
        'text-base font-medium' => !$isStrip
    ])>{{ $title }}</h3>
    
    <p @class([
        $descColor,
        'mt-2 text-sm' => $isStrip, // mt-2 biar rapet
        'mt-3 text-sm' => !$isStrip // text-sm biar proporsional
    ])>{{ $description }}</p>
</div>