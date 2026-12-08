{{-- Props: tidak ada. Butuh scope Alpine "sidebarOpen" dari layout (tombol hamburger di layar kecil). --}}
<header class="sticky top-0 z-30 flex h-16 items-center border-b border-gray-200 bg-white/90 px-4 backdrop-blur sm:px-6 lg:px-8">
    <button type="button" x-on:click="sidebarOpen = true" aria-label="Buka menu"
            class="rounded-md p-2 text-gray-500 hover:bg-gray-100 lg:hidden">
        <x-ui.icon name="bars-3" class="size-6" />
    </button>

    <div class="ms-auto flex items-center gap-2">
        <a href="{{ url('/') }}" target="_blank" rel="noopener"
           class="hidden items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-100 sm:inline-flex">
            <x-ui.icon name="globe-alt" class="size-5" />
            Lihat Website
        </a>

        <x-ui.dropdown align="right" width="48">
            <x-slot name="trigger">
                <button class="flex items-center gap-3 rounded-lg px-2 py-1.5 transition hover:bg-gray-100 focus:outline-none">
                    <span class="flex size-9 items-center justify-center rounded-full bg-navy text-sm font-bold text-white">
                        {{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                    </span>

                    <span class="hidden text-start sm:block">
                        <span class="block text-sm font-semibold text-navy">{{ Auth::user()->name }}</span>
                        <span class="block text-xs text-gray-500">{{ Auth::user()->email }}</span>
                    </span>

                    <x-ui.icon name="chevron-down" class="size-4 text-gray-400" />
                </button>
            </x-slot>

            <x-slot name="content">
                <x-ui.dropdown-link :href="url('/')" target="_blank">Lihat Website</x-ui.dropdown-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-ui.dropdown-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        Log Out
                    </x-ui.dropdown-link>
                </form>
            </x-slot>
        </x-ui.dropdown>
    </div>
</header>