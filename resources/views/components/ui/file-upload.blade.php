{{-- Props: name (wajib), label, current (URL gambar saat ini, untuk halaman edit) --}}
@props(['name', 'label' => null, 'current' => null])

<div class="space-y-2"
     x-data="{
         preview: @js($current),
         pick(e) {
             const file = e.target.files[0];
             if (file) this.preview = URL.createObjectURL(file);
         },
     }">
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-gray-700">{{ $label }}</label>
    @endif

    <input type="file" id="{{ $name }}" name="{{ $name }}" accept="image/*"
           @change="pick($event)"
           {{ $attributes->merge(['class' => 'block w-full text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-primary file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-primary/90']) }}>

    <img x-show="preview" :src="preview" alt="Preview" class="h-32 rounded-lg object-cover">

    @error($name)
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>