<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_keluhans', function (Blueprint $table) {
            $table->decimal('gps_latitude', 10, 7)->nullable()->after('akurasi_gps');
            $table->decimal('gps_longitude', 10, 7)->nullable()->after('gps_latitude');
        });
    }

    public function down(): void
    {
        Schema::table('laporan_keluhans', function (Blueprint $table) {
            $table->dropColumn(['gps_latitude', 'gps_longitude']);
        });
    }
};
