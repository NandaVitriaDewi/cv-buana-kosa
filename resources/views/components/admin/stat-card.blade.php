{{-- Props: label, value, icon (nama ikon x-ui.icon) wajib; tone (primary|navy|accent|green), hint (keterangan kecil), href (link "Kelola") opsional. --}}
@props(['label', 'value', 'icon', 'tone' => 'primary', 'hint' => null, 'href' => null])

<div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg">
    <div @class([
        'absolute inset-x-0 top-0 h-1',
        'bg-primary' => $tone === 'primary',
        'bg-navy' => $tone === 'navy',
        'bg-accent' => $tone === 'accent',
        'bg-emerald-500' => $tone === 'green',
    ])></div>

    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-gray-500">{{ $label }}</p>
            <p class="mt-2 text-4xl font-extrabold text-navy">{{ $value }}</p>
        </div>

        <span @class([
            'flex size-12 shrink-0 items-center justify-center rounded-xl',
            'bg-primary/10 text-primary' => $tone === 'primary',
            'bg-navy/10 text-navy' => $tone === 'navy',
            'bg-accent/10 text-accent' => $tone === 'accent',
            'bg-emerald-100 text-emerald-600' => $tone === 'green',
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