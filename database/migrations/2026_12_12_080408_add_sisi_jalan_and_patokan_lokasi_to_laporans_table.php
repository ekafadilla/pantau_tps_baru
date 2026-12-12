<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $table->string('sisi_jalan', 30)->nullable()->after('lokasi');
            $table->string('patokan_lokasi', 255)->nullable()->after('sisi_jalan');
        });
    }

    public function down(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $table->dropColumn(['sisi_jalan', 'patokan_lokasi']);
        });
    }
};