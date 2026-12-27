<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kamar', function (Blueprint $table) {
            $table->string('ukuran_kamar', 50)->nullable();
            $table->text('deskripsi_singkat')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('kamar', function (Blueprint $table) {
            $table->dropColumn(['ukuran_kamar', 'deskripsi_singkat']);
        });
    }
};
