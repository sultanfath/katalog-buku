<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; 
use Illuminate\Support\Str; // WAJIB: Untuk membuat nama file unik

class BukuController extends Controller
{
    /**
     * Tampilkan daftar buku admin (Read).
     */
    public function index()
    {
        $bukus = Buku::latest()->paginate(10); 
        return view('admin.buku.index', compact('bukus')); 
    }

    /**
     * Tampilkan form untuk membuat buku baru (Create).
     */
    public function create()
    {
        return view('admin.buku.create');
    }

    /**
     * Simpan buku baru ke database (Create).
     */
    public function store(Request $request)
    {
        // 1. Validasi Data
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'file_pdf' => 'nullable|file|mimes:pdf|max:10240', // PDF Max 10MB
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // BARU: Gambar Cover Max 2MB
        ]);

        // 2. Proses Upload File PDF
        if ($request->hasFile('file_pdf')) {
            $filename = time() . '.' . $request->file_pdf->extension();
            $request->file_pdf->move(public_path('files'), $filename);
            $validated['file_pdf'] = $filename;
        }
        
        // 3. Proses Upload Cover Image (BARU)
        if ($request->hasFile('cover_image')) {
            // Gunakan UUID untuk nama file yang lebih unik dan aman
            $imageName = Str::uuid() . '.' . $request->cover_image->extension();
            // PENTING: Simpan di public/covers
            $request->cover_image->move(public_path('covers'), $imageName);
            $validated['cover_image'] = $imageName;
        }

        // 4. Simpan ke Database
        Buku::create($validated);

        // 5. Redirect
        return redirect()->route('admin.buku.index')->with('status', 'Buku baru berhasil ditambahkan!');
    }
    
    /**
     * Tampilkan form untuk mengedit buku (Update).
     */
    public function edit(Buku $buku)
    {
        return view('admin.buku.edit', compact('buku'));
    }

    /**
     * Update buku di database (Update).
     */
    public function update(Request $request, Buku $buku)
    {
        // 1. Validasi Data
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'file_pdf' => 'nullable|file|mimes:pdf|max:10240',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        // 2. Proses Upload/Ganti File PDF
        if ($request->hasFile('file_pdf')) {
            // Hapus file PDF lama
            $oldFilePath = public_path('files/' . $buku->file_pdf);
            if ($buku->file_pdf && file_exists($oldFilePath)) {
                 unlink($oldFilePath);
            }
            $filename = time() . '.' . $request->file_pdf->extension();
            $request->file_pdf->move(public_path('files'), $filename);
            $validated['file_pdf'] = $filename;
        }
        
        // 3. Proses Upload/Ganti Cover Image (BARU)
        if ($request->hasFile('cover_image')) {
            // Hapus cover lama
            $oldCoverPath = public_path('covers/' . $buku->cover_image);
            if ($buku->cover_image && file_exists($oldCoverPath)) {
                 unlink($oldCoverPath);
            }
            // Simpan cover baru
            $imageName = Str::uuid() . '.' . $request->cover_image->extension();
            $request->cover_image->move(public_path('covers'), $imageName);
            $validated['cover_image'] = $imageName;
        }

        // 4. Update Data
        $buku->update($validated);

        // 5. Redirect
        return redirect()->route('admin.buku.index')->with('status', 'Buku berhasil diupdate!');
    }

    /**
     * Hapus buku dari database (Delete).
     */
    public function destroy(Buku $buku)
    {
        // Hapus file fisik PDF terkait
        if ($buku->file_pdf && file_exists(public_path('files/' . $buku->file_pdf))) {
             unlink(public_path('files/' . $buku->file_pdf));
        }

        // Hapus Cover Image terkait (BARU)
        if ($buku->cover_image && file_exists(public_path('covers/' . $buku->cover_image))) {
             unlink(public_path('covers/' . $buku->cover_image));
        }

        $buku->delete();

        return redirect()->route('admin.buku.index')->with('status', 'Buku berhasil dihapus!');
    }
}