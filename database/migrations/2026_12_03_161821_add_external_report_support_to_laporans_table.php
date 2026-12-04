<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $table->string('jenis_laporan', 30)
                ->default('tps')
                ->after('id_pengguna');

            $table->foreignId('id_wilayah')
                ->nullable()
                ->after('id_tps')
                ->constrained('wilayahs')
                ->cascadeOnUpdate()
                ->nullOnDelete();
        });

        Schema::table('laporans', function (Blueprint $table) {
            $table->dropForeign(['id_tps']);

            $table->foreignId('id_tps')
                ->nullable()
                ->change();

            $table->foreign('id_tps')
                ->references('id')
                ->on('tps')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $table->dropForeign(['id_wilayah']);
            $table->dropColumn('id_wilayah');

            $table->dropForeign(['id_tps']);

            $table->foreignId('id_tps')
                ->nullable(false)
                ->change();

            $table->foreign('id_tps')
                ->references('id')
                ->on('tps')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->dropColumn('jenis_laporan');
        });
    }
};
