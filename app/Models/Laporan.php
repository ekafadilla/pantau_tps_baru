<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Laporan extends Model
{
    protected $table = 'laporans';

    protected $fillable = [
        'id_pengguna',
        'jenis_laporan',
        'id_tps',
        'id_wilayah',
        'kecamatan',
        'id_supir',
        'id_armada',
        'kategori_kondisi',
        'lokasi',
        'sisi_jalan',
        'patokan_lokasi',
        'latitude',
        'longitude',
        'keterangan',
        'waktu_pelaporan',
        'status_laporan',
        'jumlah_keluhan',
        'skor_prioritas',
        'jumlah_followup',
        'terakhir_followup_at',
        'is_terindikasi_palsu',
        'tingkat_urgensi',
        'target_waktu',
        'instruksi_penanganan',
        'id_batch_penugasan',
        'waktu_mulai',
        'waktu_kirim_pemeriksaan',
    ];

    protected function casts(): array
    {
        return [
            'waktu_pelaporan' => 'datetime',
            'target_waktu' => 'datetime',
            'waktu_mulai' => 'datetime',
            'waktu_kirim_pemeriksaan' => 'datetime',
            'terakhir_followup_at' => 'datetime',
            'is_terindikasi_palsu' => 'boolean',
        ];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengguna');
    }

    public function tps(): BelongsTo
    {
        return $this->belongsTo(Tps::class, 'id_tps');
    }

    public function wilayah(): BelongsTo
    {
        return $this->belongsTo(Wilayah::class, 'id_wilayah');
    }

    public function supir(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_supir');
    }

    public function armada(): BelongsTo
    {
        return $this->belongsTo(Armada::class, 'id_armada');
    }

    public function buktiPenanganans(): HasMany
    {
        return $this->hasMany(BuktiPenanganan::class, 'id_laporan');
    }

    public function fotoLaporans(): HasMany
    {
        return $this->hasMany(FotoLaporan::class, 'id_laporan');
    }

    public function riwayatStatuses(): HasMany
    {
        return $this->hasMany(RiwayatStatus::class, 'id_laporan');
    }

    public function penilaianUrgensis(): HasMany
    {
        return $this->hasMany(PenilaianUrgensi::class, 'id_laporan');
    }

    public function keluhans(): HasMany
    {
        return $this->hasMany(LaporanKeluhan::class, 'id_laporan');
    }

    public function bandings(): HasMany
    {
        return $this->hasMany(LaporanBanding::class, 'id_laporan');
    }
}
