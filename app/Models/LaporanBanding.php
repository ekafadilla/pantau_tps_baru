<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanBanding extends Model
{
    use HasFactory;

    protected $table = 'laporan_bandings';

    protected $fillable = [
        'id_laporan',
        'id_pengguna',
        'jenis_banding',
        'alasan_banding',
        'foto_bukti_banding',
        'status_banding',
        'tanggapan_admin',
        'ditinjau_oleh',
        'waktu_tinjau',
    ];

    protected $casts = [
        'waktu_tinjau' => 'datetime',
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
