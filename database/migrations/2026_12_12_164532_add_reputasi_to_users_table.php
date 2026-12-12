<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('skor_kredibilitas')->default(100)->after('password');
            $table->timestamp('suspended_until')->nullable()->after('skor_kredibilitas');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['skor_kredibilitas', 'suspended_until']);
        });
    }
};
