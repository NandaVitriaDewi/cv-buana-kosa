@csrf

<div class="grid items-start gap-6 lg:grid-cols-3">
    <div class="lg:col-span-2">
        <x-admin.form-card title="Informasi Layanan" icon="pencil-square">
            <x-ui.input name="title" label="Judul Layanan" :value="old('title', $sector->title ?? '')" required />
            <x-ui.textarea name="summary" label="Ringkasan (tampil di kartu)" rows="3" :value="old('summary', $sector->summary ?? '')" required />
            <x-ui.textarea name="description" label="Deskripsi Lengkap (tampil di halaman detail)" rows="8" :value="old('description', $sector->description ?? '')" />
            <x-ui.textarea name="coverage" label="Cakupan KBLI (satu baris satu poin, tampil di slider Beranda dan halaman detail)" rows="4" :value="old('coverage', $sector->coverage ?? '')" />
        </x-admin.form-card>
    </div>

    <div class="space-y-6">
        <x-admin.form-card title="Gambar" icon="photo">
            <x-ui.file-upload name="image" :current="isset($sector) ? asset('storage/'.$sector->image) : null" />
            <p class="text-xs text-gray-500">Disarankan lebar minimal 1280px dengan objek utama di tengah. Maksimal 2 MB.</p>
        </x-admin.form-card>

        <x-admin.form-card title="Pengaturan Tampil" icon="globe-alt">
            <x-ui.input name="sort_order" type="number" min="0" label="Urutan Tampil" :value="old('sort_order', $sector->sort_order ?? 0)" required />
            <p class="-mt-3 text-xs text-gray-500">Angka kecil tampil lebih dulu.</p>
            <x-ui.checkbox name="is_active" label="Tampilkan di website" :checked="old('is_active', $sector->is_active ?? true)" />
        </x-admin.form-card>
    </div>
</div>

<x-admin.form-actions :cancel-href="route('admin.sectors.index')" />