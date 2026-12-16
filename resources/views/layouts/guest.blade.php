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
            <img src="{{ asset('images/login-bg.jpg') }}" alt="Background" class="absolute inset-0 object-cover w-full h-full -z-20">

            {{-- Overlay Tipis (Biar gambar lebih terang) --}}
            <div class="absolute inset-0 -z-10 bg-navy/40"></div>

            {{-- Container Konten: 2 Kolom --}}
            <div class="relative z-10 w-full max-w-6xl grid lg:grid-cols-2 gap-16 items-center">

                {{-- KOLOM KIRI: Welcome Back --}}
                <div class="text-white hidden lg:block">
                    <h1 class="text-6xl font-extrabold leading-tight mb-6 drop-shadow-lg">
                        Selamat Datang <br> Kembali
                    </h1>
                    <p class="text-xl text-gray-200 leading-relaxed drop-shadow">
                        Kelola konten website CV. Buana Kosa dengan mudah, cepat, dan terpusat.
                    </p>
                </div>

                {{-- KOLOM KANAN: Form Login --}}
                <div class="w-full max-w-md mx-auto lg:mx-0 lg:ml-auto">
                    <h2 class="text-2xl font-bold text-white mb-6 drop-shadow">Masuk ke Akun</h2>
                    
                    {{ $slot }}
                </div>

            </div>
        </div>

    </body>
</html>