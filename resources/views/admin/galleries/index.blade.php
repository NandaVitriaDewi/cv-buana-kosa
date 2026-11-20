<x-app-layout>
    <x-admin.page-header title="Galeri">
        <x-ui.button :href="route('admin.galleries.create')">Tambah Galeri</x-ui.button>
    </x-admin.page-header>

    <x-admin.table :columns="['Gambar', 'Judul', 'Ditambahkan', 'Aksi']">
        @forelse ($galleries as $gallery)
            <tr>
                <td>
                    <img src="{{ asset('storage/'.$gallery->image) }}" alt="{{ $gallery->title }}" class="h-14 w-20 rounded-lg object-cover">
                </td>
                <td class="font-medium text-navy">{{ $gallery->title }}</td>
                <td>{{ $gallery->created_at->format('d/m/Y') }}</td>
                <td>
                    <div class="flex items-center gap-2">
                        <x-ui.button :href="route('admin.galleries.edit', $gallery)" variant="secondary">Edit</x-ui.button>
                        <x-ui.confirm-delete
                            :action="route('admin.galleries.destroy', $gallery)"
                            title="Hapus galeri ini?"
                            message="Gambar dan datanya akan dihapus permanen." />
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center text-gray-500">Belum ada data galeri.</td>
            </tr>
        @endforelse
    </x-admin.table>

    <div class="mt-4">
        {{ $galleries->links() }}
    </div>
</x-app-layout>