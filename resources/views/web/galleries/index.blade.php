@extends('layouts.public')

@section('title', 'Galeri')

@section('content')
    <x-web.page-hero
        :badge="$hero['badge']"
        :title="$hero['title']"
        :description="$hero['description']"
        :image="$hero['image']" />

    <section class="mx-auto max-w-6xl px-6 py-16 lg:px-8 lg:py-24">
        <h2 class="text-3xl font-bold text-black">{{ $intro['title'] }}</h2>
        <p class="mt-4 max-w-2xl text-sm text-gray-700">{{ $intro['description'] }}</p>

        @if ($galleries->isEmpty())
            <p class="mt-12 text-center text-gray-500">{{ $intro['empty_text'] }}</p>
        @else
            <div class="mt-12 grid items-center gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($galleries as $gallery)
                    <figure class="group relative overflow-hidden rounded-3xl bg-gray-100 shadow-sm">
                        <img src="{{ asset('storage/'.$gallery->image) }}" alt="{{ $gallery->title }}" loading="lazy"
                             @class([
                                 'w-full object-cover transition duration-300 group-hover:scale-105',
                                 'h-64' => $loop->iteration % 3 !== 2,
                                 'h-80' => $loop->iteration % 3 === 2,
                             ])>
                        <figcaption class="absolute inset-x-0 bottom-0 bg-linear-to-t from-navy/80 to-transparent p-4 pt-10 text-sm font-semibold text-white transition duration-300 lg:translate-y-full lg:group-hover:translate-y-0">
                            {{ $gallery->title }}
                        </figcaption>
                    </figure>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $galleries->links() }}
            </div>
        @endif
    </section>

    <x-web.cta-banner :title="$cta['title']" :description="$cta['description']" :button-text="$cta['button']" :image="$cta['image']" />
@endsection