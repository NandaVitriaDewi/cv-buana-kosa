{{-- Props: name (wajib), label, current (URL gambar saat ini, untuk halaman edit). Klik "Telusuri" atau tarik-lepas foto ke kotak. --}}
@props(['name', 'label' => null, 'current' => null])

<div x-data="fileUpload(@js($current))" class="space-y-2">
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-gray-700">{{ $label }}</label>
    @endif

    <label for="{{ $name }}"
           x-on:dragover.prevent="dragging = true" x-on:dragleave.prevent="dragging = false" x-on:drop.prevent="drop($event)"
           :class="dragging ? 'border-primary bg-soft' : 'border-gray-300 bg-white hover:border-primary/60 hover:bg-gray-50'"
           class="flex cursor-pointer flex-col items-center justify-center gap-3 rounded-xl border-2 border-dashed px-4 py-6 text-center transition">
        <img x-show="preview" :src="preview" alt="Pratinjau" class="max-h-44 rounded-lg object-cover shadow-sm" style="display: none;">

        <span class="flex items-center gap-2 text-sm text-gray-600">
            <x-ui.icon name="photo" class="size-5 text-gray-400" />
            <span>Tarik &amp; lepas foto ke sini atau <span class="font-semibold text-primary">Telusuri</span></span>
        </span>

        <input type="file" id="{{ $name }}" name="{{ $name }}" accept="image/*" x-ref="input" x-on:change="pick($event)" class="sr-only" {{ $attributes }}>
    </label>

    @error($name)
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>