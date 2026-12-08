{{-- Props: title (wajib), href dan linkLabel (link di kanan atas, opsional). Slot: isi panel. Slot bernama "footer": tombol di bagian bawah (opsional). --}}
@props(['title', 'href' => null, 'linkLabel' => 'Lihat semua'])

<section {{ $attributes->class('flex flex-col rounded-2xl border border-gray-200 bg-white shadow-sm') }}>
    <div class="flex items-center justify-between gap-4 border-b border-gray-100 px-6 py-4">
        <h2 class="text-base font-bold text-navy">{{ $title }}</h2>

        @if ($href)
            <a href="{{ $href }}" class="text-sm font-semibold text-primary hover:underline">{{ $linkLabel }}</a>
        @endif
    </div>

    <div class="flex-1 p-6">
        {{ $slot }}
    </div>

    @isset($footer)
        <div class="border-t border-gray-100 p-4">{{ $footer }}</div>
    @endisset
</section>