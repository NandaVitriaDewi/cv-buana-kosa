{{-- resources/views/components/ui/button.blade.php --}}
{{-- Props: variant (primary|secondary|danger|accent|navy|glass), size (md|lg|xl), pill (bool). Tambahkan href agar tampil sebagai link. --}}
@props(['variant' => 'primary', 'size' => 'md', 'pill' => false])

@php
    $tag = $attributes->has('href') ? 'a' : 'button';

    $classes = implode(' ', [
        'inline-flex items-center justify-center gap-2 font-semibold transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:opacity-50 disabled:pointer-events-none',
        $pill ? 'rounded-full' : 'rounded-lg',
        match ($size) {
            'xl' => 'px-10 py-4 text-xl',
            'lg' => 'px-6 py-3 text-base',
            default => 'px-4 py-2 text-sm',
        },
        match ($variant) {
            'secondary' => 'border border-gray-300 bg-white text-gray-700 shadow-sm hover:bg-gray-50 hover:text-gray-900 focus-visible:ring-primary',
            'danger' => 'bg-red-600 text-white shadow-sm hover:bg-red-700 hover:shadow focus-visible:ring-red-500',
            'accent' => 'bg-accent text-white shadow-md hover:bg-accent/90 hover:shadow-lg hover:-translate-y-0.5 focus-visible:ring-accent',
            'navy' => 'bg-navy text-white shadow-sm hover:bg-navy/90 hover:shadow focus-visible:ring-navy',
            'glass' => 'bg-white/10 text-white border border-white/30 backdrop-blur-md shadow-sm hover:bg-white/20 hover:border-white/50 hover:-translate-y-0.5 focus-visible:ring-white',
            default => 'bg-primary text-white shadow-sm hover:bg-primary/90 hover:shadow focus-visible:ring-primary',
        },
    ]);
@endphp

<{{ $tag }} {{ $attributes->merge($tag === 'button' ? ['type' => $attributes->get('type', 'submit'), 'class' => $classes] : ['class' => $classes]) }}>
    {{ $slot }}
</{{ $tag }}>