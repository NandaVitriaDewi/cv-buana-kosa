{{-- resources/views/components/web/gallery-carousel.blade.php --}}
@props(['galleries', 'autoplay' => true])

<x-web.coverflow :count="$galleries->count()" :autoplay="$autoplay" tone="light" layout="fan">
    @foreach ($galleries as $gallery)
        {{-- TAMBAHIN :size="'small'" DI SINI --}}
        <x-web.coverflow-card :index="$loop->index" :label="$gallery->title" :size="'small'">
            <img src="{{ asset('storage/'.$gallery->image) }}" alt="{{ $gallery->title }}" loading="lazy"
                 class="absolute inset-0 h-full w-full object-cover">

            <div class="absolute inset-x-0 bottom-0 bg-linear-to-t from-navy/85 to-transparent p-5 pt-20 text-white transition-opacity duration-500 lg:p-7 lg:pt-24"
                 :class="offset({{ $loop->index }}) !== 0 ? 'opacity-0' : 'opacity-100'">
                <p class="text-lg font-semibold lg:text-xl">{{ $gallery->title }}</p>

                @if ($gallery->description)
                    <p class="mt-1 line-clamp-2 text-sm text-white/85">{{ $gallery->description }}</p>
                @endif
            </div>
        </x-web.coverflow-card>
    @endforeach
</x-web.coverflow>