{{-- Props: action (URL DELETE, wajib), title, message. Slot: teks tombol pemicu (default "Hapus"). --}}
@props([
    'action',
    'title' => 'Hapus data ini?',
    'message' => 'Data yang sudah dihapus tidak dapat dikembalikan.',
])

@php
    $modalName = 'confirm-delete-'.md5($action);
@endphp

<x-ui.button type="button" variant="danger" x-data x-on:click="$dispatch('open-modal', '{{ $modalName }}')">
    {{ $slot->isEmpty() ? 'Hapus' : $slot }}
</x-ui.button>

<x-ui.modal :name="$modalName" max-width="md">
    <form method="POST" action="{{ $action }}" class="p-6">
        @csrf
        @method('DELETE')

        <h2 class="text-lg font-semibold text-navy">{{ $title }}</h2>
        <p class="mt-2 text-sm text-gray-600">{{ $message }}</p>

        <div class="mt-6 flex justify-end gap-3">
            <x-ui.button type="button" variant="secondary" x-on:click="$dispatch('close')">Batal</x-ui.button>
            <x-ui.button type="submit" variant="danger">Ya, hapus</x-ui.button>
        </div>
    </form>
</x-ui.modal>