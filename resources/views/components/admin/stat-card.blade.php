{{-- resources/views/components/admin/stat-card.blade.php --}}
@props(['label', 'value', 'icon', 'tone' => 'primary', 'hint' => null, 'href' => null])

<div @class([
    'group relative overflow-hidden rounded-2xl border p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg',
    'bg-gradient-to-br from-violet-50 via-white to-white border-violet-100' => $tone === 'primary',
    'bg-gradient-to-br from-sky-50 via-white to-white border-sky-100' => $tone === 'navy',
    'bg-gradient-to-br from-amber-50 via-white to-white border-amber-100' => $tone === 'green',
    'bg-gradient-to-br from-rose-50 via-white to-white border-rose-100' => $tone === 'accent',
])>
    <div @class([
        'absolute inset-x-0 top-0 h-1',
        'bg-violet-400' => $tone === 'primary',
        'bg-sky-400' => $tone === 'navy',
        'bg-amber-400' => $tone === 'green',
        'bg-rose-400' => $tone === 'accent',
    ])></div>

    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-gray-500">{{ $label }}</p>
            <p class="mt-2 text-4xl font-extrabold text-navy">{{ $value }}</p>
        </div>

        <span @class([
            'flex size-12 shrink-0 items-center justify-center rounded-full',
            'bg-violet-100 text-violet-600' => $tone === 'primary',
            'bg-sky-100 text-sky-600' => $tone === 'navy',
            'bg-amber-100 text-amber-600' => $tone === 'green',
            'bg-rose-100 text-rose-600' => $tone === 'accent',
        ])>
            <x-ui.icon :name="$icon" class="size-6" />
        </span>
    </div>

    @if ($hint)
        <p class="mt-3 text-xs text-gray-500">{{ $hint }}</p>
    @endif

    @if ($href)
        <a href="{{ $href }}" class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-primary hover:underline">
            Kelola
            <x-ui.icon name="arrow-right" class="size-4" />
        </a>
    @endif
</div>