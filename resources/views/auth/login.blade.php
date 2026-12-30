<x-guest-layout>
    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <x-ui.input name="email" type="email" label="Alamat Email" :dark="true" :value="old('email')"
                    placeholder="admin@buanakosa.com" required autofocus autocomplete="username" />

        <x-ui.input name="password" type="password" label="Password" :dark="true" :toggle="true"
                    placeholder="••••••••" required autocomplete="current-password" />

        <x-ui.checkbox name="remember" label="Ingat saya" :dark="true" />

        <x-ui.button type="submit" variant="accent" class="w-full py-2.5 shadow-md hover:-translate-y-0.5">Masuk Sekarang</x-ui.button>
    </form>
</x-guest-layout>