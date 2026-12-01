<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SEKENOVA') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased" style="color:#172554;background-color:#EFF4FF;">
    <div class="min-h-screen flex flex-col" style="background-color:#EFF4FF;">

        @include('layouts.navigation')

        @isset($header)
            <header class="shadow-sm" style="background:linear-gradient(110deg,#0B1F4A 0%,#123BA5 60%,#2563EB 100%);color:#FFFFFF;">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main class="flex-1 w-full">
            {{ $slot ?? '' }}
            @yield('content')
        </main>

        <footer class="mt-auto text-white" style="background-color:#0B1F4A;color:#FFFFFF;">
            <div class="max-w-7xl mx-auto px-5 sm:px-8 py-8">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6">
                    <div>
                        <h2 class="text-xl font-extrabold tracking-wider">SEKENOVA</h2>
                        <p class="mt-2 text-sm max-w-xl" style="color:#DBEAFE;">
                            Marketplace barang bekas yang memberikan kesempatan kedua bagi setiap barang untuk menemukan pemilik barunya.
                        </p>
                    </div>
                    <div class="text-sm md:text-right" style="color:#DBEAFE;">
                        <p class="font-semibold text-white">Every Item Deserves a Second Story.</p>
                        <p class="mt-2">Belanja lebih bijak, gunakan kembali.</p>
                    </div>
                </div>
                <div class="border-t mt-6 pt-5 text-xs" style="border-color:rgba(255,255,255,.18);color:#BFDBFE;">
                    &copy; {{ date('Y') }} SEKENOVA. All rights reserved.
                </div>
            </div>
        </footer>

    </div>
</body>
</html>