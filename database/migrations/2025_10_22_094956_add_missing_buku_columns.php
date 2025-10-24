<?php
// database/migrations/..._add_missing_buku_columns.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tambahkan kolom yang hilang ke tabel 'bukus'
        Schema::table('bukus', function (Blueprint $table) {
            // Kita tambahkan semua kolom yang dicari oleh Controller
            // Jika kolom sudah ada, Laravel akan mengabaikannya
            
            // Kolom Tahun Terbit (Jika hilang)
            if (!Schema::hasColumn('bukus', 'tahun_terbit')) {
                $table->integer('tahun_terbit')->nullable()->after('penulis');
            }
            
            // Kolom Keterangan (Penyebab utama error Anda)
            if (!Schema::hasColumn('bukus', 'keterangan')) {
                $table->text('keterangan')->nullable()->after('tahun_terbit');
            }
            
            // Kolom File PDF
            if (!Schema::hasColumn('bukus', 'file_pdf')) {
                $table->string('file_pdf')->nullable();
            }
            
            // Kolom Cover Buku
            if (!Schema::hasColumn('bukus', 'cover_buku')) {
                $table->string('cover_buku')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bukus', function (Blueprint $table) {
            $table->dropColumn(['tahun_terbit', 'keterangan', 'file_pdf', 'cover_buku']);
        });
    }
};