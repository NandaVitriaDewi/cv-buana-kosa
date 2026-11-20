{{-- Props: title (wajib). Slot: tombol aksi di sisi kanan (opsional). --}}
@props(['title'])

<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <h1 class="text-2xl font-bold text-navy">{{ $title }}</h1>

    @unless ($slot->isEmpty())
        <div class="flex items-center gap-2">{{ $slot }}</div>
    @endunless
</div>