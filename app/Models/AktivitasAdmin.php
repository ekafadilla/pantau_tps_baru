<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AktivitasAdmin extends Model
{
    protected $table = 'aktivitas_admins';

    protected $fillable = [
        'id_admin',
        'aktivitas',
        'metode',
        'url',
        'keterangan',
        'ip_address',
    ];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_admin');
    }
}