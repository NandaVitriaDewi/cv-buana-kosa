{{-- resources/views/components/web/cta-panel.blade.php --}}
{{-- Props: label, title, description, buttonText, href, image. --}}
@props([
    'label' => 'Hubungi Kami',
    'title' => 'Wujudkan Kebutuhan Pengadaan Bisnis Anda Bersama Kami',
    'description' => 'Sampaikan detail kebutuhan instansi atau perusahaan Anda, dan tim ahli kami akan merancang solusi pengadaan terbaik yang efisien dan tepat waktu di Bali',
    'buttonText' => 'Konsultasi Sekarang',
    'href' => null,
    'image' => null,
])

<section class="mx-auto max-w-[1118px] px-6 py-16 lg:px-8 lg:pb-[120px] lg:pt-[100px]">
    {{-- Label kecil di atas (Sekarang manggil variabel $label) --}}
    <p class="text-base font-semibold text-accent lg:pl-12">{{ $label }}</p>

    {{-- Banner Utama --}}
    <div class="relative isolate mt-6 overflow-hidden rounded-[24px] bg-navy text-white shadow-2xl lg:mt-8 lg:h-[400px]">
        <img src="{{ $image ?? asset('images/home-cta-bg.jpg') }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover">
        
        {{-- Overlay Gradient --}}
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-navy/95 via-navy/80 to-transparent"></div>

        {{-- Container Konten --}}
        <div class="flex h-full flex-col justify-center px-8 py-10 lg:px-[60px] lg:py-0">
            {{-- Ukuran text disesuaikan biar proporsional --}}
            <h2 class="max-w-[380px] text-2xl font-bold leading-[1.3] lg:text-[32px]">{{ $title }}</h2>
            
            <p class="mt-4 max-w-[400px] text-sm leading-relaxed text-gray-200 lg:text-[15px]">
                {{ $description }}
            </p>

            {{-- Tombol --}}
            <div class="mt-6 lg:mt-8">
                <x-ui.button :href="$href ?? route('inquiries.create')" variant="accent" size="md" class="px-6 py-2.5 text-sm shadow-lg hover:-translate-y-0.5">
                    {{ $buttonText }}
                </x-ui.button>
            </div>
        </div>
    </div>
</section>