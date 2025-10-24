{{-- resources/views/admin/buku/index.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 lg:p-8 bg-white border-b border-gray-200">
                    
                    <h3 class="text-2xl font-bold mb-6">Manajemen Buku</h3>

                    {{-- Tombol Tambah Buku --}}
                    <a href="{{ route('admin.buku.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150 mb-4">
                        Tambah Buku
                    </a>

                    {{-- Notifikasi (Sukses/Error) --}}
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    {{-- TABEL DATA BUKU --}}
                    @if ($bukus->count() > 0)
                    <div class="overflow-x-auto shadow-md sm:rounded-lg">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">NO</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">JUDUL</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">PENULIS</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">TAHUN TERBIT</th> 
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">FILE PDF</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-700 uppercase tracking-wider">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bukus as $index => $buku)
                                    <tr class="bg-white border-b hover:bg-gray-100">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $index + 1 }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $buku->judul }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $buku->penulis }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $buku->tahun_terbit }}</td> 
                                        
                                        {{-- FILE PDF (LINK LIHAT) --}}
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                            @if ($buku->file_pdf)
                                                {{-- Menggunakan asset('storage/...') untuk path file yang benar --}}
                                                <a href="{{ asset('storage/' . $buku->file_pdf) }}" target="_blank" class="text-blue-600 hover:text-blue-800 font-semibold">Lihat PDF</a>
                                            @else
                                                <span class="text-red-500">Tidak Ada</span>
                                            @endif
                                        </td>
                                        
                                        {{-- AKSI (EDIT & HAPUS) --}}
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="{{ route('admin.buku.edit', $buku->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3 transition duration-150">Edit</a>
                                            <form action="{{ route('admin.buku.destroy', $buku->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 transition duration-150" onclick="return confirm('Yakin ingin menghapus buku {{ $buku->judul }}?')">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                        {{-- Pesan "Belum ada data buku" --}}
                        <p class="mt-4 text-gray-500 p-4 border border-gray-300 rounded-md">
                            Belum ada data buku yang tersimpan. Silakan tambahkan buku baru menggunakan tombol di atas.
                        </p>
                    @endif
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>