<x-guest-layout>
    {{-- Container utama halaman detail --}}
    <div class="max-w-4xl mx-auto p-6 lg:p-8 bg-white shadow-xl sm:rounded-lg">
        
        {{-- Tombol Kembali ke Katalog --}}
        <a href="{{ route('katalog.index') }}" class="text-blue-500 hover:text-blue-700 text-sm mb-6 block">
            &larr; Kembali ke Katalog
        </a>

        <div class="flex flex-col md:flex-row gap-8 mb-8">
            
            {{-- Bagian Cover/Gambar --}}
            <div class="flex-shrink-0 w-full md:w-1/3 flex justify-center">
                @if ($buku->cover_image)
                    <img src="{{ asset('covers/' . $buku->cover_image) }}" 
                         alt="Cover {{ $buku->judul }}" 
                         class="w-full max-w-xs h-auto object-contain rounded shadow-lg">
                @else
                    <div class="w-full max-w-xs h-64 bg-gray-300 flex items-center justify-center rounded shadow-lg text-center text-gray-600 text-lg p-4">
                        TIDAK ADA COVER
                    </div>
                @endif
            </div>

            {{-- Bagian Detail Text --}}
            <div class="flex-grow md:w-2/3">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $buku->judul }}</h1>
                <p class="text-xl text-gray-600 mb-4">Penulis: **{{ $buku->penulis }}**</p>
                
                <hr class="my-4">
                
                {{-- STOK SUDAH DIHAPUS DI SINI --}}
            </div>
        </div>
        
        <hr class="my-6">
        
        {{-- AREA EMBEDDED PDF --}}
        @if ($buku->file_pdf)
            <div class="mt-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Baca E-book di Sini:</h2>
                
                {{-- Menggunakan <iframe> untuk menampilkan PDF di dalam halaman --}}
                <iframe src="{{ asset('files/' . $buku->file_pdf) }}" 
                        style="width:100%; height:800px; border:none;" 
                        title="{{ $buku->judul }} PDF">
                    
                    {{-- Fallback text --}}
                    <p>Browser Anda tidak mendukung embedding PDF. <a href="{{ asset('files/' . $buku->file_pdf) }}" target="_blank" class="text-blue-600 underline">Klik di sini untuk melihat/mengunduh PDF.</a></p>
                </iframe>
            </div>
        @else
            <p class="mt-6 text-sm text-red-500">File PDF tidak tersedia untuk dibaca.</p>
        @endif
        
    </div>
</x-guest-layout>