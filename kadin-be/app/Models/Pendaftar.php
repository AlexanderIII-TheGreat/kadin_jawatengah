<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Pendaftar extends Model
{
    protected $table = 'pendaftars';

    protected $fillable = [
        'kode',
        'bentuk_usaha',
        'jenis_usaha_id',
        'kbli_id',
        'nama_perusahaan',
        'npwp',
        'nib',
        'nama_lengkap',
        'email',
        'telepon',
        'password',
        'jumlah_karyawan',
        'status',
        'nomor_sertifikat',
        'nomor_ktab',
        'catatan_admin',
        'payment_reference',
        'payment_url',
        'nominal_pembayaran',
        'payment_status',
        'npwp_direktur',
        'alamat',
        'kabupaten_kota',
        'pmdn',
        'akta_notaris',
        'akta_nomor',
        'akta_tanggal',
        'akta_perubahan_notaris',
        'akta_perubahan_nomor',
        'akta_perubahan_tanggal',
        'modal_statuta',
        'modal_dasar',
        'modal_ditempatkan',
        'modal_non_ekuitas',
        'kemampuan_keuangan',
        'surat_dukungan_bank',
        'nilai_proyek',
        'omset_tahunan',
        'pn_nomor_tanggal',
        'kehakiman_nomor_tanggal',
        'berita_negara_nomor',
        'berita_negara_tanggal',
        'pmdn_nomor_ijin',
        'pmdn_tanggal_ijin',
        'sup_nomor_ijin',
        'sup_tanggal_ijin',
        'siks_nomor_ijin',
        'siks_tanggal_ijin',
        'tanggal_bayar',
        'bukti_bayar_path',
        'bukti_bayar_original_name',
        'sertifikat_path',
        'sertifikat_pdf_path',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'tanggal_bayar' => 'datetime',
        'nominal_pembayaran' => 'decimal:0',
        'password' => 'hashed',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->kode)) {
                $model->kode = static::generateKode();
            }
        });

        static::created(function ($model) {
            try {
                if ($model->status === 'menunggu_verifikasi') {
                    \Illuminate\Support\Facades\Mail::to($model->email)->send(new \App\Mail\PendaftarMenungguVerifikasiMail($model));
                }
            } catch (\Exception $e) {
                logger()->error('Mail error on created event: ' . $e->getMessage());
            }
        });

        static::updated(function ($model) {
            if ($model->isDirty('status')) {
                try {
                    $newStatus = $model->status;
                    match ($newStatus) {
                        'menunggu_verifikasi' => \Illuminate\Support\Facades\Mail::to($model->email)->send(new \App\Mail\PendaftarMenungguVerifikasiMail($model)),
                        'menunggu_pembayaran' => \Illuminate\Support\Facades\Mail::to($model->email)->send(new \App\Mail\PendaftarMenungguPembayaranMail($model)),
                        'proses_cetak'        => \Illuminate\Support\Facades\Mail::to($model->email)->send(new \App\Mail\PendaftarProsesCetakMail($model)),
                        'siap_diambil'        => \Illuminate\Support\Facades\Mail::to($model->email)->send(new \App\Mail\PendaftarSiapDiambilMail($model)),
                        default => null,
                    };
                } catch (\Exception $e) {
                    logger()->error('Mail error on updated event: ' . $e->getMessage());
                }
            }
        });
    }

    protected static function generateKode(): string
    {
        $prefix = 'KDN-' . now()->format('Ym') . '-';
        do {
            $kode = $prefix . strtoupper(Str::random(5));
        } while (static::where('kode', $kode)->exists());

        return $kode;
    }

    public function jenisUsaha()
    {
        return $this->belongsTo(JenisUsaha::class , 'jenis_usaha_id');
    }

    public function kbli()
    {
        return $this->belongsTo(Kbli::class, 'kbli_id');
    }

    public function files()
    {
        return $this->hasMany(PendaftarFile::class)->latest();
    }

    public function kompetensis()
    {
        return $this->hasMany(PendaftarKompetensi::class)->with('kbli')->orderBy('urutan');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
                'menunggu_verifikasi' => 'Menunggu Verifikasi',
                'menunggu_pembayaran' => 'Menunggu Pembayaran',
                'proses_cetak' => 'Proses Cetak Sertifikat',
                'siap_diambil' => 'Sertifikat Siap Diambil',
                default => $this->status,
            };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
                'menunggu_verifikasi' => 'warning',
                'menunggu_pembayaran' => 'info',
                'proses_cetak' => 'primary',
                'siap_diambil' => 'success',
                default => 'secondary',
            };
    }

    /**
     * Get the next possible status in the flow.
     */
    public static function nextStatus(string $current): ?string
    {
        $flow = [
            'menunggu_verifikasi' => 'menunggu_pembayaran',
            'menunggu_pembayaran' => 'proses_cetak',
            'proses_cetak' => 'siap_diambil',
            'siap_diambil' => null,
        ];

        return $flow[$current] ?? null;
    }
}