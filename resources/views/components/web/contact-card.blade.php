{{-- Props: label, icon (nama ikon x-ui.icon). Slot: nilainya. Slot bernama "action": tombol di sisi kanan (opsional). --}}
@props(['label', 'icon'])

<div class="flex items-center gap-4 rounded-[18px] bg-soft p-5">
    <x-ui.icon :name="$icon" class="size-7 shrink-0 text-black" />

    <div class="min-w-0 flex-1">
        <p class="text-[15px] uppercase text-gray-500">{{ $label }}</p>
        <div class="mt-1 text-[15px] font-bold text-black">{{ $slot }}</div>
    </div>

    @isset($action)
        {{ $action }}
    @endisset
</div>