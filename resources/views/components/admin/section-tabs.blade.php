{{-- Props: page (kunci halaman), tabs (array dari SettingService::tabs), current (kunci section aktif), semuanya wajib. Tiap tab membuka halaman edit section-nya. --}}
@props(['page', 'tabs', 'current'])

<nav class="flex gap-1 overflow-x-auto border-b border-gray-200 px-4 py-3 sm:px-6" aria-label="Bagian halaman">
    @foreach ($tabs as $key => $tab)
        <a href="{{ route('admin.settings.edit', [$page, $key]) }}"
           @if ($key === $current) aria-current="page" @endif
           class="group inline-flex shrink-0 items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-gray-500 transition hover:bg-gray-100 hover:text-gray-700 aria-[current=page]:bg-soft aria-[current=page]:text-primary">
            <x-ui.icon :name="$tab['icon']" class="size-4 text-gray-400 group-aria-[current=page]:text-primary" />
            {{ $loop->iteration }}. {{ $tab['label'] }}
        </a>
    @endforeach
</nav>