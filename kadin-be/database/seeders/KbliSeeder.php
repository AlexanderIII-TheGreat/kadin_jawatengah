<?php

namespace Database\Seeders;

use App\Models\Kbli;
use Illuminate\Database\Seeder;

class KbliSeeder extends Seeder
{
    public function run(): void
    {
        // Kategori
        $kategori = Kbli::create([
            'nama' => 'JASA KONSULTANSI NON KONSTRUKSI',
            'kode' => null,
            'level' => 1,
            'parent_id' => null,
        ]);

        // Bidang 1.01 - Pengembangan Pertanian dan Pedesaan
        $bidang101 = Kbli::create([
            'nama' => 'Bidang Pengembangan Pertanian dan Pedesaan',
            'kode' => '1.01',
            'level' => 2,
            'parent_id' => $kategori->id,
        ]);

        // Sub Bidang 1.01
        $subBidang = [
            ['kode' => '1.01.01', 'nama' => 'Prasarana sosial dan pengembangan / partisipasi masyarakat'],
            ['kode' => '1.01.02', 'nama' => 'Kredit dan kelembagaan pertanian'],
            ['kode' => '1.01.03', 'nama' => 'Perkebunan dan mekanisasi pertanian'],
            ['kode' => '1.01.04', 'nama' => 'Pembibitan'],
            ['kode' => '1.01.05', 'nama' => 'Pengendalian hama / penyakit tanaman'],
            ['kode' => '1.01.06', 'nama' => 'Peternakan'],
            ['kode' => '1.01.07', 'nama' => 'Kehutanan'],
            ['kode' => '1.01.08', 'nama' => 'Perikanan'],
            ['kode' => '1.01.09', 'nama' => 'Tanaman keras, tanaman pangan, dan produk tanaman lain'],
            ['kode' => '1.01.10', 'nama' => 'Konservasi dan penghijauan'],
        ];

        foreach ($subBidang as $sub) {
            Kbli::create([
                'nama' => $sub['nama'],
                'kode' => $sub['kode'],
                'level' => 3,
                'parent_id' => $bidang101->id,
            ]);
        }

        // Bidang 1.02 - Transportasi
        $bidang102 = Kbli::create([
            'nama' => 'Bidang Transportasi',
            'kode' => '1.02',
            'level' => 2,
            'parent_id' => $kategori->id,
        ]);

        // Sub Bidang 1.02.01 - Pengembangan Sarana Transportasi
        $subBidang10201 = Kbli::create([
            'nama' => 'Pengembangan Sarana Transportasi',
            'kode' => '1.02.01',
            'level' => 3,
            'parent_id' => $bidang102->id,
        ]);

        // Cabang Sub Bidang 1.02.01
        $cabangSubBidang = [
            ['kode' => '1.02.01.01', 'nama' => 'Survei asal / tujuan'],
            ['kode' => '1.02.01.02', 'nama' => 'Peramalan permintaan'],
            ['kode' => '1.02.01.03', 'nama' => 'Permodelan'],
            ['kode' => '1.02.01.04', 'nama' => 'Kebijakan dan program investasi'],
        ];

        foreach ($cabangSubBidang as $cabang) {
            Kbli::create([
                'nama' => $cabang['nama'],
                'kode' => $cabang['kode'],
                'level' => 4,
                'parent_id' => $subBidang10201->id,
            ]);
        }

        // Sub Bidang 1.02.02
        Kbli::create([
            'nama' => 'Legislasi / Peraturan Bidang Transportasi',
            'kode' => '1.02.02',
            'level' => 3,
            'parent_id' => $bidang102->id,
        ]);

        // Sub Bidang 1.02.03 - Usaha jasa angkutan
        $subBidang10203 = Kbli::create([
            'nama' => 'Usaha jasa angkutan',
            'kode' => '1.02.03',
            'level' => 3,
            'parent_id' => $bidang102->id,
        ]);

        // Cabang Sub Bidang 1.02.03
        $cabangSubBidang10203 = [
            ['kode' => '1.02.03.01', 'nama' => 'Peraturan usaha jasa angkutan'],
            ['kode' => '1.02.03.02', 'nama' => 'Pengelolaan dan pengembangan organisasi usaha angkutan'],
            ['kode' => '1.02.03.03', 'nama' => 'Analisa keuangan, perhitungan harga pokok dan penetapan tarif'],
        ];

        foreach ($cabangSubBidang10203 as $cabang) {
            Kbli::create([
                'nama' => $cabang['nama'],
                'kode' => $cabang['kode'],
                'level' => 4,
                'parent_id' => $subBidang10203->id,
            ]);
        }

        // Sub Bidang 1.02.04
        Kbli::create([
            'nama' => 'Kelaikan terbang/ Aviasi',
            'kode' => '1.02.04',
            'level' => 3,
            'parent_id' => $bidang102->id,
        ]);
    }
}
