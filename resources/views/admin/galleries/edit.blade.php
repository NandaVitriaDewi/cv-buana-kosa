<x-app-layout>
    <x-admin.page-header title="Edit Galeri" />

    <form method="POST" action="{{ route('admin.galleries.update', $gallery) }}" enctype="multipart/form-data"
          class="max-w-xl space-y-4 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        @method('PUT')
        @include('admin.galleries._form')
    </form>
</x-app-layout>