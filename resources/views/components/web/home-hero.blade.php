{{-- Props: title (wajib; tulis *kata* untuk memberi warna aksen), description, badge, image. Slot bernama "actions": tombol di bawah deskripsi. Tinggi tetap 767px di layar lebar sesuai Figma; header website melayang transparan di atasnya. --}}
@props(['title', 'description' => null, 'badge' => null, 'image' => null])

<section class="relative isolate overflow-hidden bg-navy text-white lg:h-[767px]">
    <img src="{{ $image ?? asset('images/home-bg.jpg') }}" alt=""
         class="absolute inset-0 -z-20 h-full w-full object-cover object-top lg:inset-auto lg:-left-[16.25%] lg:-top-5 lg:h-auto lg:w-[139%] lg:max-w-none">
    <div class="absolute inset-0 -z-10 bg-linear-to-r from-navy/90 via-navy/65 to-navy/25"></div>

    <div class="mx-auto max-w-[1008px] px-6 pb-28 pt-40 lg:pb-0 lg:pt-[190px]">
        @if ($badge)
            <span class="inline-flex items-center rounded-[20px] border border-orange-400/40 bg-linear-to-r from-navy/90 to-primary/40 px-6 py-3 text-base font-semibold shadow-lg backdrop-blur-sm">{{ $badge }}</span>
        @endif

        <h1 class="mt-11 max-w-[620px] text-4xl font-bold leading-[1.36] [text-shadow:0_2px_12px_rgba(0,0,0,0.45)] lg:text-[45px]">
            {{ \App\Helpers\TextHelper::highlight($title, 'text-orange-500') }}
        </h1>

        @if ($description)
            <p class="mt-4 max-w-[600px] text-lg leading-relaxed text-white/90 [text-shadow:0_1px_8px_rgba(0,0,0,0.45)] lg:text-xl">{{ $description }}</p>
        @endif

        @isset($actions)
            <div class="mt-10 flex flex-wrap gap-5 lg:mt-16">{{ $actions }}</div>
        @endisset
    </div>
</section>