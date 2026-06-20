<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendaftarFile extends Model
{
    protected $fillable = [
        'pendaftar_id',
        'label',
        'original_name',
        'file_path',
        'mime_type',
        'size',
        'uploaded_by',
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }

    /**
     * Format ukuran file ke bentuk human-readable
     */
    public function getSizeFormattedAttribute(): string
    {
        $bytes = $this->size ?? 0;
        if ($bytes >= 1048576)
            return round($bytes / 1048576, 2) . ' MB';
        if ($bytes >= 1024)
            return round($bytes / 1024, 2) . ' KB';
        return $bytes . ' B';
    }

    /**
     * Apakah file adalah gambar?
     */
    public function getIsImageAttribute(): bool
    {
        return str_starts_with($this->mime_type ?? '', 'image/');
    }

    /**
     * Apakah file adalah PDF?
     */
    public function getIsPdfAttribute(): bool
    {
        return $this->mime_type === 'application/pdf';
    }
}
