<x-app-layout>
    <x-admin.page-header title="Riwayat Aktivitas">
    <div class="flex items-center gap-3">
        <x-ui.button
            type="button"
            variant="danger"
            x-data
            x-on:click="$dispatch('open-confirm-delete', {
                url: '{{ route('admin.activities.purge') }}',
                title: 'Bersihkan Log Lama',
                message: 'Yakin ingin menghapus semua log lama? Aksi ini tidak dapat dibatalkan.'
            })">
            Bersihkan Log Lama
        </x-ui.button>

        <x-ui.button :href="route('dashboard')" variant="secondary">Kembali</x-ui.button>
    </div>
</x-admin.page-header>

    <p class="mb-6 max-w-2xl text-sm text-gray-600">
        Catatan masuk, keluar, dan perubahan konten oleh admin. Log yang lebih tua dari {{ $retentionDays }} hari dapat dibersihkan secara manual untuk menjaga performa database.
    </p>

    <x-admin.table :columns="['Waktu', 'Pengguna', 'Aktivitas', 'Data']">
        @forelse ($logs as $log)
            <tr>
                <td class="whitespace-nowrap text-gray-500">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $log->actor_name }}</td>
                <td>
                    <span class="inline-flex items-center gap-2">
                        <span class="size-2.5 shrink-0 rounded-full {{ $log->action->dotClass() }}"></span>
                        {{ $log->headline }}
                    </span>
                </td>
                <td>{{ $log->action->isAuth() ? '—' : $log->subject_display }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center text-gray-500">Belum ada aktivitas.</td>
            </tr>
        @endforelse
    </x-admin.table>

    <div class="mt-4">
        {{ $logs->links() }}
    </div>
</x-app-layout>