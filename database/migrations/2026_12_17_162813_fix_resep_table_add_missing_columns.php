<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resep', function (Blueprint $table) {
            // Mengubah nama primary key id menjadi id_resep
            $table->renameColumn('id', 'id_resep');
        });

        Schema::table('resep', function (Blueprint $table) {
            // Menambahkan kolom yang belum tersedia
            $table->unsignedBigInteger('id_menu');
            $table->unsignedBigInteger('id_bahan');
            $table->decimal('jumlah_bahan', 12, 2);

            // Relasi ke tabel menu
            $table->foreign('id_menu')
                ->references('id_menu')
                ->on('menu')
                ->onDelete('cascade');

            // Relasi ke tabel bahan baku
            $table->foreign('id_bahan')
                ->references('id_bahan')
                ->on('bahan_baku')
                ->onDelete('restrict');

            // Satu bahan hanya satu kali dalam resep menu yang sama
            $table->unique(['id_menu', 'id_bahan']);
        });
    }

    public function down(): void
    {
        Schema::table('resep', function (Blueprint $table) {
            $table->dropForeign(['id_menu']);
            $table->dropForeign(['id_bahan']);
            $table->dropUnique(['id_menu', 'id_bahan']);

            $table->dropColumn([
                'id_menu',
                'id_bahan',
                'jumlah_bahan',
            ]);
        });

        Schema::table('resep', function (Blueprint $table) {
            $table->renameColumn('id_resep', 'id');
        });
    }
};
