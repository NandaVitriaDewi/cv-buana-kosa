{{-- Props: value, label (wajib), accent (bool: angka berwarna oranye) --}}
@props(['value', 'label', 'accent' => false])

<div class="text-center">
    <p @class(['text-3xl font-extrabold', 'text-accent/90' => $accent, 'text-white' => ! $accent])>{{ $value }}</p>
    <p class="mt-1 text-lg font-semibold text-white">{{ $label }}</p>
</div>