{{-- Props: title, icon (nama ikon x-ui.icon) wajib; columns (1|2, default 1). Slot: field-field di dalam kartu. --}}
@props(['title', 'icon', 'columns' => 1])

<section class="rounded-xl border border-gray-200 bg-white">
    <header class="flex items-center gap-3 border-b border-gray-200 px-5 py-3.5">
        <x-ui.icon :name="$icon" class="size-5 text-gray-500" />
        <h3 class="text-sm font-semibold text-navy">{{ $title }}</h3>
    </header>

    <div @class(['grid gap-5 p-5', 'sm:grid-cols-2' => $columns === 2])>
        {{ $slot }}
    </div>
</section>