<x-app-layout>
    <x-admin.page-header title="Layanan">
        <x-ui.button :href="route('admin.sectors.create')">Tambah Layanan</x-ui.button>
    </x-admin.page-header>

    <x-admin.table :columns="['Gambar', 'Layanan', 'Urutan', 'Status', 'Aksi']">
        @forelse ($sectors as $sector)
            <tr>
                <td>
                    <img src="{{ asset('storage/'.$sector->image) }}" alt="{{ $sector->title }}" class="h-14 w-20 rounded-lg object-cover">
                </td>
                <td>
                    <p class="font-medium text-navy">{{ $sector->title }}</p>
                    <p class="mt-0.5 max-w-xs truncate text-xs text-gray-500">{{ $sector->summary }}</p>
                </td>
                <td>{{ $sector->sort_order }}</td>
                <td>
                    <x-ui.badge :variant="$sector->is_active ? 'success' : 'neutral'">
                        {{ $sector->is_active ? 'Aktif' : 'Nonaktif' }}
                    </x-ui.badge>
                </td>
                <td>
                    <div class="flex items-center gap-2">
                        <x-ui.button :href="route('admin.sectors.edit', $sector)" variant="secondary">Edit</x-ui.button>
                        <x-ui.confirm-delete
                            :action="route('admin.sectors.destroy', $sector)"
                            title="Hapus layanan ini?"
                            message="Gambar dan datanya akan dihapus permanen." />
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center text-gray-500">Belum ada data layanan.</td>
            </tr>
        @endforelse
    </x-admin.table>

    <div class="mt-4">
        {{ $sectors->links() }}
    </div>
</x-app-layout>