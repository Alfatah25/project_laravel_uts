<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('films', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bioskop_id')->constrained('bioskops')->onDelete('cascade');
            $table->string('kode_film', 15)->unique();
            $table->string('judul_film', 100);
            $table->string('genre', 50);
            $table->string('sutradara', 100);
            $table->integer('durasi_menit');
            $table->enum('rating_usia', ['SU', '13+', '17+', '21+']);
            $table->integer('harga_tiket');
            $table->string('jam_tayang', 30);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('films');
    }
};