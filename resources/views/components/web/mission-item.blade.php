{{-- Props: number, title, description (semuanya wajib). Pakai di dalam <ol>. --}}
@props(['number', 'title', 'description'])

<li class="flex items-center gap-4">
    <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-accent text-[15px] font-extrabold text-white">{{ $number }}</span>

    <div class="flex-1 rounded-[10px] bg-white p-4 shadow-md">
        <h4 class="text-[13px] font-semibold text-black">{{ $title }}</h4>
        <p class="mt-1 text-xs leading-relaxed text-black">{{ $description }}</p>
    </div>
</li>