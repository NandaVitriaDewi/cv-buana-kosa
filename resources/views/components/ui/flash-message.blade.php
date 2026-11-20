{{-- Props: success, error (teks pesan flash; kosongkan jika tidak ada). Dipasang sekali di layout. --}}
@props(['success' => null, 'error' => null])

@foreach (['success' => $success, 'error' => $error] as $type => $text)
    @if ($text)
        <div x-data="{ open: true }" x-show="open" x-transition role="alert"
             class="mb-4 flex items-start justify-between gap-4 rounded-lg border px-4 py-3 text-sm {{ $type === 'success' ? 'border-green-200 bg-green-50 text-green-800' : 'border-red-200 bg-red-50 text-red-800' }}">
            <p>{{ $text }}</p>
            <button type="button" x-on:click="open = false" aria-label="Tutup" class="text-lg leading-none opacity-60 hover:opacity-100">&times;</button>
        </div>
    @endif
@endforeach