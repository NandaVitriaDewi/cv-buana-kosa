{{-- Props: name (wajib), label, checked (bool). Nilai terkirim 1 jika dicentang, 0 jika tidak. --}}
@props(['name', 'label' => null, 'checked' => false])

<div>
    <label for="{{ $name }}" class="inline-flex items-center gap-2">
        <input type="hidden" name="{{ $name }}" value="0">
        <input type="checkbox" id="{{ $name }}" name="{{ $name }}" value="1" @checked($checked)
               {{ $attributes->merge(['class' => 'rounded border-gray-300 text-primary shadow-sm focus:ring-primary']) }}>
        @if ($label)
            <span class="text-sm text-gray-700">{{ $label }}</span>
        @endif
    </label>

    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>