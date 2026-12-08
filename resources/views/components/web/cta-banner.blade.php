{{-- Props: title, description, buttonText, href, image. Semua punya default sesuai desain. Bayangan: gelap di kiri (area teks), foto terlihat di tengah, gelap lagi di kanan (area tombol). --}}
@props([
    'title' => 'Siap Menjadi Mitra Pengadaan Bisnis Anda?',
    'description' => 'Mari berkolaborasi untuk mendukung efisiensi operasional dan kebutuhan pengadaan perusahaan Anda.',
    'buttonText' => 'Hubungi Tim Kami',
    'href' => null,
    'image' => null,
])

<section class="relative isolate overflow-hidden bg-navy text-white">
    <img src="{{ $image ?? asset('images/cta-bg.jpg') }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover object-center">
    <div class="absolute inset-0 -z-10 bg-navy/75 md:bg-transparent md:bg-linear-to-r md:from-navy/90 md:from-35% md:via-navy/30 md:via-58% md:to-navy/80"></div>

    <div class="mx-auto flex max-w-[1029px] flex-col gap-8 px-6 py-14 md:flex-row md:items-center md:justify-between lg:px-0">
        <div class="max-w-[440px]">
            <h2 class="text-3xl font-extrabold leading-tight lg:text-[32px]">{{ $title }}</h2>
            <p class="mt-4 text-sm font-semibold">{{ $description }}</p>
        </div>

        <x-ui.button variant="accent" size="xl" :href="$href ?? route('inquiries.create')" class="shrink-0">
            {{ $buttonText }}
        </x-ui.button>
    </div>
</section>