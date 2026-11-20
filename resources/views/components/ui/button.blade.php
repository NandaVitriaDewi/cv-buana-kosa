{{-- Props: variant (primary|secondary|danger|accent), size (md|lg), pill (bool). Tambahkan href agar tampil sebagai link. --}}
@props(['variant' => 'primary', 'size' => 'md', 'pill' => false])

@php
    $tag = $attributes->has('href') ? 'a' : 'button';

    $classes = implode(' ', [
        'inline-flex items-center justify-center gap-2 font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:opacity-50',
        $pill ? 'rounded-full' : 'rounded-lg',
        match ($size) {
            'lg' => 'px-6 py-3 text-base',
            default => 'px-4 py-2 text-sm',
        },
        match ($variant) {
            'secondary' => 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 focus-visible:ring-primary',
            'danger' => 'bg-red-600 text-white hover:bg-red-700 focus-visible:ring-red-500',
            'accent' => 'bg-accent text-white hover:bg-accent/90 focus-visible:ring-accent',
            default => 'bg-primary text-white hover:bg-primary/90 focus-visible:ring-primary',
        },
    ]);
@endphp

<{{ $tag }} {{ $attributes->merge($tag === 'button' ? ['type' => 'submit', 'class' => $classes] : ['class' => $classes]) }}>
    {{ $slot }}
</{{ $tag }}>