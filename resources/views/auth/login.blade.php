<x-guest-layout>
    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-white mb-1 drop-shadow">Alamat Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="admin@buanakosa.com"
                   class="block w-full rounded-lg border-0 bg-white/95 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:ring-2 focus:ring-accent focus:outline-none">
            @error('email')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-white mb-1 drop-shadow">Password</label>
            <input type="password" id="password" name="password" required autocomplete="current-password"
                   placeholder="••••••••"
                   class="block w-full rounded-lg border-0 bg-white/95 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:ring-2 focus:ring-accent focus:outline-none">
            @error('password')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
        </div>

        <!-- Remember Me -->
        <x-ui.checkbox name="remember" label="Ingat saya" :dark="true" />

        <!-- Tombol Masuk -->
        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 font-semibold transition-all duration-200 rounded-lg px-4 py-2.5 text-sm bg-accent text-white shadow-md hover:bg-accent/90 hover:shadow-lg hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2">
            Masuk Sekarang
        </button>
    </form>
</x-guest-layout>