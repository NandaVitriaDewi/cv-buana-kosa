{{-- Props: href, icon (nama ikon x-ui.icon), title, description (semuanya wajib) --}}
@props(['href', 'icon', 'title', 'description'])

<a href="{{ $href }}" class="group flex items-center gap-4 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm transition hover:border-primary hover:shadow-md">
    <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-soft text-primary transition group-hover:bg-primary group-hover:text-white">
        <x-ui.icon :name="$icon" class="size-5" />
    </span>

    <span class="min-w-0">
        <span class="block text-sm font-semibold text-navy">{{ $title }}</span>
        <span class="block truncate text-xs text-gray-500">{{ $description }}</span>
    </span>
</a>