<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('laporans', 'skor_prioritas')) {
            Schema::table('laporans', function (Blueprint $table) {
                $table->integer('skor_prioritas')->default(0);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('laporans', 'skor_prioritas')) {
            Schema::table('laporans', function (Blueprint $table) {
                $table->dropColumn('skor_prioritas');
            });
        }
    }
};
