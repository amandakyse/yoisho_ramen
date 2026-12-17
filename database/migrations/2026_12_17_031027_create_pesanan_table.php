<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id('id_pesanan');

            $table->string('nomor_pesanan', 30)->unique();
            $table->string('nomor_meja', 10);

            $table->decimal('total_harga', 12, 2)->default(0);

            $table->enum('status_pesanan', [
                'menunggu_pembayaran',
                'diproses',
                'selesai',
                'dibatalkan'
            ])->default('menunggu_pembayaran');

            $table->dateTime('waktu_pesanan');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
