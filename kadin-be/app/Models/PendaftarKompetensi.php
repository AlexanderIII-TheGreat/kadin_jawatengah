<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendaftarKompetensi extends Model
{
    protected $table = 'pendaftar_kompetensis';

    protected $fillable = [
        'pendaftar_id',
        'kbli_id',
        'kualifikasi',
        'jumlah_tenaga_ahli',
        'jumlah_kontrak',
        'urutan',
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }

    public function kbli()
    {
        return $this->belongsTo(Kbli::class, 'kbli_id');
    }
}