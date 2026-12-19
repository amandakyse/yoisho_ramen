<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('menu', 'estimasi_permintaan')) {
            Schema::table('menu', function (Blueprint $table) {
                $table->decimal('estimasi_permintaan', 8, 2)
                    ->default(0)
                    ->after('status_ketersediaan');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('menu', 'estimasi_permintaan')) {
            Schema::table('menu', function (Blueprint $table) {
                $table->dropColumn('estimasi_permintaan');
            });
        }
    }
};
