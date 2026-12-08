@csrf

<div class="grid items-start gap-6 lg:grid-cols-3">
    <div class="lg:col-span-2">
        <x-admin.form-card title="Informasi Galeri" icon="pencil-square">
            <x-ui.input name="title" label="Judul" :value="old('title', $gallery->title ?? '')" required />
            <x-ui.textarea name="description" label="Deskripsi (tampil di bawah foto di carousel Beranda)" rows="8" :value="old('description', $gallery->description ?? '')" />
        </x-admin.form-card>
    </div>

    <x-admin.form-card title="Foto" icon="photo">
        <x-ui.file-upload name="image" :current="isset($gallery) ? asset('storage/'.$gallery->image) : null" />
        <p class="text-xs text-gray-500">Disarankan objek utama di tengah foto, ukuran minimal sekitar 1280×1280px. Maksimal 2 MB.</p>
    </x-admin.form-card>
</div>

<x-admin.form-actions :cancel-href="route('admin.galleries.index')" />