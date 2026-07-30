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
        Schema::create('hasil_saw', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_id')->constrained('anggota')->onDelete('cascade');
            $table->foreignId('periode_ukt_id')->constrained('periode_ukt')->onDelete('cascade');
            $table->decimal('nilai_preferensi', 8, 4); // hasil V
            $table->unsignedTinyInteger('ranking')->nullable();
            $table->enum('keterangan', ['lulus', 'tidak_lulus'])->nullable(); // diisi manual guru besar
            $table->timestamps();

            $table->unique(['anggota_id', 'periode_ukt_id'], 'hasil_unik');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_saws');
    }
};
