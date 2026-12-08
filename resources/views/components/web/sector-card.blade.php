{{-- Props: title, summary, image, href (semuanya wajib) --}}
@props(['title', 'summary', 'image', 'href', 'linkLabel' => 'Rincian & Spesifikasi'])

<article class="flex flex-col overflow-hidden rounded-[18px] bg-white shadow-md">
    <img src="{{ $image }}" alt="{{ $title }}" loading="lazy" class="aspect-[312/172] w-full object-cover">

    <div class="flex flex-1 flex-col p-6">
        <h3 class="text-sm font-bold text-black">{{ $title }}</h3>
        <p class="mt-2 flex-1 text-xs leading-relaxed text-black">{{ $summary }}</p>

        <a href="{{ $href }}" class="mt-5 flex items-center gap-2 border-t border-gray-300 pt-3 text-[13px] font-bold text-navy hover:underline">
            {{ $linkLabel }}
            <x-ui.icon name="arrow-right" class="size-4" />
        </a>
    </div>
</article>