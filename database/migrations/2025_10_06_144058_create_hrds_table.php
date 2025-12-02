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
        Schema::create('hrds', function (Blueprint $table) {
            $table->id();
            $table->string('Nama');
            $table->integer('NIK');
            $table->enum('Absensi', ['100', '75', '50', '25', '0'])->nullable();
            $table->enum('Kedisiplinan', ['100', '75', '50', '25', '0'])->nullable();
            $table->enum('Keterampilan', ['100', '75', '50', '25', '0'])->nullable();
            $table->enum('Inisiatif', ['100', '75', '50', '25', '0'])->nullable();
            $table->enum('Sikap', ['100', '75', '50', '25', '0'])->nullable();
            $table->string('Nilai')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hrds');
    }
};