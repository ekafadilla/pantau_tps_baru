<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_bandings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_laporan')->constrained('laporans')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('id_pengguna')->constrained('users')->onUpdate('cascade')->onDelete('restrict');
            $table->enum('jenis_banding', ['penolakan', 'belum_bersih']);
            $table->text('alasan_banding');
            $table->string('foto_bukti_banding', 255);
            $table->enum('status_banding', ['menunggu', 'diterima', 'ditolak'])->default('menunggu');
            $table->text('tanggapan_admin')->nullable();
            $table->foreignId('ditinjau_oleh')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('set null');
            $table->timestamp('waktu_tinjau')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_bandings');
    }
};
