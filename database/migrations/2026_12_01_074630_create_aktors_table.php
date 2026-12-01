<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aktors', function (Blueprint $table) {
            $table->id();
            $table->string('nama_aktor');
            $table->date('tanggal_lahir');
            $table->string('negara');
            $table->string('jenis_kelamin');
            $table->text('biografi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aktors');
    }
};
