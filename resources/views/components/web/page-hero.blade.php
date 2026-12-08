{{-- Props: title (wajib; tulis *kata* untuk memberi warna aksen), highlight (kata awal judul berwarna aksen), splitFirstWord (bool: kata pertama judul berwarna aksen), badge, description, image. Slot bernama "actions": tombol di bawah deskripsi (opsional). Header website melayang transparan di atas hero, jadi isi hero diberi ruang kosong di atasnya dan berada di tengah (tinggi minimum 520px di layar kecil, 650px di layar lebar). --}}
@props(['title', 'highlight' => null, 'splitFirstWord' => false, 'badge' => null, 'description' => null, 'image' => null])

<section class="relative isolate flex min-h-[520px] items-center overflow-hidden bg-navy text-white lg:min-h-[650px]">
    <img src="{{ $image ?? asset('images/header-bg.jpg') }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover">
    <div class="absolute inset-0 -z-10 bg-linear-to-r from-navy/90 via-navy/65 to-navy/25"></div>

    <div class="mx-auto w-full max-w-[1008px] px-6 pb-12 pt-36">
        @if ($badge)
            <span class="inline-flex items-center rounded-[20px] border border-orange-400/40 bg-linear-to-r from-navy/90 to-primary/40 px-6 py-3 text-base font-semibold shadow-lg backdrop-blur-sm">{{ $badge }}</span>
        @endif

        <h1 class="mt-11 max-w-[760px] text-4xl font-bold leading-[1.36] [text-shadow:0_2px_12px_rgba(0,0,0,0.45)] lg:text-[45px]">
            @if ($splitFirstWord)
                <span class="text-orange-500">{{ \Illuminate\Support\Str::words($title, 1, '') }}</span>{{ \Illuminate\Support\Str::of($title)->after(\Illuminate\Support\Str::words($title, 1, '')) }}
            @else
                @if ($highlight)
                    <span class="text-orange-500">{{ $highlight }}</span>
                @endif
                {{ \App\Helpers\TextHelper::highlight($title, 'text-orange-500') }}
            @endif
        </h1>

        @if ($description)
            <p class="mt-4 max-w-[600px] text-lg leading-relaxed text-white/90 [text-shadow:0_1px_8px_rgba(0,0,0,0.45)] lg:text-xl">{{ $description }}</p>
        @endif

        @isset($actions)
            <div class="mt-10 flex flex-wrap gap-5 lg:mt-16">{{ $actions }}</div>
        @endisset
    </div>
</section>