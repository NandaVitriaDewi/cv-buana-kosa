<x-app-layout>
    <x-admin.page-header title="Detail Pesan">
        <x-ui.button :href="route('admin.inquiries.index')" variant="secondary">Kembali</x-ui.button>
    </x-admin.page-header>

    <div class="grid items-start gap-6 lg:grid-cols-3">
        
        {{-- KOLOM KIRI (Pesan) --}}
        <div class="lg:col-span-2">
            <x-admin.form-card title="Pesan" icon="envelope">
                <div>
                    <p class="text-xs font-semibold uppercase text-gray-500">Sektor / Subjek Kebutuhan</p>
                    <h2 class="mt-1 text-2xl font-bold text-navy">{{ $inquiry->subject }}</h2>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase text-gray-500">Rincian Kebutuhan &amp; Spesifikasi</p>
                    <div class="mt-2 whitespace-pre-line rounded-xl bg-gray-50 p-5 text-base leading-relaxed text-gray-800">
                        {{ $inquiry->message }}
                    </div>
                </div>

                {{-- Tombol Tindakan ditaruh di kiri bawah, di bawah pesan --}}
                <div class="flex flex-wrap items-center gap-3 mt-6">
                    <x-ui.button variant="accent" :href="'https://wa.me/'.$inquiry->whatsapp_number" target="_blank" rel="noopener">
                        Balas via WhatsApp
                    </x-ui.button>
                    
                    <x-ui.confirm-delete
                        :action="route('admin.inquiries.destroy', $inquiry)"
                        title="Hapus pesan ini?"
                        message="Pesan akan dihapus permanen." />
                </div>
            </x-admin.form-card>
        </div>

        {{-- KOLOM KANAN (Pengirim) --}}
        <div class="lg:col-span-1">
            <x-admin.form-card title="Pengirim" icon="information-circle">
                <div class="flex items-center gap-4">
                    <span class="flex size-12 shrink-0 items-center justify-center rounded-full bg-navy text-lg font-bold text-white">
                        {{ mb_strtoupper(mb_substr($inquiry->name, 0, 1)) }}
                    </span>
                    <p class="min-w-0 font-semibold text-navy">{{ $inquiry->name }}</p>
                </div>

                <ul class="space-y-4 text-sm">
                    <li class="flex items-start gap-3">
                        <x-ui.icon name="envelope" class="size-5 shrink-0 text-gray-400" />
                        <a href="mailto:{{ $inquiry->email }}" class="break-all text-primary hover:underline">{{ $inquiry->email }}</a>
                    </li>
                    <li class="flex items-start gap-3">
                        <x-ui.icon name="phone" class="size-5 shrink-0 text-gray-400" />
                        <a href="tel:{{ $inquiry->phone }}" class="text-primary hover:underline">{{ $inquiry->phone }}</a>
                    </li>
                    <li class="flex items-start gap-3">
                        <x-ui.icon name="clock" class="size-5 shrink-0 text-gray-400" />
                        <span class="text-gray-700">
                            {{ $inquiry->created_at->format('d/m/Y H:i') }}
                            <span class="block text-xs text-gray-400">{{ $inquiry->created_at->locale('id')->diffForHumans() }}</span>
                        </span>
                    </li>
                </ul>
            </x-admin.form-card>
        </div>

    </div>
</x-app-layout>