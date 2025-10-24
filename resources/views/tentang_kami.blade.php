<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- HEADER PENERBIT (DI LUAR KOTAK PUTIH) --}}
            <div class="mt-4 mb-8 text-center">
                <p class="text-xl font-semibold text-gray-700">
                    Penerbit CV. Hanifida
                </p>
                <p class="text-md font-medium text-gray-500">
                    (Hanif & Idawati)
                </p>
            </div>
            
            {{-- KOTAK UTAMA TENTANG KAMI --}}
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-8 lg:p-10 text-gray-900">
                    
                    {{-- SEKSI 1: JUDUL DAN PROFIL --}}
                    <h1 class="text-3xl font-bold text-center text-gray-900 mb-6 border-b pb-4">
                        TENTANG KAMI: PENERBIT CV. HANIFIDA
                    </h1>
                    
                    <div class="text-center mb-10">
                        <p class="text-lg text-gray-700 italic">
                            "Mencerdaskan Generasi melalui Literasi Inovatif."
                        </p>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                        {{-- SEKSI 2: KONTEN TEKS & KONTAK --}}
                        <div>
                            <h2 class="text-2xl font-semibold text-gray-800 mb-3">Profil Penerbit</h2>
                            <p class="text-gray-600 mb-4">
                                CV. Hanifida adalah penerbit yang didirikan oleh pasangan Hanif & Idawati. Kami berkomitmen penuh untuk mendukung dunia pendidikan dan literasi dengan menerbitkan buku-buku berkualitas tinggi.
                            </p>
                            
                            <h2 class="text-2xl font-semibold text-gray-800 mt-6 mb-3">Informasi Kontak & Alamat</h2>
                            <ul class="space-y-2 text-gray-700">
                                <li class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    Email: hanifida.office99@gmail.com
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    Alamat: Depan Pasar Bandung Diwek, Jombang, Indonesia 61471
                                </li>
                            </ul>
                        </div>

                        {{-- SEKSI 3: PETA LOKASI (URL EMBED GOOGLE MAPS ASLI & MENGGUNAKAN HTTPS) --}}
                        <div class="h-96">
                            <h2 class="text-2xl font-semibold text-gray-800 mb-3">Lokasi</h2>
                            <div class="border-4 border-gray-200 rounded-lg shadow-lg h-full overflow-hidden">
                                <iframe 
                                    src="https://maps.google.com/?cid=13385956542285159854&g_mp=Cidnb29nbGUubWFwcy5wbGFjZXMudjEuUGxhY2VzLlNlYXJjaFRleHQ8" 
                                    width="100%" 
                                    height="100%" 
                                    style="border:0;" 
                                    allowfullscreen="" 
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>