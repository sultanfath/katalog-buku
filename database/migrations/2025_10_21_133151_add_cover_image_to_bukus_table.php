<?php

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
        // Tambahkan kolom 'cover_image' ke tabel 'bukus'
        Schema::table('bukus', function (Blueprint $table) {
            $table->string('cover_image')->nullable()->after('file_pdf');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Hapus kolom 'cover_image' jika rollback
        Schema::table('bukus', function (Blueprint $table) {
            $table->dropColumn('cover_image');
        });
    }
};