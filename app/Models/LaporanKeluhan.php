<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanKeluhan extends Model
{
    use HasFactory;

    protected $table = 'laporan_keluhans';

    protected $fillable = [
        'id_laporan',
        'id_pengguna',
        'kategori_kondisi',
        'sisi_jalan',
        'patokan_lokasi',
        'keterangan',
        'foto_bukti',
        'latitude',
        'longitude',
        'akurasi_gps',
    ];

    public function laporan()
    {
        return $this->belongsTo(Laporan::class, 'id_laporan');
    }

    public function pengguna()
    {
        return $this->belongsTo(User::class, 'id_pengguna');
    }
}
