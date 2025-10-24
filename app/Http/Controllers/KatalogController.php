<?php

namespace App\Http\Controllers;

use App\Models\Buku; // Penting: Pastikan Model Buku sudah ada
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    /**
     * Tampilkan daftar buku publik (Halaman Utama).
     */
    public function index()
    {
        // Mengambil 10 buku terbaru untuk ditampilkan
        $bukus = Buku::latest()->paginate(10); 
        return view('katalog.index', compact('bukus'));
    }

    /**
     * Menampilkan detail dan link download file PDF.
     * Menggunakan Route Model Binding untuk mengambil data Buku.
     */
    public function tampil(Buku $buku)
    {
        // Tampilkan view detail/tampil dengan data buku
        return view('katalog.tampil', compact('buku'));
    }
}