<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration 
{
    public function up(): void
    {
        Schema::create('pendaftars', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique(); // KDN-YYYYMM-XXXXX

            // Data Perusahaan
            $table->string('bentuk_usaha', 100);
            $table->foreignId('jenis_usaha_id')->nullable()->constrained('jenis_usahas')->nullOnDelete();
            $table->string('nama_perusahaan');
            $table->string('npwp', 30)->nullable();
            $table->string('nib', 30)->nullable();

            // Alamat
            $table->text('alamat')->nullable();
            $table->string('kota')->nullable();
            $table->string('provinsi')->nullable();
            $table->string('kode_pos', 10)->nullable();

            // Data Pimpinan
            $table->string('nama_pimpinan');
            $table->string('jabatan_pimpinan')->nullable();
            $table->string('email');
            $table->string('no_telepon', 20);

            // Info Usaha
            $table->string('jumlah_karyawan', 50);

            // Status
            $table->enum('status', [
                'menunggu_verifikasi',
                'menunggu_pembayaran',
                'proses_cetak',
                'siap_diambil',
            ])->default('menunggu_verifikasi');

            // Admin
            $table->text('catatan_admin')->nullable();

            // Payment (TriPay)
            $table->string('payment_reference')->nullable(); // TriPay reference
            $table->string('payment_url')->nullable();
            $table->decimal('nominal_pembayaran', 12, 0)->nullable();
            $table->enum('payment_status', ['unpaid', 'paid', 'failed', 'expired'])->default('unpaid');
            $table->timestamp('tanggal_bayar')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftars');
    }
};
