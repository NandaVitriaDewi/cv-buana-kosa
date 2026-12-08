{{-- Data ($footer) dikirim View Composer di AppServiceProvider dari CMS menu Footer dan Navbar. --}}
<footer class="bg-navy text-white">
    <div class="mx-auto grid max-w-[1125px] gap-10 px-6 pb-12 pt-16 lg:grid-cols-[475px_260px_390px] lg:gap-0 lg:px-0">
        <div>
            <a href="{{ url('/') }}" class="flex items-center gap-4">
                <img src="{{ $footer['logo'] }}" alt="Logo {{ $footer['name'] }}" class="h-[53px] w-auto rounded-[20px]">
                <span>
                    <span class="block text-lg font-bold">{{ $footer['name'] }}</span>
                    @if ($footer['tagline'])
                        <span class="block text-sm">{{ $footer['tagline'] }}</span>
                    @endif
                </span>
            </a>

            <p class="mt-5 max-w-sm text-[15px] leading-relaxed">{{ $footer['description'] }}</p>

            @if ($footer['badges'])
                <div class="mt-6 flex flex-wrap gap-3 text-xs font-bold">
                    @foreach ($footer['badges'] as $badge)
                        <span class="rounded-md bg-white/10 px-4 py-2">{{ $badge }}</span>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="lg:pl-6">
            <h3 class="text-sm font-bold uppercase">{{ $footer['navigation_title'] }}</h3>
            <ul class="mt-5 space-y-3 text-sm">
                @foreach ($footer['navigation'] as $link)
                    <li><a href="{{ url($link['path']) }}" class="hover:underline">{{ $link['label'] }}</a></li>
                @endforeach
            </ul>
        </div>

        <div>
            <h3 class="text-sm font-bold uppercase">{{ $footer['office_title'] }}</h3>
            <ul class="mt-5 space-y-4 text-xs">
                <li class="flex items-start gap-3">
                    <x-ui.icon name="map-pin" class="size-5 shrink-0" />
                    <span>{{ $footer['address'] }}</span>
                </li>
                <li class="flex items-center gap-3">
                    <x-ui.icon name="phone" class="size-5 shrink-0" />
                    <a href="tel:{{ $footer['phone'] }}" class="hover:underline">{{ $footer['phone'] }}</a>
                </li>
                <li class="flex items-center gap-3">
                    <x-ui.icon name="envelope" class="size-5 shrink-0" />
                    <a href="mailto:{{ $footer['email'] }}" class="hover:underline">{{ $footer['email'] }}</a>
                </li>
                <li class="flex items-start gap-3">
                    <x-ui.icon name="clock" class="size-5 shrink-0" />
                    <span>
                        {{ $footer['hours'] }}
                        @if ($footer['hours_note'])
                            <span class="block text-white/70">{{ $footer['hours_note'] }}</span>
                        @endif
                    </span>
                </li>
            </ul>
        </div>
    </div>

    <div class="border-t border-black/20 bg-black/35">
        <p class="mx-auto max-w-[1125px] px-6 py-5 text-xs lg:px-9">{{ $footer['copyright'] }}</p>
    </div>
</footer>