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
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('inisial', 10);
            $table->string('avatar', 50); // warna avatar seperti: bg-palegold text-espresso, bg-espresso text-white, etc.
            $table->string('nama', 100);
            $table->string('meta', 200); // contoh: 'Alumni 2023 &bull; FK Unpad'
            $table->integer('rating'); // 1-5
            $table->text('kutipan');
            $table->date('diinput');
            $table->enum('kategori', ['Siswa Sukses', 'Wali Murid']);
            $table->boolean('tayang')->default(true);
            $table->boolean('ekstra')->default(false); // testimoni premium/extra
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
