<?php
// database/migrations/..._add_final_buku_columns.php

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
            
            // Kolom Tahun Terbit (Penyebab error di salah satu screenshot)
            if (!Schema::hasColumn('bukus', 'tahun_terbit')) {
                $table->integer('tahun_terbit')->nullable()->after('penulis');
            }
            
            // Kolom Keterangan (Penyebab error di hampir semua screenshot)
            if (!Schema::hasColumn('bukus', 'keterangan')) {
                $table->text('keterangan')->nullable()->after('tahun_terbit');
            }
            
            // Kolom File dan Cover (Jika ini juga hilang)
            if (!Schema::hasColumn('bukus', 'file_pdf')) {
                $table->string('file_pdf')->nullable();
            }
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