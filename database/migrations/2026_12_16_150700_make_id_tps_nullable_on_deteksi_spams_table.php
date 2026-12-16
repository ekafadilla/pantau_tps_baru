<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('deteksi_spams', function (Blueprint $table) {
            $table->unsignedBigInteger('id_tps')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::table('deteksi_spams')->whereNull('id_tps')->exists()) {
            throw new RuntimeException(
                'Tidak dapat mengembalikan id_tps menjadi NOT NULL karena masih ada data tanpa relasi TPS.'
            );
        }

        Schema::table('deteksi_spams', function (Blueprint $table) {
            $table->unsignedBigInteger('id_tps')->nullable(false)->change();
        });
    }
};
