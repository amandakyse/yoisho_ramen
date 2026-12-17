<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');

            $table->unsignedBigInteger('id_pesanan');

            $table->enum('metode_pembayaran', [
                'tunai',
                'qris'
            ]);

            $table->decimal('jumlah_bayar', 12, 2);
            $table->dateTime('waktu_pembayaran')->nullable();

            $table->enum('status_pembayaran', [
                'menunggu',
                'berhasil',
                'gagal'
            ])->default('menunggu');

            $table->timestamps();

            $table->foreign('id_pesanan')
                ->references('id_pesanan')
                ->on('pesanan')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
