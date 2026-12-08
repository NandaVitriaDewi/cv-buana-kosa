{{-- Data ($navbar: logo, name, tagline, menu) dikirim View Composer di AppServiceProvider dari CMS menu Navbar. Menempel di atas layar: transparan di atas hero, putih setelah digulir (atribut data-solid diatur Alpine siteHeader di app.js). Pasang sebelum hero. --}}
<header x-data="siteHeader" x-on:scroll.window.passive="update()" :data-solid="solid ? 'true' : 'false'"
        class="group fixed inset-x-0 top-0 z-50 border-b border-white/25 bg-transparent text-white transition-colors duration-300 data-[solid=true]:border-gray-200 data-[solid=true]:bg-white data-[solid=true]:text-navy data-[solid=true]:shadow-md">
    <div class="mx-auto flex max-w-[1118px] items-center justify-between px-6 pb-5 pt-6 transition-all duration-300 group-data-[solid=true]:py-3 lg:pb-[22px] lg:pt-[34px] lg:group-data-[solid=true]:py-3">
        <a href="{{ url('/') }}" class="flex items-center gap-5 [text-shadow:0_3px_4px_rgba(0,0,0,0.4)] group-data-[solid=true]:[text-shadow:none]">
            <img src="{{ $navbar['logo'] }}" alt="Logo {{ $navbar['name'] }}" class="h-12 w-auto rounded-[20px] sm:h-[53px]">
            <span>
                <span class="block text-lg font-bold leading-tight sm:text-xl">{{ $navbar['name'] }}</span>
                @if ($navbar['tagline'])
                    <span class="hidden text-[15px] group-data-[solid=true]:text-gray-500 sm:block">{{ $navbar['tagline'] }}</span>
                @endif
            </span>
        </a>

        <nav :class="open ? 'flex' : 'hidden md:flex'"
             class="absolute inset-x-0 top-full flex-col gap-1 border-b border-gray-200 bg-white px-6 py-3 shadow-lg md:static md:flex-row md:items-center md:gap-6 md:border-0 md:bg-transparent md:p-0 md:shadow-none">
            @foreach ($navbar['menu'] as $item)
                <a href="{{ url($item['path']) }}"
                   @if (request()->is(trim($item['path'], '/') ?: '/', trim($item['path'], '/').'/*')) aria-current="page" @endif
                   class="border-b-2 border-transparent py-2 text-lg font-bold transition [text-shadow:0_3px_4px_rgba(0,0,0,0.4)] hover:border-white/60 aria-[current=page]:border-white group-data-[solid=true]:[text-shadow:none] group-data-[solid=true]:hover:border-primary/40 group-data-[solid=true]:aria-[current=page]:border-primary group-data-[solid=true]:aria-[current=page]:text-primary md:py-1 lg:text-xl">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <button type="button" x-on:click="open = ! open" aria-label="Buka menu" class="md:hidden">
            <svg x-show="! open" class="size-7" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" /></svg>
            <svg x-show="open" style="display: none;" class="size-7" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
        </button>
    </div>
</header>