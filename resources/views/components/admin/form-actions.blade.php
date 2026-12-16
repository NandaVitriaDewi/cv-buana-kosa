{{-- resources/views/components/admin/form-actions.blade.php --}}
{{-- Props: cancelHref (wajib), submitLabel (default "Simpan"). Bilah tombol yang menempel di bawah layar; pakai di dalam <form> halaman admin. --}}
@props(['cancelHref', 'submitLabel' => 'Simpan'])

<div class="sticky bottom-0 z-10 -mx-4 mt-8 flex items-center justify-start gap-3 border-t border-gray-200 bg-white/95 px-4 py-4 backdrop-blur sm:-mx-6 sm:px-6 lg:-mx-8 lg:px-8">
    <x-ui.button :href="$cancelHref" variant="secondary">Batal</x-ui.button>
    <x-ui.button type="submit">{{ $submitLabel }}</x-ui.button>
</div>