{{-- Props: kicker, title, description, image, items (daftar ['title', 'description'], maksimal 4) wajib; icons (nama ikon x-ui.icon per item); scopeTitle dan scope (judul dan daftar poin cakupan, opsional). Slot bernama "actions": tombol di bawah cakupan (opsional). Kartu gelap: teks di kiri, foto berbingkai diagonal beraksen oranye di kanan. --}}
@props(['kicker', 'title', 'description', 'image', 'items', 'icons' => ['document-text', 'check-badge', 'paper-airplane', 'phone'], 'scopeTitle' => null, 'scope' => []])

<div class="relative isolate overflow-hidden rounded-[28px] bg-linear-to-br from-navy via-navy to-[#041a36] text-white shadow-xl lg:min-h-[520px]">
    <div class="relative z-10 p-8 sm:p-12 lg:max-w-[60%] lg:py-14 lg:pl-14 lg:pr-10">
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-orange-400">{{ $kicker }}</p>
        <h3 class="mt-4 text-3xl font-bold leading-tight lg:text-4xl">{{ $title }}</h3>
        <p class="mt-5 max-w-xl whitespace-pre-line text-sm leading-relaxed text-white/80 sm:text-base">{{ $description }}</p>

        @if ($scope)
            <div class="mt-8">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-orange-400">{{ $scopeTitle }}</p>

                <ul class="mt-3 flex flex-wrap gap-2">
                    @foreach ($scope as $point)
                        <li class="inline-flex items-start gap-2 rounded-xl border border-orange-400/40 bg-orange-500/10 px-3 py-2 text-sm leading-snug">
                            <x-ui.icon name="check-circle" class="mt-px size-4 shrink-0 text-orange-400" />
                            {{ $point }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif


        <ul class="mt-10 grid grid-cols-2 gap-x-6 gap-y-8 border-t border-white/10 pt-10 xl:grid-cols-4">
            @foreach ($items as $item)
                <li>
                    <span class="flex size-11 items-center justify-center rounded-xl border border-orange-400/60 bg-orange-500/10 text-orange-400 shadow-[0_0_20px_rgba(251,146,60,0.15)]">
                        <x-ui.icon :name="$icons[$loop->index] ?? 'check-circle'" class="size-5" />
                    </span>
                    <p class="mt-3 text-sm font-semibold">{{ $item['title'] }}</p>
                    <p class="mt-1 text-xs leading-relaxed text-white/60">{{ $item['description'] }}</p>
                </li>
            @endforeach
        </ul>

        @isset($actions)
            <div class="mt-10 flex flex-wrap items-center gap-4">{{ $actions }}</div>
        @endisset
    </div>

    <div class="relative h-64 sm:h-80 lg:absolute lg:inset-y-0 lg:right-0 lg:h-auto lg:w-[40%]">
        <div class="absolute inset-0 bg-orange-500 [clip-path:polygon(0_0,100%_0,100%_100%,24%_100%)]"></div>
        <img src="{{ $image }}" alt="" loading="lazy"
             class="absolute inset-0 h-full w-full object-cover [clip-path:polygon(7%_0,100%_0,100%_96%,31%_96%)]">
    </div>
</div>