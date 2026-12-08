<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Login | {{ config('app.name', 'Laravel') }}</title>
        <link rel="icon" href="{{ asset('images/logo.png') }}">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">

        {{-- Full Background Layout --}}
        <div class="relative min-h-screen flex items-center justify-center p-6 sm:p-12">

            {{-- Background Image --}}
            <img src="{{ asset('images/home-bg.jpg') }}" alt="Background" class="absolute inset-0 object-cover w-full h-full -z-20">

            {{-- Overlay Gradasi Tipis Agar Foto Terang & Terlihat Jelas --}}
            <div class="absolute inset-0 -z-10 bg-gradient-to-r from-navy/35 via-navy/15 to-transparent"></div>

            {{-- Form Login Card (Di Tengah) --}}
            <div class="w-full max-w-md bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl p-8 sm:p-10 border border-white/20">

                {{-- Logo & Judul --}}
                <div class="text-center mb-8">
                    <a href="/" class="inline-block">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-16 mx-auto mb-6">
                    </a>
                    <h2 class="text-2xl font-bold text-navy">Masuk ke Akun Anda</h2>
                    <p class="text-sm text-gray-500 mt-2">Silakan masukkan kredensial Anda untuk mengakses Panel Admin.</p>
                </div>

                {{-- Slot Form Login --}}
                {{ $slot }}

            </div>
        </div>

    </body>
</html>