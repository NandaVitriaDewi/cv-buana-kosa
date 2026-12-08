<x-guest-layout>
    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <x-ui.input 
                id="email" 
                name="email" 
                type="email" 
                label="Alamat Email" 
                placeholder="admin@buanakosa.com"
                :value="old('email')" 
                required 
                autofocus 
                autocomplete="username" 
            />
        </div>

        <!-- Password -->
        <div>
            <x-ui.input 
                id="password" 
                name="password" 
                type="password" 
                label="Password" 
                placeholder="••••••••"
                required 
                autocomplete="current-password" 
            />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-primary shadow-sm focus:ring-primary" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Ingat saya') }}</span>
            </label>
        </div>

        <!-- Tombol Masuk -->
        <div class="pt-4">
            <x-ui.button type="submit" variant="navy" class="w-full justify-center py-3 text-base shadow-lg hover:-translate-y-0.5 transition-transform">
                {{ __('Masuk ke Dashboard') }}
            </x-ui.button>
        </div>
    </form>
</x-guest-layout>