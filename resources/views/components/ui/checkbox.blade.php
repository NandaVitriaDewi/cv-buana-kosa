{{-- resources/views/components/ui/checkbox.blade.php --}}
{{-- Props: name (wajib), label, checked (bool), dark (bool, default false). Nilai terkirim 1 jika dicentang, 0 jika tidak. --}}
@props(['name', 'label' => null, 'checked' => false, 'dark' => false])

<div>
    <label for="{{ $name }}" class="inline-flex items-center gap-2">
        <input type="hidden" name="{{ $name }}" value="0">
        <input type="checkbox" id="{{ $name }}" name="{{ $name }}" value="1" @checked($checked)
               {{ $attributes->merge([
                   'class' => 'size-4 rounded ' . ($dark
                       ? 'border-white/50 bg-white/20 text-accent focus:ring-accent'
                       : 'border-gray-300 text-primary shadow-sm focus:ring-primary')
               ]) }}>
        @if ($label)
            <span @class([
                'text-sm',
                'text-white drop-shadow' => $dark,
                'text-gray-700' => ! $dark,
            ])>{{ $label }}</span>
        @endif
    </label>

    @error($name)
        <p class="mt-1 text-sm {{ $dark ? 'text-red-400' : 'text-red-600' }}">{{ $message }}</p>
    @enderror
</div>