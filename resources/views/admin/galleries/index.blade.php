<x-app-layout>
    <x-admin.page-header title="Galeri">
        <x-ui.button :href="route('admin.galleries.create')">Tambah Galeri</x-ui.button>
    </x-admin.page-header>

    {{-- Kita bungkus semuanya dengan x-data buat state modal --}}
    <div x-data="{ 
            open: false, 
            url: '', 
            title: '' 
        }">
        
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
                            
                            {{-- Tombol ini yang ngirim data ke modal --}}
                            <x-ui.button type="button" variant="danger" 
                                         x-on:click="
                                             url = '{{ route('admin.galleries.destroy', $gallery) }}';
                                             title = '{{ $gallery->title }}';
                                             open = true;
                                         ">
                                Hapus
                            </x-ui.button>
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

        {{-- MODAL CANTIK (Ditaruh di luar tabel, cuma 1) --}}
        <div x-show="open" x-cloak
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 flex items-center justify-center px-4 py-6 sm:px-0"
             style="display: none;">
            
            {{-- Overlay Gelap --}}
            <div class="fixed inset-0 transform transition-all" x-on:click="open = false">
                <div class="absolute inset-0 bg-navy/60"></div>
            </div>

            {{-- Kotak Modal --}}
            <div class="relative z-10 mb-6 w-full max-w-md transform overflow-hidden rounded-xl bg-white shadow-xl transition-all sm:mx-auto"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                
                <form method="POST" :action="url" class="p-6">
                    @csrf
                    @method('DELETE')

                    <h2 class="text-lg font-semibold text-navy">Hapus galeri ini?</h2>
                    <p class="mt-2 text-sm text-gray-600">
                        Galeri <strong x-text="title"></strong> akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.
                    </p>

                    <div class="mt-6 flex justify-end gap-3">
                        <x-ui.button type="button" variant="secondary" x-on:click="open = false">Batal</x-ui.button>
                        <x-ui.button type="submit" variant="danger">Ya, hapus</x-ui.button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>