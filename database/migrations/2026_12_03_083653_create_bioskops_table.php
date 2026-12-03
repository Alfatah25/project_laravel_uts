<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bioskops', function (Blueprint $table) {
            $table->id();
            $table->string('kode_bioskop', 15)->unique();
            $table->string('nama_bioskop', 100);
            $table->string('lokasi_mall', 100);
            $table->string('kota', 50);
            $table->integer('jumlah_studio');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bioskops');
    }
};