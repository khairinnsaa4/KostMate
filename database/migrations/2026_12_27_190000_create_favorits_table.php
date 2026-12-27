<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('favorits', function (Blueprint $table) {
            $table->id('id_favorit');
            $table->foreignId('id_mahasiswa')->constrained('pengguna', 'id_pengguna')->cascadeOnDelete();
            $table->foreignId('id_kost')->constrained('kost', 'id_kost')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['id_mahasiswa', 'id_kost']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorits');
    }
};
