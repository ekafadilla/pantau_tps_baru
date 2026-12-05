<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'status_kehadiran')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('status_kehadiran', 30)
                    ->default('tersedia');
            });
        }

        if (!Schema::hasColumn('users', 'keterangan_kehadiran')) {
            Schema::table('users', function (Blueprint $table) {
                $table->text('keterangan_kehadiran')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'keterangan_kehadiran')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('keterangan_kehadiran');
            });
        }

        if (Schema::hasColumn('users', 'status_kehadiran')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('status_kehadiran');
            });
        }
    }
};