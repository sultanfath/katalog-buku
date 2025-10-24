<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB; 
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    // READ ALL (INDEX)
    public function index()
    {
        $bukus = Buku::orderBy('id', 'desc')->get(); 
        return view('admin.buku.index', compact('bukus'));
    }

    // CREATE FORM
    public function create()
    {
        return view('admin.buku.create');
    }

    // CREATE (STORE DATA)
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'keterangan' => 'nullable|string', 
            'file_pdf' => 'nullable|file|mimes:pdf|max:10000', // Max 10MB
            'cover_buku' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Max 2MB
        ]);

        $pdfPath = null;
        $coverPath = null; 

        // 1. Upload File PDF
        if ($request->hasFile('file_pdf')) {
            $pdfPath = $request->file('file_pdf')->store('public/files/pdfs');
            // PERBAIKAN PATH KRITIS: Hapus 'public/' dan ganti backslash (\) menjadi forward slash (/)
            $pdfPath = str_replace('public/', '', str_replace('\\', '/', $pdfPath)); 
        }

        // 2. Upload Cover Buku
        if ($request->hasFile('cover_buku')) {
            $coverPath = $request->file('cover_buku')->store('public/files/covers');
            // PERBAIKAN PATH KRITIS: Hapus 'public/' dan ganti backslash (\) menjadi forward slash (/)
            $coverPath = str_replace('public/', '', str_replace('\\', '/', $coverPath)); 
        }

        // 3. Simpan ke Database
        Buku::create(array_merge($validatedData, [
            'file_pdf' => $pdfPath, 
            'cover_buku' => $coverPath, 
        ]));

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    // READ DETAIL (OPSIONAL)
    public function show(Buku $buku)
    {
        return view('admin.buku.show', compact('buku'));
    }

    // UPDATE FORM
    public function edit(Buku $buku)
    {
        return view('admin.buku.edit', compact('buku'));
    }

    // UPDATE DATA
    public function update(Request $request, Buku $buku)
    {
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'keterangan' => 'nullable|string',
            'file_pdf' => 'nullable|file|mimes:pdf|max:10000', 
            'cover_buku' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', 
        ]);

        $pdfPath = $buku->file_pdf;
        $coverPath = $buku->cover_buku;

        // 1. Update File PDF
        if ($request->hasFile('file_pdf')) {
            if ($buku->file_pdf) {
                Storage::delete('public/' . $buku->file_pdf); 
            }
            $pdfPath = $request->file('file_pdf')->store('public/files/pdfs');
            $pdfPath = str_replace('public/', '', str_replace('\\', '/', $pdfPath)); 
        }
        
        // 2. Update Cover Buku
        if ($request->hasFile('cover_buku')) {
            if ($buku->cover_buku) {
                Storage::delete('public/' . $buku->cover_buku); 
            }
            $coverPath = $request->file('cover_buku')->store('public/files/covers');
            $coverPath = str_replace('public/', '', str_replace('\\', '/', $coverPath)); 
        }

        // 3. Simpan Perubahan ke Database
        $buku->update(array_merge($validatedData, [
            'file_pdf' => $pdfPath, 
            'cover_buku' => $coverPath, 
        ]));

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil diperbarui!');
    }

    // DELETE DATA
    public function destroy(Buku $buku)
    {
        if ($buku->file_pdf) {
            Storage::delete('public/' . $buku->file_pdf);
        }
        if ($buku->cover_buku) {
            Storage::delete('public/' . $buku->cover_buku);
        }
        
        $buku->delete();

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil dihapus!');
    }
}