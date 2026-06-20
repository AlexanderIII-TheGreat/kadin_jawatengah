<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisUsaha extends Model
{
    protected $table = 'jenis_usahas';

    protected $fillable = [
        'nama',
        'keterangan',
    ];
}
