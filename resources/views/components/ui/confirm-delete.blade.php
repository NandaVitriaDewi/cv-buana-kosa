{{-- resources/views/components/ui/confirm-delete.blade.php --}}
@props([
    'action',
    'title' => 'Hapus data ini?',
    'message' => 'Data yang sudah dihapus tidak dapat dikembalikan.',
])

<x-ui.button type="button" variant="danger" 
             x-on:click="$dispatch('open-confirm-delete', { 
                 url: '{{ $action }}', 
                 title: '{{ $title }}', 
                 message: '{{ $message }}' 
             })">
    {{ $slot->isEmpty() ? 'Hapus' : $slot }}
</x-ui.button>