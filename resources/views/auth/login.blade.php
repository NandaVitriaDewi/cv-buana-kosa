<x-guest-layout>
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <x-ui.input name="email" type="email" label="Email" :value="old('email')" required autofocus autocomplete="username" />
        <x-ui.input name="password" type="password" label="Password" required autocomplete="current-password" />

        <label for="remember_me" class="inline-flex items-center">
            <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-300 text-primary shadow-sm focus:ring-primary">
            <span class="ms-2 text-sm text-gray-600">Ingat saya</span>
        </label>

        <div class="flex justify-end">
            <x-ui.button type="submit">Masuk</x-ui.button>
        </div>
    </form>
</x-guest-layout>