{{-- resources/views/components/web/coverflow.blade.php --}}
@props(['count', 'autoplay' => true, 'tone' => 'dark', 'layout' => 'flat'])

<div x-data="coverflow(@js($count), @js($autoplay), @js($layout))" x-cloak
     x-on:mouseenter="pause()" x-on:mouseleave="resume()"
     x-on:keydown.left.prevent="prev()" x-on:keydown.right.prevent="next()"
     x-on:touchstart.passive="touchStart($event)" x-on:touchend.passive="touchEnd($event)"
     tabindex="0" class="relative mx-auto max-w-[1320px] overflow-hidden outline-none">
    
    {{-- Tambahin pb-20 biar gak mentok ke bawah --}}
    <div class="grid py-8 pb-24 lg:py-10 lg:pb-28"> 
        {{ $slot }}
    </div>

    @if ($count > 1)
        <button type="button" x-on:click="prev()" aria-label="Sebelumnya"
                class="absolute left-3 top-1/2 z-30 flex size-12 -translate-y-1/2 items-center justify-center rounded-full bg-white/95 text-navy shadow-lg transition hover:bg-accent hover:text-white sm:left-10 lg:left-[60px] lg:size-[60px]">
            <x-ui.icon name="arrow-right" class="size-6 rotate-180" />
        </button>

        <button type="button" x-on:click="next()" aria-label="Berikutnya"
                class="absolute right-3 top-1/2 z-30 flex size-12 -translate-y-1/2 items-center justify-center rounded-full bg-white/95 text-navy shadow-lg transition hover:bg-accent hover:text-white sm:right-10 lg:right-[60px] lg:size-[60px]">
            <x-ui.icon name="arrow-right" class="size-6" />
        </button>

        <p @class(['pb-2 text-center text-sm', 'text-white/80' => $tone === 'dark', 'text-gray-500' => $tone !== 'dark'])>
            <span x-text="active + 1"></span> / {{ $count }}
        </p>
    @endif
</div>