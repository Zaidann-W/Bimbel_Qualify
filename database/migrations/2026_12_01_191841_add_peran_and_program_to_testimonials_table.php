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
        Schema::table('testimonials', function (Blueprint $table) {
            // Peran penulis saat menulis testimoni lewat halaman publik, mis. "Siswa SMA".
            $table->string('peran', 40)->nullable()->after('kategori');

            // Program belajar yang diikuti penulis, mis. "Sekolah Menengah Atas (SMA) & UTBK".
            $table->string('program', 120)->nullable()->after('peran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropColumn(['peran', 'program']);
        });
    }
};
