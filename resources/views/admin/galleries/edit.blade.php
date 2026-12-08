<x-app-layout>
    <x-admin.page-header title="Edit Galeri" />

    <form method="POST" action="{{ route('admin.galleries.update', $gallery) }}" enctype="multipart/form-data">
        @method('PUT')
        @include('admin.galleries._form')
    </form>
</x-app-layout>