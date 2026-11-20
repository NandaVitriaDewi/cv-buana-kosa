{{-- Props: columns (array judul kolom, wajib). Slot: baris <tr> data. --}}
@props(['columns'])

<div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
    <table class="min-w-full divide-y divide-gray-200 text-sm">
        <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
            <tr>
                @foreach ($columns as $column)
                    <th scope="col" class="px-4 py-3">{{ $column }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 text-gray-700 [&>tr>td]:px-4 [&>tr>td]:py-3">
            {{ $slot }}
        </tbody>
    </table>
</div>