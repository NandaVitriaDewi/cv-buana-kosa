{{-- resources/views/components/admin/sidebar.blade.php --}}
{{-- Props: menu (default dari config/admin.php), badges (angka di samping menu, dikirim View Composer di AppServiceProvider). Butuh scope Alpine "sidebarOpen" dari layout. Menu tanpa route tampil nonaktif ("Segera"). --}}
@props(['menu' => config('admin.menu'), 'badges' => []])

{{-- Overlay Mobile (Gelap di belakang sidebar) --}}
<div x-show="sidebarOpen" x-transition.opacity x-on:click="sidebarOpen = false" style="display: none;"
     class="fixed inset-0 z-40 bg-navy/60 backdrop-blur-sm lg:hidden"></div>

{{-- Sidebar Utama: Navy Gelap --}}
<aside x-cloak :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
       class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-e border-navy/50 bg-navy text-white transition-transform duration-200 lg:translate-x-0 shadow-2xl">
    
    {{-- Header Logo --}}
    <div class="flex h-16 shrink-0 items-center justify-between border-b border-white/10 px-6">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <x-application-logo class="h-9 w-auto" />
            <span class="text-sm font-bold leading-tight text-white">
                {{ config('app.name') }}
                <span class="block text-xs font-normal text-gray-300">Panel Admin</span>
            </span>
        </a>

        <button type="button" x-on:click="sidebarOpen = false" aria-label="Tutup menu"
                class="rounded-md p-1 text-gray-400 hover:bg-white/10 hover:text-white lg:hidden">
            <x-ui.icon name="x-mark" class="size-6" />
        </button>
    </div>

    {{-- List Menu --}}
    <nav class="flex-1 space-y-6 overflow-y-auto px-4 py-6">
        @foreach ($menu as $group)
            <div x-data="{ open: true }">
                @isset($group['label'])
                    <button type="button" x-on:click="open = ! open"
                            class="flex w-full items-center justify-between px-3 pb-2 text-xs font-bold uppercase tracking-wider text-gray-400 hover:text-white transition-colors">
                        {{ $group['label'] }}
                        <x-ui.icon name="chevron-down" class="size-4 transition-transform" x-bind:class="open ? 'rotate-180' : ''" />
                    </button>
                @endisset

                <ul x-show="open" x-transition class="space-y-1 mt-2">
                    @foreach ($group['items'] as $item)
                        <li>
                            @if ($item['route'] ?? null)
                                <a href="{{ route($item['route'], $item['params'] ?? []) }}"
                                   @if (request()->is($item['active'])) aria-current="page" @endif
                                   class="group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-gray-300 transition-all 
                                          hover:bg-white/10 hover:text-white 
                                          aria-[current=page]:bg-white/10 aria-[current=page]:text-accent aria-[current=page]:font-semibold aria-[current=page]:shadow-sm">
                                    
                                    <x-ui.icon :name="$item['icon']" class="size-5 text-gray-400 transition-colors group-hover:text-white group-aria-[current=page]:text-accent" />
                                    
                                    {{ $item['label'] }}

                                    {{-- Badge Notifikasi --}}
                                    @if (($badges[$item['badge'] ?? ''] ?? 0) > 0)
                                        <span class="ms-auto rounded-full bg-accent px-2 py-0.5 text-[10px] font-bold text-white shadow-sm">
                                            {{ $badges[$item['badge']] }}
                                        </span>
                                    @endif
                                </a>
                            @else
                                {{-- Menu Nonaktif --}}
                                <span class="flex cursor-not-allowed items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-gray-500" title="Segera tersedia">
                                    <x-ui.icon :name="$item['icon']" class="size-5 text-gray-600" />
                                    {{ $item['label'] }}
                                    <span class="ms-auto rounded bg-white/5 px-1.5 py-0.5 text-[10px] font-semibold uppercase text-gray-400">Segera</span>
                                </span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>
</aside>