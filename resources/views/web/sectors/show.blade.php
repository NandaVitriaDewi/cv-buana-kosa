@extends('layouts.public')

@section('title', $sector->title)

@section('content')
    <x-web.page-hero
        :badge="$detail['breadcrumb']"
        :title="$sector->title"
        :split-first-word="true"
        :description="$sector->summary"
        :image="asset('storage/'.$sector->image)" />

    <section class="mx-auto max-w-7xl px-6 py-16 lg:px-8 lg:py-24">
        <x-web.feature-banner
            :kicker="$detail['benefits_kicker']"
            :title="$detail['benefits_title']"
            :description="$sector->description ?? $sector->summary"
            :items="$detail['benefits']"
            :scope-title="$detail['scope_title']"
            :scope="$sector->coverage_items"
            :image="asset('storage/'.$sector->image)">
            <x-slot name="actions">
                <x-ui.button variant="accent" size="lg" target="_blank" rel="noopener" :href="$detail['whatsapp_url']">
                    {{ $detail['quote_button'] }}
                </x-ui.button>

                <span class="text-xs text-white/60">{{ $company['hours'] }}</span>
            </x-slot>
        </x-web.feature-banner>
    </section>

    @if ($related->isNotEmpty())
        <section class="bg-gray-100 py-16 lg:py-20">
            <div class="mx-auto max-w-6xl px-6 lg:px-8">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <h2 class="text-3xl font-bold text-black">{{ $detail['related_title'] }}</h2>

                    <a href="{{ route('sectors.index') }}" class="flex items-center gap-2 text-sm font-semibold text-navy hover:underline">
                        {{ $detail['related_link'] }}
                        <x-ui.icon name="arrow-right" class="size-5" />
                    </a>
                </div>

                <div class="mt-10 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $item)
                        <x-web.sector-card
                            :title="$item->title"
                            :summary="$item->summary"
                            :image="asset('storage/'.$item->image)"
                            :href="route('sectors.show', $item->slug)" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-web.cta-banner />
@endsection