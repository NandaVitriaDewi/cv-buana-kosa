<x-app-layout>
    <section class="relative overflow-hidden rounded-3xl bg-linear-to-br from-navy via-navy to-primary p-8 text-white shadow-lg sm:p-10">
        <div class="pointer-events-none absolute -right-16 -top-16 size-64 rounded-full bg-white/10"></div>
        <div class="pointer-events-none absolute -bottom-24 right-24 size-72 rounded-full bg-accent/25 blur-2xl"></div>

        <div class="relative max-w-2xl">
            <p class="text-sm font-medium text-white/70">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
            <h1 class="mt-2 text-3xl font-extrabold sm:text-4xl">{{ $greeting }}, {{ Auth::user()->name }}!</h1>
            <p class="mt-3 text-white/80">
                Kelola seluruh konten website {{ config('app.name') }} dari sini: teks halaman, layanan, galeri, dan pesan dari calon mitra.
            </p>

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <x-ui.button :href="url('/')" variant="glass" target="_blank" rel="noopener">Lihat Website</x-ui.button>
                <x-ui.button :href="route('admin.sectors.create')" variant="accent" :pill="true">Tambah Layanan</x-ui.button>

                @if ($unreadInquiryCount > 0)
                    <a href="{{ route('admin.inquiries.index') }}"
                       class="inline-flex items-center gap-2 rounded-full bg-white/15 px-4 py-2 text-sm font-semibold backdrop-blur transition hover:bg-white/25">
                        <span class="size-2 animate-pulse rounded-full bg-accent"></span>
                        {{ $unreadInquiryCount }} pesan baru
                    </a>
                @endif
            </div>
        </div>
    </section>

    <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <x-admin.stat-card label="Total Galeri" :value="$galleryCount" icon="photo" tone="primary" :href="route('admin.galleries.index')" />
        <x-admin.stat-card label="Total Layanan" :value="$sectorCount" icon="squares-2x2" tone="navy" :href="route('admin.sectors.index')" />
        <x-admin.stat-card label="Layanan Aktif" :value="$activeSectorCount" icon="check-circle" tone="green" hint="Tampil di website" :href="route('admin.sectors.index')" />
        <x-admin.stat-card label="Pesan Belum Dibaca" :value="$unreadInquiryCount" icon="envelope" tone="accent" :href="route('admin.inquiries.index')" />
    </div>

    <h2 class="mb-4 mt-10 text-base font-bold text-navy">Aksi Cepat</h2>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-admin.quick-link :href="route('admin.settings.index', 'home')" icon="home" title="Edit Beranda" description="Teks dan foto halaman utama" />
        <x-admin.quick-link :href="route('admin.settings.index', 'about')" icon="information-circle" title="Edit Tentang Kami" description="Visi, misi, dan sejarah" />
        <x-admin.quick-link :href="route('admin.sectors.create')" icon="plus" title="Tambah Layanan" description="Kartu baru di slider Beranda" />
        <x-admin.quick-link :href="route('admin.galleries.create')" icon="photo" title="Tambah Galeri" description="Foto dokumentasi baru" />
    </div>

    <div class="mt-10 grid items-stretch gap-6 lg:grid-cols-2">
        <x-admin.panel title="Pesan Terbaru" :href="route('admin.inquiries.index')">
            <ul class="-my-3 divide-y divide-gray-100">
                @forelse ($recentInquiries as $inquiry)
                    <li>
                        <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="flex items-center gap-4 py-3 transition hover:opacity-80">
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-navy text-sm font-bold text-white">
                                {{ mb_strtoupper(mb_substr($inquiry->name, 0, 1)) }}
                            </span>

                            <span class="min-w-0 flex-1">
                                <span class="flex items-center gap-2">
                                    <span class="truncate text-sm font-semibold text-navy">{{ $inquiry->name }}</span>
                                    @unless ($inquiry->read_at)
                                        <x-ui.badge variant="warning">Baru</x-ui.badge>
                                    @endunless
                                </span>
                                <span class="block truncate text-xs text-gray-500">{{ $inquiry->subject }}</span>
                            </span>

                            <span class="shrink-0 text-xs text-gray-400">{{ $inquiry->created_at->locale('id')->diffForHumans() }}</span>
                        </a>
                    </li>
                @empty
                    <li class="py-8 text-center text-sm text-gray-500">Belum ada pesan masuk.</li>
                @endforelse
            </ul>
        </x-admin.panel>

        <x-admin.panel title="Aktivitas Terbaru">
            <ul class="-my-2 divide-y divide-gray-100">
                @forelse ($activities as $log)
                    <li class="flex items-start gap-3 py-2.5">
                        <span class="mt-1.5 size-2.5 shrink-0 rounded-full {{ $log->action->dotClass() }}"></span>

                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm text-navy">
                                <span class="font-semibold">{{ $log->headline }}</span>
                                @unless ($log->action->isAuth())
                                    <span class="text-gray-600">· {{ $log->subject_display }}</span>
                                @endunless
                            </p>
                            <p class="text-xs text-gray-400">{{ $log->actor_name }} · {{ $log->created_at->locale('id')->diffForHumans() }}</p>
                        </div>
                    </li>
                @empty
                    <li class="py-8 text-center text-sm text-gray-500">Belum ada aktivitas.</li>
                @endforelse
            </ul>

            @if ($activityTotal > $activities->count())
                <x-slot name="footer">
                    <x-ui.button :href="route('admin.activities.index')" variant="secondary" class="w-full">
                        Lihat Semua Aktivitas ({{ $activityTotal }})
                    </x-ui.button>
                </x-slot>
            @endif
        </x-admin.panel>
    </div>
</x-app-layout>