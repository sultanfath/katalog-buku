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
        // Tambahkan kolom 'file_pdf' ke tabel 'bukus'
        Schema::table('bukus', function (Blueprint $table) {
            $table->string('file_pdf')->nullable()->after('stok');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Hapus kolom 'file_pdf' jika rollback
        Schema::table('bukus', function (Blueprint $table) {
            $table->dropColumn('file_pdf');
        });
    }
};