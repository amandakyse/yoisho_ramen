<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_spk', function (Blueprint $table) {
            $table->id('id_hasil_spk');

            $table->unsignedBigInteger('id_menu');

            $table->decimal('kapasitas_produksi', 12, 2);
            $table->decimal('estimasi_permintaan', 12, 2);
            $table->decimal('indeks_ketersediaan', 8, 2);

            $table->enum('status_ketersediaan', [
                'tersedia',
                'terbatas',
                'tidak tersedia'
            ]);

            $table->dateTime('waktu_perhitungan');

            $table->timestamps();

            $table->foreign('id_menu')
                ->references('id_menu')
                ->on('menu')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_spk');
    }
};
