<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $table->unsignedInteger('jumlah_keluhan')->default(1)->after('status_laporan');
            $table->integer('skor_prioritas')->default(10)->after('jumlah_keluhan');
            $table->unsignedInteger('jumlah_followup')->default(0)->after('skor_prioritas');
            $table->timestamp('terakhir_followup_at')->nullable()->after('jumlah_followup');
            $table->boolean('is_terindikasi_palsu')->default(false)->after('terakhir_followup_at');
        });
    }

    public function down(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $table->dropColumn([
                'jumlah_keluhan',
                'skor_prioritas',
                'jumlah_followup',
                'terakhir_followup_at',
                'is_terindikasi_palsu',
            ]);
        });
    }
};
