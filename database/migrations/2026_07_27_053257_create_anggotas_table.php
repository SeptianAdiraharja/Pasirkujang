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
        Schema::create('anggota', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->unsignedTinyInteger('usia');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->enum('sabuk_sekarang', ['putih', 'kuning', 'oren', 'merah']);
            $table->enum('sabuk_diuji', ['putih', 'kuning', 'oren', 'merah']);
            $table->enum('kategori', ['usia_dini_1', 'usia_dini_2', 'pra_remaja', 'remaja', 'dewasa']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anggotas');
    }
};
