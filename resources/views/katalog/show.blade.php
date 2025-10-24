{{-- resources/views/katalog/show.blade.php --}}

<x-guest-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 lg:p-8">
                    
                    <a href="{{ route('katalog.index') }}" class="text-indigo-600 hover:text-indigo-800 font-semibold mb-6 block">
                        &larr; Kembali ke Katalog
                    </a>

                    <div class="flex flex-col md:flex-row gap-8">
                        
                        {{-- Bagian Cover Buku --}}
                        <div class="md:w-1/3 flex-shrink-0">
                            @if ($buku->cover_buku)
                                {{-- PATH yang BENAR untuk Cover --}}
                                <img src="{{ asset('storage/' . $buku->cover_buku) }}" 
                                     alt="Cover {{ $buku->judul }}" 
                                     class="w-full h-auto rounded-lg shadow-lg">
                            @else
                                {{-- Placeholder jika Cover tidak ada --}}
                                <div class="w-full h-64 bg-gray-200 flex items-center justify-center rounded-lg shadow-lg text-gray-500 font-semibold">
                                    NO COVER
                                </div>
                            @endif
                        </div>

                        {{-- Bagian Detail Buku & Link PDF --}}
                        <div class="md:w-2/3">
                            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $buku->judul }}</h1>
                            <p class="text-lg text-gray-600 mb-4">Penulis: {{ $buku->penulis }}</p>

                            <div class="space-y-3 text-gray-700">
                                <p><strong>Tahun Terbit:</strong> {{ $buku->tahun_terbit }}</p>
                                <p><strong>Keterangan:</strong> {{ $buku->keterangan ?? 'Tidak ada keterangan.' }}</p>
                            </div>

                            <hr class="my-6">

                            {{-- Link File PDF (HARUS MUNCUL DI HALAMAN) --}}
                            @if ($buku->file_pdf)
                                {{-- PATH yang BENAR untuk PDF --}}
                                <a href="{{ asset('storage/' . $buku->file_pdf) }}" 
                                   target="_blank" 
                                   class="inline-flex items-center px-6 py-3 bg-red-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-red-700 active:bg-red-900 focus:outline-none focus:border-red-900 focus:ring ring-red-300 transition ease-in-out duration-150 mt-4">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    Lihat File PDF
                                </a>
                            @else
                                <p class="mt-4 text-red-600 font-semibold">File PDF tidak tersedia.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>