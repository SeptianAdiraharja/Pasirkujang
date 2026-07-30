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
        Schema::dropIfExists('penilaian');

        Schema::create('penilaian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peserta_ujian_id')->constrained('peserta_ujian')->onDelete('cascade');
            $table->foreignId('kriteria_id')->constrained('kriteria')->onDelete('cascade');
            $table->unsignedTinyInteger('nilai'); // skala 1-100
            $table->timestamps();

            $table->unique(['peserta_ujian_id', 'kriteria_id'], 'penilaian_unik');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian');
    }
};
