<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aktor_id')
                  ->constrained('aktors')
                  ->cascadeOnDelete();

            $table->string('judul_film');
            $table->string('nama_karakter');
            $table->string('jenis_peran');
            $table->year('tahun_film');
            $table->decimal('bayaran', 12, 2);
            $table->string('durasi_kontrak');
            $table->string('status');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perans');
    }
};
