<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SettingTtdKota extends Model
{
    protected $table = 'setting_ttd_kotas';

    protected $fillable = [
        'kota',
        'ttd_path',
    ];
}