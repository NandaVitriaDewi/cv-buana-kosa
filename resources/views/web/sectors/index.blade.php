@extends('layouts.public')

@section('title', 'Layanan')

@section('content')
    <x-web.page-hero
        :badge="$hero['badge']"
        :title="$hero['title']"
        :description="$hero['description']"
        :image="$hero['image']" />

    <section class="mx-auto max-w-6xl px-6 py-16 lg:px-8 lg:py-24">
        <h2 class="text-3xl font-bold text-black">{{ $intro['title'] }}</h2>
        <div class="mt-1 h-3 max-w-xl bg-navy/5"></div>
        <p class="mt-2 text-sm text-gray-700">{{ $intro['description'] }}</p>

        @if ($sectors->isEmpty())
            <p class="mt-12 text-center text-gray-500">{{ $intro['empty_text'] }}</p>
        @else
            <div class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($sectors as $sector)
                    <x-web.sector-card
                        :title="$sector->title"
                        :summary="$sector->summary"
                        :image="asset('storage/'.$sector->image)"
                        :href="route('sectors.show', $sector->slug)"
                        :link-label="$intro['link_label']" />
                @endforeach
            </div>

            <div class="mt-10">
                {{ $sectors->links() }}
            </div>
        @endif
    </section>

    <x-web.cta-panel :label="$cta['label']" :title="$cta['title']" :description="$cta['description']" :button-text="$cta['button']" :image="$cta['image']" />
@endsection