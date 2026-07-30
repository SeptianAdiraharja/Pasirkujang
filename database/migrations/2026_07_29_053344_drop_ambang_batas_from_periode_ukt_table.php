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
        Schema::table('periode_ukt', function (Blueprint $table) {
            $table->dropColumn('ambang_batas');
        });
    }

    public function down(): void
    {
        Schema::table('periode_ukt', function (Blueprint $table) {
            $table->decimal('ambang_batas', 5, 4)->default(0.7500)->after('status');
        });
    }
};
