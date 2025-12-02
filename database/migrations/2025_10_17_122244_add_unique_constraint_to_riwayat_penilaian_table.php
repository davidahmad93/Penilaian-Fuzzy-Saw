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
        Schema::table('riwayat_penilaian', function (Blueprint $table) {
            // Jadikan kombinasi NIK dan Tahun sebagai unik
            $table->unique(['nik', 'periode_tahun']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('riwayat_penilaian', function (Blueprint $table) {
            //
        });
    }
};
