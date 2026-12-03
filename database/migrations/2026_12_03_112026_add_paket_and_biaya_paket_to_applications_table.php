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
        Schema::table('applications', function (Blueprint $table) {
            $table->string('paket')->nullable()->after('education_level'); // sd, smp, sma
            $table->decimal('biaya_paket', 12, 2)->nullable()->after('paket'); // harga paket dalam rupiah
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn(['paket', 'biaya_paket']);
        });
    }
};
