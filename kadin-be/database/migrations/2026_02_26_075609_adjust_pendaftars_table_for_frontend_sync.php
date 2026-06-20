<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration 
{
    public function up(): void
    {
        Schema::table('pendaftars', function (Blueprint $table) {
            $table->dropForeign(['jenis_usaha_id']);
            $table->dropColumn(['jenis_usaha_id', 'alamat', 'kota', 'provinsi', 'kode_pos', 'jabatan_pimpinan']);

            $table->string('jenis_usaha')->nullable()->after('bentuk_usaha');
            $table->string('password')->nullable()->after('no_telepon');

            $table->renameColumn('nama_pimpinan', 'nama_lengkap');
            $table->renameColumn('no_telepon', 'telepon');
        });
    }

    public function down(): void
    {
        Schema::table('pendaftars', function (Blueprint $table) {
            $table->renameColumn('nama_lengkap', 'nama_pimpinan');
            $table->renameColumn('telepon', 'no_telepon');

            $table->dropColumn(['jenis_usaha', 'password']);

            $table->foreignId('jenis_usaha_id')->nullable()->constrained('jenis_usahas')->nullOnDelete();
            $table->text('alamat')->nullable();
            $table->string('kota')->nullable();
            $table->string('provinsi')->nullable();
            $table->string('kode_pos', 10)->nullable();
            $table->string('jabatan_pimpinan')->nullable();
        });
    }
};
