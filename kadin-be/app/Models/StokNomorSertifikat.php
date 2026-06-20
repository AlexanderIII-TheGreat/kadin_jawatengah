<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokNomorSertifikat extends Model
{
    protected $table = 'stok_nomor_sertifikats';

    protected $fillable = [
        'nomor',
        'status',
        'pendaftar_id',
        'imported_at',
        'used_at',
    ];

    protected $casts = [
        'imported_at' => 'datetime',
        'used_at'     => 'datetime',
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }

    public function scopeTersedia($query)
    {
        return $query->where('status', 'tersedia')->orderBy('nomor');
    }
}
