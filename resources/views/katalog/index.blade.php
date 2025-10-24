<x-app-layout>
    {{-- Membungkus seluruh konten dengan state Alpine.js --}}
    <div x-data="{ 
        isViewingPdf: false, 
        pdfUrl: '', 
        bookTitle: '', 
        bookAuthor: '', 
        bookCoverUrl: '', 
        
        openPdf(url, title, author, coverUrl) { 
            this.pdfUrl = url; 
            this.bookTitle = title;      
            this.bookAuthor = author;
            this.bookCoverUrl = coverUrl; 
            this.isViewingPdf = true; 
            window.scrollTo({ top: 0, behavior: 'smooth' });
        } 
    }">
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                {{-- HEADER PENERBIT (DI LUAR KOTAK PUTIH) --}}
                <div class="mt-4 mb-8 text-center">
                    <p class="text-xl font-semibold text-gray-700 dark:text-gray-300">
                        Penerbit CV. Hanifida
                    </p>
                    <p class="text-md font-medium text-gray-500 dark:text-gray-500">
                        (Hanif & Idawati)
                    </p>
                </div>
                
                {{-- 1. PDF EMBED VIEWER (TAMPIL JIKA isViewingPdf TRUE) --}}
                <div x-show="isViewingPdf" class="mt-8">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                        
                        {{-- KONTEN JUDUL, PENULIS, dan COVER PDF VIEWER --}}
                        <div class="mb-4 flex flex-col items-center text-center"> 
                            
                            {{-- Tombol Kembali --}}
                            <button @click="isViewingPdf = false; pdfUrl = ''; bookTitle=''; bookAuthor=''; bookCoverUrl=''" 
                                    class="inline-flex items-center text-blue-600 hover:text-blue-800 font-semibold transition duration-150 ease-in-out mb-4">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                                Kembali ke Katalog
                            </button>
                            
                            {{-- Cover --}}
                            <div class="flex-shrink-0 w-32 mx-auto mb-4">
                                <template x-if="bookCoverUrl">
                                    {{-- PATH DI SINI SUDAH BENAR, bookCoverUrl HANYA BERISI PATH DARI DB --}}
                                    <img :src="'/storage/' + bookCoverUrl" alt="Cover Buku" class="w-full h-auto object-contain rounded shadow-lg border border-gray-200">
                                </template>
                                <template x-if="!bookCoverUrl">
                                    <div class="w-32 h-44 bg-gray-300 flex items-center justify-center rounded shadow-lg text-center text-gray-600 text-sm p-2 mx-auto">
                                        NO COVER
                                    </div>
                                </template>
                            </div>

                            {{-- Text Details (Judul dan Penulis) --}}
                            <div>
                                <h2 x-text="bookTitle" class="text-3xl font-bold text-gray-900 mt-2"></h2>
                                <p x-text="'Penulis: ' + bookAuthor" class="text-lg text-gray-600"></p>
                            </div>
                        </div>
                        
                        <div class="border border-gray-300 rounded-lg overflow-hidden mt-6">
                            {{-- iframe akan menampilkan PDF dengan tinggi 90vh --}}
                            <iframe :src="pdfUrl" class="w-full" style="height: 90vh;" frameborder="0"></iframe>
                        </div>

                    </div>
                </div>


                {{-- 2. KONTEN KATALOG UTAMA (TAMPIL JIKA isViewingPdf FALSE) --}}
                <div x-show="!isViewingPdf">

                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            
                            {{-- JUDUL UTAMA KATALOG --}}
                            <div class="mt-2 mb-8">
                                <h1 class="text-4xl font-bold text-center text-gray-900 dark:text-white">
                                    KATALOG BUKU PUBLIK
                                </h1>
                            </div>
                            
                            @if (session('error'))
                                <div class="mb-4 font-medium text-sm text-red-600 bg-red-100 p-3 rounded-lg">
                                    {{ session('error') }}
                                </div>
                            @endif

                            <div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                                @forelse ($bukus as $buku)
                                        
                                    @php
                                        // FINAL FIX: Menggunakan kolom database yang benar
                                        $pdfFileName = $buku->file_pdf ?? null;
                                        $coverPath = $buku->cover_buku ?? null; // <<-- KOREKSI NAMA KOLOM
                                        
                                        // FINAL FIX: Menggunakan PATH 'storage/' yang benar
                                        $url = $pdfFileName ? asset('storage/' . $pdfFileName) : '#'; 
                                        $cursorClass = $pdfFileName ? 'cursor-pointer' : 'cursor-default';
                                        
                                        // Siapkan data Alpine.js
                                        $jsTitle = addslashes($buku->judul ?? 'Judul Tidak Diketahui');
                                        $jsAuthor = addslashes($buku->penulis ?? 'Penulis Tidak Diketahui');
                                        
                                        // SIAPKAN URL COVER UNTUK DIKIRIM KE ALPINE (Hanya path internal)
                                        $jsCoverUrl = $coverPath ? $coverPath : '';
                                    @endphp

                                    <div 
                                        @click="{{ $pdfFileName ? "openPdf('$url', '$jsTitle', '$jsAuthor', '$jsCoverUrl')" : 'event.preventDefault()' }}"
                                        class="scale-100 p-4 bg-gray-100/50 dark:bg-gray-800/50 ring-1 ring-gray-900/50 dark:ring-gray-700/50 flex flex-col items-center justify-between rounded-lg shadow-2xl shadow-gray-500/20 dark:shadow-none transition-all duration-250 hover:scale-[1.02] focus:outline focus:outline-2 focus:outline-red-500 min-h-[350px] {{ $cursorClass }}">
                                        
                                        {{-- TAMPILAN COVER DI KARTU --}}
                                        <div class="flex flex-col items-center w-full">
                                            @if ($coverPath) 
                                                {{-- FINAL FIX: Menggunakan PATH 'storage/' yang benar --}}
                                                <img src="{{ asset('storage/' . $coverPath) }}" 
                                                     alt="Cover {{ $buku->judul }}" 
                                                     class="w-full max-w-[120px] h-44 object-contain rounded shadow-lg border border-gray-200"> 
                                            @else
                                                <div class="w-full max-w-[120px] h-44 bg-gray-300 flex items-center justify-center rounded shadow-lg text-center text-gray-600 text-sm p-2">
                                                    NO COVER
                                                </div>
                                            @endif

                                            <h2 class="mt-4 text-lg font-semibold text-gray-900 dark:text-white text-center line-clamp-2">{{ $buku->judul }}</h2>
                                        </div>

                                        <div class="mt-2 w-full text-center">
                                            <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed">
                                                Penulis: **{{ $buku->penulis }}**
                                            </p>
                                            
                                            <p class="mt-2 text-xs font-semibold {{ $pdfFileName ? 'text-blue-600' : 'text-red-600' }}">
                                                {{ $pdfFileName ? 'KLIK UNTUK BACA' : 'FILE PDF TIDAK TERSEDIA' }}
                                            </p>
                                        </div>

                                    </div>
                                @empty
                                    <div class="p-6 bg-white overflow-hidden shadow-xl sm:rounded-lg col-span-full text-center">
                                        <p class="text-red-600 font-bold">Tidak ada buku yang ditemukan di database.</p>
                                        <p class="text-gray-500 mt-2">Silakan tambahkan data buku dan nama file PDF melalui halaman Admin.</p>
                                    </div>
                                @endforelse
                            </div>

                            {{-- Link Pagination --}}
                            <div class="mt-6">
                                {{ $bukus->links() }}
                            </div>

                        </div>
                    </div>
                </div>
                {{-- END KONTEN KATALOG --}}
            </div>
        </div>
    </div>
</x-app-layout>