<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Beranda') | {{ $company['name'] }}</title>
        <link rel="icon" href="{{ asset('images/logo.png') }}">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white font-sans text-gray-800 antialiased">
        <x-web.navbar />

        <div class="fixed inset-x-0 top-24 z-40 mx-auto max-w-xl px-4">
            <x-ui.flash-message :success="session('success')" :error="session('error')" />
        </div>

        <main>
            @yield('content')
        </main>

        <x-web.footer />
    </body>
</html>