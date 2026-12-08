{{-- resources/views/components/web/map-card.blade.php --}}
{{-- Props: href (wajib, link ke Google Maps), image (default images/map.jpg) --}}
@props(['href', 'image' => null, 'label' => 'Buka di Maps'])

<a href="{{ $href }}" target="_blank" rel="noopener" class="relative block overflow-hidden rounded-[20px]">
    <img src="{{ $image ?? asset('images/map.png') }}" alt="Lokasi kantor di peta" loading="lazy" class="h-64 w-full object-cover ">
    <span class="absolute left-5 top-4 rounded-full bg-white px-3 py-1 text-sm font-bold text-sky-600">{{ $label }}</span>
</a> 