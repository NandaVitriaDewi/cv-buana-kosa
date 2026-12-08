@extends('layouts.public')

@section('title', 'Tentang Kami')

@section('content')
    <x-web.page-hero
        :badge="$hero['badge']"
        :title="$hero['title']"
        :description="$hero['description']"
        :image="$hero['image']" />

    <section class="bg-gray-100 py-16 lg:py-24">
        <div class="mx-auto grid max-w-6xl gap-8 px-6 lg:grid-cols-2 lg:px-8">
            <div class="rounded-[20px] bg-white/60 p-8 sm:p-10">
                <p class="text-base font-semibold text-primary">{{ $mission['label'] }}</p>
                <h2 class="mt-4 text-xl font-semibold text-black">{{ $mission['title'] }}</h2>

                <ol class="mt-8 space-y-5">
                    @foreach (range(1, 4) as $number)
                        <x-web.mission-item
                            :number="$number"
                            :title="$mission['item_'.$number.'_title']"
                            :description="$mission['item_'.$number.'_description']" />
                    @endforeach
                </ol>
            </div>

            <div class="flex flex-col rounded-[20px] bg-linear-to-t from-navy via-navy/60 to-transparent p-8 text-white sm:p-10">
                <p class="text-base font-semibold text-accent/90">{{ $vision['label'] }}</p>

                <img src="{{ $vision['image'] }}" alt="" loading="lazy"
                     class="mt-6 aspect-[339/226] w-full rounded-[25px] object-cover">

                <h3 class="mt-8 text-xl font-semibold">{{ $vision['title'] }}</h3>
                <p class="mt-4 text-[15px] font-medium leading-relaxed">{{ $vision['description'] }}</p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-6 py-16 lg:px-8 lg:py-24">
        <p class="text-sm font-semibold text-accent/90">{{ $history['label'] }}</p>

        <div class="mt-8 grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
            <img src="{{ $history['image'] }}" alt="" loading="lazy"
                 class="aspect-[440/449] w-full rounded-[30px] object-cover">

            <div>
                <h2 class="text-4xl font-bold text-black">
                    {{ \App\Helpers\TextHelper::highlight($history['heading'], 'text-primary') }}
                </h2>

                <p class="mt-8 text-lg leading-relaxed text-black">{{ $history['paragraph_1'] }}</p>
                <p class="mt-8 text-lg leading-relaxed text-black">{{ $history['paragraph_2'] }}</p>
            </div>
        </div>
    </section>

    <x-web.cta-banner :title="$cta['title']" :description="$cta['description']" :button-text="$cta['button']" :image="$cta['image']" />
@endsection