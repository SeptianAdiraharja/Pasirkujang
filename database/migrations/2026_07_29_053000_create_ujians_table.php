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
        Schema::create('ujian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_ukt_id')->constrained('periode_ukt')->onDelete('cascade');
            $table->enum('jenis_kategori', ['jurus_tunggal', 'tanding']);
            $table->enum('kategori_usia', ['usia_dini_1', 'usia_dini_2', 'pra_remaja', 'remaja', 'dewasa']);
            $table->decimal('ambang_batas', 5, 4)->default(0.7500);
            $table->enum('status', ['draf', 'berlangsung', 'selesai'])->default('draf');
            $table->timestamps();

            // Satu periode tidak boleh punya kombinasi jenis_kategori + kategori_usia yang sama dua kali
            $table->unique(['periode_ukt_id', 'jenis_kategori', 'kategori_usia'], 'ujian_kombinasi_unik');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ujian');
    }
};
