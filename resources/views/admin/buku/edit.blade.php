<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Buku: ' . $buku->judul) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- TOMBOL KEMBALI --}}
                    <div class="mb-6">
                        <a href="{{ route('admin.buku.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                            Kembali ke Daftar Buku
                        </a>
                    </div>
                    
                    <h3 class="text-2xl font-bold mb-6 border-b pb-3">Formulir Edit Buku</h3>

                    {{-- FORM EDIT BUKU (Mengarahkan ke method UPDATE) --}}
                    <form method="POST" action="{{ route('admin.buku.update', $buku->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') {{-- WAJIB untuk method update --}}
                        
                        {{-- 1. JUDUL BUKU --}}
                        <div class="mb-4">
                            <x-input-label for="judul" :value="__('Judul Buku')" />
                            {{-- Menggunakan $buku->judul sebagai nilai default --}}
                            <x-text-input id="judul" class="block mt-1 w-full" type="text" name="judul" :value="old('judul', $buku->judul)" required autofocus />
                            <x-input-error :messages="$errors->get('judul')" class="mt-2" />
                        </div>

                        {{-- 2. PENULIS --}}
                        <div class="mb-4">
                            <x-input-label for="penulis" :value="__('Nama Penulis')" />
                            <x-text-input id="penulis" class="block mt-1 w-full" type="text" name="penulis" :value="old('penulis', $buku->penulis)" required />
                            <x-input-error :messages="$errors->get('penulis')" class="mt-2" />
                        </div>
                        
                        {{-- 3. TAHUN TERBIT --}}
                        <div class="mb-4">
                            <x-input-label for="tahun_terbit" :value="__('Tahun Terbit')" />
                            <x-text-input id="tahun_terbit" class="block mt-1 w-full" type="number" name="tahun_terbit" :value="old('tahun_terbit', $buku->tahun_terbit)" required />
                            <x-input-error :messages="$errors->get('tahun_terbit')" class="mt-2" />
                        </div>
                        
                        {{-- 4. COVER BUKU (GAMBAR) --}}
                        <div class="mb-4">
                            <x-input-label for="cover_buku" :value="__('Upload Cover Buku (Kosongkan jika tidak diubah)')" />
                            
                            {{-- Tampilkan Cover lama jika ada --}}
                            @if ($buku->cover_buku)
                                <p class="text-sm text-gray-600 mb-2">Cover saat ini:</p>
                                <img src="{{ asset('storage/' . $buku->cover_buku) }}" alt="Cover Buku" class="w-24 h-auto object-cover rounded mb-2">
                            @endif
                            
                            <input id="cover_buku" name="cover_buku" type="file" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" accept="image/*" />
                            <x-input-error :messages="$errors->get('cover_buku')" class="mt-2" />
                        </div>

                        {{-- 5. FILE PDF --}}
                        <div class="mb-4">
                            <x-input-label for="file_pdf" :value="__('Upload File PDF (Kosongkan jika tidak diubah)')" />
                            
                            {{-- Tampilkan status PDF lama --}}
                            @if ($buku->file_pdf)
                                <p class="text-sm text-gray-600 mb-2">File PDF saat ini: <span class="font-medium text-green-600">Ada</span></p>
                            @else
                                <p class="text-sm text-gray-600 mb-2">File PDF saat ini: <span class="font-medium text-red-600">Tidak Ada</span></p>
                            @endif

                            <input id="file_pdf" name="file_pdf" type="file" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" accept=".pdf" />
                            <x-input-error :messages="$errors->get('file_pdf')" class="mt-2" />
                        </div>

                        {{-- 6. KETERANGAN --}}
                        <div class="mb-6">
                            <x-input-label for="keterangan" :value="__('Keterangan / Deskripsi')" />
                            <textarea id="keterangan" name="keterangan" rows="4" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('keterangan', $buku->keterangan) }}</textarea>
                            <x-input-error :messages="$errors->get('keterangan')" class="mt-2" />
                        </div>

                        {{-- TOMBOL SUBMIT --}}
                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button>
                                {{ __('Perbarui Buku') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>