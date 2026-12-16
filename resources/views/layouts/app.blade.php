<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Admin | {{ config('app.name', 'Laravel') }}</title>
        <link rel="icon" href="{{ asset('images/logo.png') }}">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div x-data="{ sidebarOpen: false }" x-on:keydown.escape.window="sidebarOpen = false"
             class="min-h-screen bg-linear-to-b from-soft/60 via-gray-100 to-gray-100">
            <x-admin.sidebar />

            <div class="lg:pl-[320px]">
                <x-admin.topbar />

                <main class="mx-auto max-w-screen-2xl px-4 py-8 sm:px-6 lg:px-8">
                    <x-ui.flash-message :success="session('success')" :error="session('error')" />

                    {{ $slot }}
                </main>
            </div>
        </div>

        {{-- PANGGIL GLOBAL MODAL DI SINI --}}
        <x-admin.global-delete-modal />
    </body>
</html>