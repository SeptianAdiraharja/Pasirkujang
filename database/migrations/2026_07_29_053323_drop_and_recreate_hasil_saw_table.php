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
        Schema::dropIfExists('hasil_saw');

        Schema::create('hasil_saw', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peserta_ujian_id')->unique()->constrained('peserta_ujian')->onDelete('cascade');
            $table->decimal('nilai_preferensi', 8, 4);
            $table->unsignedTinyInteger('ranking')->nullable();
            $table->enum('keterangan', ['lulus', 'tidak_lulus'])->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_saw');
    }
};
