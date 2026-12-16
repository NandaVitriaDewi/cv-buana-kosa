{{-- resources/views/components/admin/global-delete-modal.blade.php --}}
<div x-data="{ 
        open: false, 
        url: '', 
        title: '', 
        message: '' 
    }"
    x-on:open-confirm-delete.window="
        url = $event.detail.url;
        title = $event.detail.title;
        message = $event.detail.message;
        open = true;
    "
    x-cloak
    x-show="open"
    class="fixed inset-0 z-[100] flex items-center justify-center px-4 py-6 sm:px-0"
    style="display: none;">

    {{-- Overlay Gelap --}}
    <div x-show="open" 
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 transform transition-all" 
         x-on:click="open = false">
        <div class="absolute inset-0 bg-navy/60"></div>
    </div>

    {{-- Kotak Modal --}}
    <div x-show="open"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
         class="relative z-10 mb-6 w-full max-w-md transform overflow-hidden rounded-xl bg-white shadow-xl transition-all sm:mx-auto">
        
        <form method="POST" :action="url" class="p-6">
            @csrf
            @method('DELETE')

            <div class="flex items-center gap-4 mb-4">
                <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-red-100">
                    <x-ui.icon name="x-mark" class="size-6 text-red-600" />
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-navy" x-text="title"></h2>
                </div>
            </div>
            
            <p class="text-sm text-gray-600" x-text="message"></p>

            <div class="mt-8 flex justify-end gap-3">
                <x-ui.button type="button" variant="secondary" x-on:click="open = false">Batal</x-ui.button>
                <x-ui.button type="submit" variant="danger">Ya, Hapus</x-ui.button>
            </div>
        </form>
    </div>
</div>