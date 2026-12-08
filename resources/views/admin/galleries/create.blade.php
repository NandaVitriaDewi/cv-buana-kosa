<x-app-layout>
    <x-admin.page-header title="Tambah Galeri" />

    <form method="POST" action="{{ route('admin.galleries.store') }}" enctype="multipart/form-data">
        @include('admin.galleries._form')
    </form>
</x-app-layout>