<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_penilaian', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nik');
            $table->string('divisi');
            $table->year('periode_tahun');

            $table->string('Absensi')->nullable();
            $table->string('Kedisiplinan')->nullable();
            $table->string('Keterampilan')->nullable();
            $table->string('Inisiatif')->nullable();
            $table->string('Sikap')->nullable();
            $table->decimal('Nilai', 8, 4)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_penilaian');
    }
};
