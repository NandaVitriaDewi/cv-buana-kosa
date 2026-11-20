<x-app-layout>
    <x-admin.page-header title="Tambah Galeri" />

    <form method="POST" action="{{ route('admin.galleries.store') }}" enctype="multipart/form-data"
          class="max-w-xl space-y-4 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        @include('admin.galleries._form')
    </form>
</x-app-layout>