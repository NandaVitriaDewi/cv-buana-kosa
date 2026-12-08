<x-app-layout>
    <x-admin.page-header title="Pesan Masuk" />

    <x-admin.table :columns="['Status', 'Pengirim', 'Subjek', 'Diterima', 'Aksi']">
        @forelse ($inquiries as $inquiry)
            <tr>
                <td>
                    <x-ui.badge :variant="$inquiry->read_at ? 'neutral' : 'warning'">
                        {{ $inquiry->read_at ? 'Dibaca' : 'Baru' }}
                    </x-ui.badge>
                </td>
                <td>
                    <p class="font-medium text-navy">{{ $inquiry->name }}</p>
                    <p class="text-xs text-gray-500">{{ $inquiry->email }}</p>
                </td>
                <td class="max-w-xs truncate">{{ $inquiry->subject }}</td>
                <td class="whitespace-nowrap text-gray-500">{{ $inquiry->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <div class="flex items-center gap-2">
                        <x-ui.button :href="route('admin.inquiries.show', $inquiry)" variant="secondary">Lihat</x-ui.button>
                        <x-ui.confirm-delete
                            :action="route('admin.inquiries.destroy', $inquiry)"
                            title="Hapus pesan ini?"
                            message="Pesan akan dihapus permanen." />
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center text-gray-500">Belum ada pesan masuk.</td>
            </tr>
        @endforelse
    </x-admin.table>

    <div class="mt-4">
        {{ $inquiries->links() }}
    </div>
</x-app-layout>