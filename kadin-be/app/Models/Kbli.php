<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kbli extends Model
{
    protected $table = 'kbli';

    protected $fillable = [
        'kode',
        'nama',
        'parent_id',
        'level',
    ];

    protected $casts = [
        'level' => 'integer',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Kbli::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Kbli::class, 'parent_id');
    }

    public function allChildren(): HasMany
    {
        return $this->children()->with('allChildren');
    }

    public function scopeKategori($query)
    {
        return $query->where('level', 1);
    }

    public function scopeBidang($query)
    {
        return $query->where('level', 2);
    }

    public function scopeSubBidang($query)
    {
        return $query->where('level', 3);
    }

    public function scopeCabangSubBidang($query)
    {
        return $query->where('level', 4);
    }
}
