<x-app-layout>
        <x-admin.page-header :title="$definition['page_title']">
        <x-ui.button :href="$definition['url']" variant="secondary" target="_blank" rel="noopener">Lihat di Website</x-ui.button>
    </x-admin.page-header>

    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
        <x-admin.section-tabs :page="$page" :tabs="$tabs" :current="$section" />

        <div class="flex flex-wrap items-start justify-between gap-4 px-4 pt-6 sm:px-6">
            <div>
                <h2 class="text-lg font-bold text-navy">{{ $definition['label'] }}</h2>
                <p class="mt-1 text-sm text-gray-500">{{ $definition['description'] }}</p>
            </div>

            <x-ui.confirm-delete
                :action="route('admin.settings.reset', [$page, $section])"
                title="Kembalikan ke isi bawaan?"
                message="Semua teks dan foto di bagian ini akan kembali ke isi awal. Foto yang pernah Anda unggah akan dihapus.">
                Kembalikan ke Bawaan
            </x-ui.confirm-delete>
        </div>

        <form id="settings-form" method="POST" action="{{ route('admin.settings.update', [$page, $section]) }}"
              enctype="multipart/form-data" class="space-y-6 p-4 sm:p-6">
            @csrf
            @method('PUT')

            @foreach ($cards as $card)
                <x-admin.form-card :title="$card['title']" :icon="$card['icon']" :columns="$card['columns']">
                    @foreach ($card['fields'] as $field)
                        <div>
                            @if ($field['type'] === 'image')
                                <x-ui.file-upload :name="$field['name']" :label="$field['label']" :current="$field['value']" />
                            @elseif ($field['type'] === 'textarea')
                                <x-ui.textarea :name="$field['name']" :label="$field['label']" rows="3" :value="old($field['name'], $field['value'])" />
                            @else
                                <x-ui.input :name="$field['name']" :label="$field['label']" :value="old($field['name'], $field['value'])" />
                            @endif

                            @isset($field['hint'])
                                <p class="mt-1 text-xs text-gray-500">{{ $field['hint'] }}</p>
                            @endisset
                        </div>
                    @endforeach
                </x-admin.form-card>
            @endforeach
        </form>

        <div class="sticky bottom-0 flex items-center justify-between gap-4 rounded-b-2xl border-t border-gray-200 bg-white px-4 py-4 sm:px-6">
            <p class="hidden text-xs text-gray-500 sm:block">Perubahan baru tampil di website setelah disimpan.</p>
            <x-ui.button type="submit" form="settings-form" class="ms-auto">Simpan Perubahan</x-ui.button>
        </div>
    </div>
</x-app-layout>