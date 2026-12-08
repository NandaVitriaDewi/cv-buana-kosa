{{-- Props: sectors (koleksi layanan aktif, wajib), autoplay (bool, default true) --}}
@props(['sectors', 'autoplay' => true])

<x-web.coverflow :count="$sectors->count()" :autoplay="$autoplay">
    @foreach ($sectors as $sector)
        <x-web.coverflow-card :index="$loop->index" :label="$sector->title">
            <img src="{{ asset('storage/'.$sector->image) }}" alt="{{ $sector->title }}" loading="lazy"
                 class="absolute inset-0 h-full w-full object-cover">

            <div class="absolute inset-x-0 bottom-0 bg-linear-to-t from-navy via-navy/85 to-transparent px-5 pb-5 pt-28 text-white transition-opacity duration-500 sm:px-7 sm:pb-7 lg:px-8 lg:pb-8 lg:pt-36"
                 :class="offset({{ $loop->index }}) !== 0 ? 'opacity-0' : 'opacity-100'">
                <h3 class="text-xl font-extrabold sm:text-2xl lg:text-3xl">{{ $sector->title }}</h3>
                <p class="mt-2 line-clamp-3 text-sm text-white/90 lg:text-base">{{ $sector->summary }}</p>

                @if ($sector->coverage_items)
                    <ul class="mt-4 flex flex-wrap gap-2 text-xs">
                        @foreach (collect($sector->coverage_items)->take(3) as $item)
                            <li class="rounded-full bg-white/15 px-3 py-1">{{ $item }}</li>
                        @endforeach
                    </ul>
                @endif

                <x-ui.button :href="route('sectors.show', $sector->slug)" variant="accent" :pill="true" class="mt-5"
                             x-bind:tabindex="offset({{ $loop->index }}) !== 0 ? -1 : 0">
                    Selengkapnya
                </x-ui.button>
            </div>
        </x-web.coverflow-card>
    @endforeach
</x-web.coverflow>