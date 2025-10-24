<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Buku Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form method="POST" action="{{ route('admin.buku.store') }}" enctype="multipart/form-data">
                        {{-- resources/views/admin/buku/create.blade.php (bagian di dalam tag <form>) --}}

<form method="POST" action="{{ route('admin.buku.store') }}" enctype="multipart/form-data">
    @csrf
    
    {{-- 1. JUDUL BUKU --}}
    <div class="mb-4">
        <x-input-label for="judul" :value="__('Judul Buku')" />
        <x-text-input id="judul" class="block mt-1 w-full" type="text" name="judul" :value="old('judul')" required autofocus />
        {{-- Pesan error validasi untuk Judul --}}
        <x-input-error :messages="$errors->get('judul')" class="mt-2" /> 
    </div>

    {{-- 2. PENULIS --}}
    <div class="mb-4">
        <x-input-label for="penulis" :value="__('Nama Penulis')" />
        <x-text-input id="penulis" class="block mt-1 w-full" type="text" name="penulis" :value="old('penulis')" required />
        <x-input-error :messages="$errors->get('penulis')" class="mt-2" />
    </div>
    
    {{-- 3. TAHUN TERBIT --}}
    <div class="mb-4">
        <x-input-label for="tahun_terbit" :value="__('Tahun Terbit')" />
        <x-text-input id="tahun_terbit" class="block mt-1 w-full" type="number" name="tahun_terbit" :value="old('tahun_terbit')" required />
        <x-input-error :messages="$errors->get('tahun_terbit')" class="mt-2" />
    </div>
    
    {{-- 4. COVER BUKU (GAMBAR) --}}
    <div class="mb-4">
        <x-input-label for="cover_buku" :value="__('Upload Cover Buku (JPG/PNG)')" />
        <input id="cover_buku" name="cover_buku" type="file" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" accept="image/*" />
        <x-input-error :messages="$errors->get('cover_buku')" class="mt-2" />
    </div>

    {{-- 5. FILE PDF --}}
    <div class="mb-4">
        <x-input-label for="file_pdf" :value="__('Upload File PDF')" />
        <input id="file_pdf" name="file_pdf" type="file" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" accept=".pdf" />
        <x-input-error :messages="$errors->get('file_pdf')" class="mt-2" />
    </div>

    {{-- 6. KETERANGAN --}}
    <div class="mb-6">
        <x-input-label for="keterangan" :value="__('Keterangan / Deskripsi')" />
        <textarea id="keterangan" name="keterangan" rows="4" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('keterangan') }}</textarea>
        <x-input-error :messages="$errors->get('keterangan')" class="mt-2" />
    </div>

    {{-- TOMBOL SUBMIT --}}
    <div class="flex items-center justify-end mt-4">
        <x-primary-button>
            {{ __('Simpan Buku') }}
        </x-primary-button>
    </div>
</form>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>