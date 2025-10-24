<?php
// app/Models/Buku.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;
    
    // WAJIB: Mengizinkan pengisian massal untuk semua kolom form
    protected $fillable = [
        'judul',
        'penulis',
        'tahun_terbit',
        'keterangan',
        'file_pdf',       // <-- WAJIB ADA
        'cover_buku',     // <-- WAJIB ADA
    ];
}