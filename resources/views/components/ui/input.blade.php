{{-- Props: name (wajib), label, type (default text), value, dark (bool: untuk latar gelap seperti halaman login), toggle (bool: tombol mata untuk menampilkan atau menyembunyikan isi, khusus type password) --}}
@props(['name', 'label' => null, 'type' => 'text', 'value' => null, 'dark' => false, 'toggle' => false])

<div>
    @if ($label)
        <label for="{{ $name }}" @class(['block text-sm font-medium', 'text-gray-700' => ! $dark, 'mb-1 text-white drop-shadow' => $dark])>{{ $label }}</label>
    @endif

    <div class="relative" @if ($toggle && $type === 'password') x-data="passwordField" @endif>
        <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
               @if ($toggle && $type === 'password') :type="visible ? 'text' : 'password'" @endif
               @unless ($type === 'password') value="{{ $value }}" @endunless
               {{ $attributes->class([
                   'block w-full shadow-sm sm:text-sm',
                   'pe-11' => $toggle && $type === 'password',
                   'mt-1 rounded-lg border-gray-300 focus:border-primary focus:ring-primary' => ! $dark,
                   'rounded-lg border-0 bg-white/95 px-4 py-2.5 text-gray-900 focus:outline-none focus:ring-2 focus:ring-accent' => $dark,
               ]) }}>

        @if ($toggle && $type === 'password')
            <button type="button" x-on:click="toggle()" :aria-label="visible ? 'Sembunyikan password' : 'Tampilkan password'"
                    @class(['absolute inset-y-0 end-0 flex items-center px-3', 'mt-1 text-gray-400 hover:text-gray-600' => ! $dark, 'text-gray-500 hover:text-gray-700' => $dark])>
                <x-ui.icon name="eye" class="size-5" x-show="! visible" />
                <x-ui.icon name="eye-slash" class="size-5" x-show="visible" style="display: none;" />
            </button>
        @endif
    </div>

    @error($name)
        <p @class(['mt-1 text-sm', 'text-red-600' => ! $dark, 'text-red-400' => $dark])>{{ $message }}</p>
    @enderror
</div>