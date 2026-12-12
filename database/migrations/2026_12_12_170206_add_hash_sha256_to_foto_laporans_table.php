<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('foto_laporans', function (Blueprint $table) {
            if (!Schema::hasColumn('foto_laporans', 'hash_sha256')) {
                $table->string('hash_sha256', 64)->nullable()->after('path_foto')->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('foto_laporans', function (Blueprint $table) {
            if (Schema::hasColumn('foto_laporans', 'hash_sha256')) {
                $table->dropIndex(['hash_sha256']);
                $table->dropColumn('hash_sha256');
            }
        });
    }
};
