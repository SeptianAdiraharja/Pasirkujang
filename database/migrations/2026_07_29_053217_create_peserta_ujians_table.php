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
        Schema::create('peserta_ujian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ujian_id')->constrained('ujian')->onDelete('cascade');
            $table->foreignId('anggota_id')->constrained('anggota')->onDelete('cascade');
            $table->timestamps();

            // Satu anggota tidak boleh terdaftar dua kali di ujian yang sama
            $table->unique(['ujian_id', 'anggota_id'], 'peserta_ujian_unik');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peserta_ujian');
    }
};
