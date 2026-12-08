<x-app-layout>
    <x-admin.page-header title="Edit Layanan" />

    <form method="POST" action="{{ route('admin.sectors.update', $sector) }}" enctype="multipart/form-data">
        @method('PUT')
        @include('admin.sectors._form')
    </form>
</x-app-layout>