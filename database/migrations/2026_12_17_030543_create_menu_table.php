<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu', function (Blueprint $table) {
            $table->id('id_menu');

            $table->unsignedBigInteger('id_kategori');

            $table->string('nama_menu', 150);
            $table->text('deskripsi')->nullable();
            $table->decimal('harga', 12, 2);
            $table->string('gambar')->nullable();

            $table->enum('status_ketersediaan', [
                'tersedia',
                'terbatas',
                'tidak tersedia'
            ])->default('tersedia');

            $table->timestamps();

            $table->foreign('id_kategori')
                ->references('id_kategori')
                ->on('kategori_menu')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu');
    }
};
