<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->unsignedBigInteger('id_customer')->nullable()->after('id_pesanan');
            $table->unsignedBigInteger('id_pegawai')->nullable()->after('id_customer');
            $table->text('catatan')->nullable()->after('waktu_pesanan');

            $table->foreign('id_customer')
                ->references('id_customer')
                ->on('customer')
                ->nullOnDelete();

            $table->foreign('id_pegawai')
                ->references('id_pegawai')
                ->on('pegawai')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropForeign(['id_customer']);
            $table->dropForeign(['id_pegawai']);

            $table->dropColumn([
                'id_customer',
                'id_pegawai',
                'catatan',
            ]);
        });
    }
};
