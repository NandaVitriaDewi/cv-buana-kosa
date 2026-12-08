<x-app-layout>
    <x-admin.page-header title="Tambah Layanan" />

    <form method="POST" action="{{ route('admin.sectors.store') }}" enctype="multipart/form-data">
        @include('admin.sectors._form')
    </form>
</x-app-layout>