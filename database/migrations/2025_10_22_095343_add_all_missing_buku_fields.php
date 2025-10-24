<?php
// database/migrations/..._add_all_missing_buku_fields.php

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
        // Tambahkan SEMUA kolom yang dibutuhkan, cek jika belum ada
        Schema::table('bukus', function (Blueprint $table) {
            
            // Kolom Tahun Terbit
            if (!Schema::hasColumn('bukus', 'tahun_terbit')) {
                $table->integer('tahun_terbit')->nullable()->after('penulis');
            }
            
            // Kolom Keterangan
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
            // Hapus kolom jika rollback
            if (Schema::hasColumn('bukus', 'tahun_terbit')) {
                $table->dropColumn('tahun_terbit');
            }
            if (Schema::hasColumn('bukus', 'keterangan')) {
                $table->dropColumn('keterangan');
            }
            if (Schema::hasColumn('bukus', 'file_pdf')) {
                $table->dropColumn('file_pdf');
            }
            if (Schema::hasColumn('bukus', 'cover_buku')) {
                $table->dropColumn('cover_buku');
            }
        });
    }
};