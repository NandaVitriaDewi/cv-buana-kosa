{{-- Props: name (wajib), label, type (default text), value --}}
@props(['name', 'label' => null, 'type' => 'text', 'value' => null])

<div>
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-gray-700">{{ $label }}</label>
    @endif

    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
           @unless ($type === 'password') value="{{ $value }}" @endunless
           {{ $attributes->merge(['class' => 'mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary sm:text-sm']) }}>

    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>