{{-- Props: name (wajib), label, value. Atribut lain (rows, required, dll.) diteruskan otomatis. --}}
@props(['name', 'label' => null, 'value' => null])

<div>
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-gray-700">{{ $label }}</label>
    @endif

    <textarea id="{{ $name }}" name="{{ $name }}"
              {{ $attributes->merge(['rows' => 4, 'class' => 'mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary sm:text-sm']) }}>{{ $value }}</textarea>

    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>