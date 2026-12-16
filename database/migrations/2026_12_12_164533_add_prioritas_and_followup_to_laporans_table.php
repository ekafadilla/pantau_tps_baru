<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('laporans', 'jumlah_keluhan')) {
            Schema::table('laporans', function (Blueprint $table) {
                $table->unsignedInteger('jumlah_keluhan')->default(1)->after('status_laporan');
            });
        }

        if (!Schema::hasColumn('laporans', 'skor_prioritas')) {
            Schema::table('laporans', function (Blueprint $table) {
                $table->integer('skor_prioritas')->default(10)->after('jumlah_keluhan');
            });
        }

        if (!Schema::hasColumn('laporans', 'jumlah_followup')) {
            Schema::table('laporans', function (Blueprint $table) {
                $table->unsignedInteger('jumlah_followup')->default(0)->after('skor_prioritas');
            });
        }

        if (!Schema::hasColumn('laporans', 'terakhir_followup_at')) {
            Schema::table('laporans', function (Blueprint $table) {
                $table->timestamp('terakhir_followup_at')->nullable()->after('jumlah_followup');
            });
        }

        if (!Schema::hasColumn('laporans', 'is_terindikasi_palsu')) {
            Schema::table('laporans', function (Blueprint $table) {
                $table->boolean('is_terindikasi_palsu')->default(false)->after('terakhir_followup_at');
            });
        }
    }

    public function down(): void
    {
        // Tidak menghapus kolom secara otomatis karena sebagian
        // mungkin sudah tersedia sebelum migration ini dijalankan.
    }
};