<x-app-layout>
    {{-- JUDUL HALAMAN UNTUK TAB BROWSER --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("Anda berhasil login!") }}
                    
                    <div class="mt-4 border-t border-gray-200 pt-4">
                        <p class="text-lg font-semibold">Selamat Datang di Area Admin CV.Hanifida</p>
                        <p class="text-sm text-gray-600 mt-2">
                            Gunakan menu navigasi di atas untuk mengelola katalog buku digital Anda:
                            <ul class="list-disc list-inside mt-2 ml-4 text-sm text-gray-700">
                                <li>*Katalog*: Lihat tampilan publik.</li>
                                <li>*Manajemen Buku*: Tambah, Edit, dan Hapus data buku.</li>
                            </ul>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>