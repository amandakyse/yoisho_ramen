<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pegawai', function (Blueprint $table) {
            $table->id('id_pegawai');

            $table->string('nama_pegawai', 150);
            $table->string('username', 50)->unique();
            $table->string('password');

            $table->enum('role', [
                'kasir',
                'kitchen',
                'owner'
            ]);

            $table->string('no_telepon', 20)->nullable();
            $table->boolean('status_aktif')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pegawai');
    }
};
