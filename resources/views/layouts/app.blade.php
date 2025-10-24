<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        {{-- Judul Halaman Dinamis --}}
        <title>{{ $header ?? 'CV.Hanifida' }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

 @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    {{-- Latar belakang halaman utama diganti menjadi abu-abu muda agar kontras dengan footer --}}
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            @if (isset($header))
                {{-- Page Header dibiarkan putih agar kontras dengan navbar --}}
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <main>
                {{ $slot }}
            </main>
            
            {{-- FOOTER ABU-ABU GELAP DENGAN INFORMASI KONTAK BARU --}}
            <footer class="bg-gray-700 border-t border-gray-600 mt-10">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 text-center text-sm text-gray-300">
                    <p class="font-semibold text-white mb-2">
                        Penerbit CV. Hanifida (Hanif & Idawati)
                    </p>
                    
                    {{-- INFORMASI LOKASI --}}
                    <p class="mt-1">
                        Depan Pasar Bandung Diwek, Jombang, Jawa Timur, Indonesia 61471
                    </p>

                    <hr class="my-4 border-gray-600 w-1/4 mx-auto">
                    
                    {{-- INFORMASI KONTAK TAMBAHAN --}}
                    <p class="mt-1">
                        Youtube Channel: La Raiba Hanifida
                    </p>
                    <p class="mt-1">
                        Instagram: @hanifida99
                    </p>
                    <p class="mt-1">
                        Email: hanifida.office99@gmail.com
                    </p>
                    
                    <hr class="my-4 border-gray-600 w-1/4 mx-auto">

                    {{-- COPYRIGHT --}}
                    <p class="mt-3 text-xs text-gray-400">
                        &copy; {{ date('Y') }} {{ config('app.name', 'Katalog Buku Digital') }}.
                    </p>
                </div>
            </footer>
        </div>
    </body>
</html>