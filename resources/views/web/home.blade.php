@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
    <x-web.home-hero :badge="$hero['badge']" :title="$hero['title']" :description="$hero['description']" :image="$hero['image']">
        <x-slot name="actions">
            <x-ui.button :href="route('sectors.index')" variant="glass" class="h-10 w-[223px] text-xl">{{ $hero['button_services'] }}</x-ui.button>
            <x-ui.button :href="route('inquiries.create')" variant="accent" :pill="true" class="h-10 w-[238px] text-xl">{{ $hero['button_contact'] }}</x-ui.button>
        </x-slot>
    </x-web.home-hero>

    <section class="relative z-10 mx-auto -mt-14 max-w-[1281px] px-6 lg:px-10">
        <div class="grid divide-y divide-gray-300 rounded-[10px] bg-white shadow-[0_4px_4px_rgba(0,0,0,0.5)] lg:grid-cols-4 lg:divide-x lg:divide-y-0">
            @foreach (['shield-check', 'document-text', 'paper-airplane', 'phone'] as $index => $icon)
                <x-web.feature-item variant="strip" class="px-8 py-6 lg:my-8 lg:px-12 lg:py-0"
                    :icon="$icon"
                    :title="$features['item_'.($index + 1).'_title']"
                    :description="$features['item_'.($index + 1).'_description']" />
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-[1016px] px-6 py-16 lg:px-0 lg:pb-[123px] lg:pt-[103px]">
        <div class="grid gap-12 lg:grid-cols-[507px_433px] lg:justify-between">
            <div>
                <p class="text-xl font-medium text-accent/90">{{ $about['label'] }}</p>
                <h2 class="mt-9 text-3xl font-bold leading-[1.45] text-black lg:text-4xl">
                    {{ \App\Helpers\TextHelper::highlight($about['heading'], 'text-primary/90') }}
                </h2>
                <p class="mt-1 text-xl leading-snug text-black">{{ $about['description'] }}</p>

                <ul class="mt-[30px] space-y-6">
                    @foreach (range(1, 4) as $number)
                        <li class="flex items-center gap-4 text-xl text-black">
                            <x-ui.icon name="check-circle" class="size-8 shrink-0" />
                            {{ $about['point_'.$number] }}
                        </li>
                    @endforeach
                </ul>

                <x-ui.button :href="route('about')" variant="accent" class="mt-11 h-11 w-[178px] text-xl">{{ $about['button'] }}</x-ui.button>
            </div>

            <div class="relative mx-auto aspect-[433/506] w-full max-w-[433px] lg:mx-0 lg:mt-[74px]">
                <img src="{{ $about['image_1'] }}" alt="" loading="lazy" class="absolute left-0 top-0 h-[43.9%] w-[76.9%] rounded-[20px] object-cover">
                <img src="{{ $about['image_2'] }}" alt="" loading="lazy" class="absolute left-[48.5%] top-[27.3%] h-[29.4%] w-[51.5%] rounded-[20px] object-cover">
                <img src="{{ $about['image_3'] }}" alt="" loading="lazy" class="absolute left-0 top-[48.4%] h-[51.6%] w-[44.1%] rounded-[20px] object-cover">
                <img src="{{ $about['image_4'] }}" alt="" loading="lazy" class="absolute left-[48.5%] top-[59.1%] h-[40.1%] w-[51.3%] rounded-[20px] object-cover">
            </div>
        </div>
    </section>

    @if ($sectors->isNotEmpty() || auth()->check())
        <section class="relative isolate overflow-hidden bg-navy py-16 text-white lg:pb-[120px] lg:pt-[95px]">
            <img src="{{ $solutions['image'] }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover">
            <div class="absolute inset-0 -z-10 bg-navy/80"></div>

            <div class="mx-auto max-w-[837px] px-6 lg:px-0">
                <p class="text-xl font-medium">{{ $solutions['label'] }}</p>
                <h2 class="mt-6 text-3xl font-bold lg:text-[40px]">
                    {{ \App\Helpers\TextHelper::highlight(str_replace('{jumlah}', (string) $sectors->count(), $solutions['title']), 'text-accent/90') }}
                </h2>
                <p class="mt-3 max-w-[586px] text-base font-semibold">{{ $solutions['description'] }}</p>
            </div>

            <div class="mt-10 lg:mt-14">
                @if ($sectors->isNotEmpty())
                    <x-web.solution-slider :sectors="$sectors" />
                @else
                    <div class="mx-auto max-w-[788px] rounded-[10px] bg-white/10 p-8 text-center text-sm">
                        Belum ada layanan aktif. Tambahkan lewat menu Layanan di admin supaya kartu muncul di sini (pesan ini hanya terlihat saat Anda login).
                    </div>
                @endif
            </div>
        </section>
    @endif

    <section class="mx-auto max-w-[1062px] px-6 py-16 lg:px-0 lg:pb-[116px] lg:pt-[97px]">
        <div class="lg:px-[78px]">
            <p class="text-base font-medium text-black">{{ $quality['label'] }}</p>
            <h2 class="mt-6 text-3xl font-bold lg:text-[40px]">
                <span class="text-primary/90">{{ $quality['title_blue'] }}</span> <span class="text-accent/90">{{ $quality['title_orange'] }}</span>
            </h2>
            <p class="mt-4 max-w-[661px] text-xl text-black">{{ $quality['description'] }}</p>
        </div>

        <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-[repeat(4,216px)] lg:justify-between lg:gap-0">
            @foreach (['document-text', 'check-badge', 'paper-airplane', 'phone'] as $index => $icon)
                <x-web.feature-item variant="card" class="rounded-[10px] bg-white px-6 pb-6 pt-5 shadow-[0_4px_4px_rgba(0,0,0,0.5)] lg:h-[232px]"
                    :icon="$icon"
                    :title="$quality['item_'.($index + 1).'_title']"
                    :description="$quality['item_'.($index + 1).'_description']" />
            @endforeach
        </div>
    </section>

    <section class="bg-navy py-6">
        <div class="mx-auto grid max-w-[1280px] gap-6 px-6 sm:grid-cols-3 lg:px-0">
            @foreach (range(1, 3) as $number)
                <x-web.stat-item :value="$stats['item_'.$number.'_value']" :label="$stats['item_'.$number.'_label']" :accent="$number === 2" />
            @endforeach
        </div>
    </section>

    @if ($galleries->isNotEmpty())
        <section class="bg-neutral-100 py-16 lg:pb-[71px] lg:pt-[82px]">
            <div class="mx-auto max-w-[1148px] px-6 lg:px-0">
                <div class="lg:px-[135px]">
                    <p class="text-base font-medium text-black">{{ $gallery['label'] }}</p>
                    <h2 class="mt-3 text-3xl font-bold text-black lg:mt-11 lg:text-4xl">
                        {{ \App\Helpers\TextHelper::highlight($gallery['title'], 'text-accent') }}
                    </h2>
                    <p class="mt-5 max-w-[580px] text-base text-black">{{ $gallery['description'] }}</p>
                </div>
            </div>

            <div class="mt-8">
                <x-web.gallery-carousel :galleries="$galleries" />
            </div>

            <div class="mx-auto max-w-[1148px] px-6 lg:px-0">
                <a href="{{ route('galleries.index') }}" class="mt-4 flex items-center justify-end gap-7 text-xl font-medium text-black hover:underline">
                    {{ $gallery['link'] }}
                    <x-ui.icon name="arrow-right" class="size-7" />
                </a>
            </div>
        </section>
    @endif

    <x-web.cta-panel :label="$cta['label']" :title="$cta['title']" :description="$cta['description']" :button-text="$cta['button']" :image="$cta['image']" />
@endsection