<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use App\Models\Kbli;
use App\Models\SettingTtdKota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class SertifikatController extends Controller
{
    /**
     * Halaman edit sertifikat (web view) sebelum download.
     */
    public function edit(Pendaftar $pendaftar)
    {
        $pendaftar->load(['jenisUsaha', 'kbli', 'kompetensis.kbli']);
        $kbliList = Kbli::orderBy('level')->orderBy('kode')->get(['id', 'kode', 'nama', 'level']);
        return view('master.sertifikat-edit', compact('pendaftar', 'kbliList'));
    }

    /**
     * Generate DOCX dari data form edit, langsung download.
     */
    public function generateAndDownload(Request $request, Pendaftar $pendaftar)
    {
        $data = $request->validate([
            'nomor_sertifikat'   => 'required|string|max:50',
            'nama_perusahaan'    => 'required|string|max:200',
            'bentuk_usaha'       => 'nullable|string|max:100',
            'npwp'               => 'nullable|string|max:30',
            'nib'                => 'nullable|string|max:30',
            'telepon'            => 'nullable|string|max:20',
            'nama_direktur'      => 'nullable|string|max:150',
            'tanggal_terbit'     => 'nullable|string|max:50',
            'tanggal_berlaku'    => 'nullable|string|max:50',
            'kompetensis'        => 'nullable|array|max:4',
            'kompetensis.*.kbli_kode'  => 'nullable|string',
            'kompetensis.*.kbli_nama'  => 'nullable|string',
            'kompetensis.*.kualifikasi'=> 'nullable|string',
            'kompetensis.*.jumlah_tenaga_ahli' => 'nullable|string',
            'kompetensis.*.jumlah_kontrak'     => 'nullable|string',
            'npwp_direktur'            => 'nullable|string',
            'nomor_ktab'               => 'nullable|string|max:50',
            'alamat'                   => 'nullable|string',
            'kabupaten_kota'           => 'nullable|string',
            'pmdn'                     => 'nullable|string',
            'akta_notaris'             => 'nullable|string',
            'akta_nomor'               => 'nullable|string',
            'akta_tanggal'             => 'nullable|string',
            'akta_perubahan_notaris'   => 'nullable|string',
            'akta_perubahan_nomor'     => 'nullable|string',
            'akta_perubahan_tanggal'   => 'nullable|string',
            'modal_statuta'            => 'nullable|string',
            'modal_dasar'              => 'nullable|string',
            'modal_ditempatkan'        => 'nullable|string',
            'modal_non_ekuitas'        => 'nullable|string',
            'kemampuan_keuangan'       => 'nullable|string',
            'surat_dukungan_bank'      => 'nullable|string',
            'nilai_proyek'             => 'nullable|string',
            'omset_tahunan'            => 'nullable|string',
            'pn_nomor_tanggal'         => 'nullable|string',
            'kehakiman_nomor_tanggal'  => 'nullable|string',
            'berita_negara_nomor'      => 'nullable|string',
            'berita_negara_tanggal'    => 'nullable|string',
            'pmdn_nomor_ijin'          => 'nullable|string',
            'pmdn_tanggal_ijin'        => 'nullable|string',
            'sup_nomor_ijin'           => 'nullable|string',
            'sup_tanggal_ijin'         => 'nullable|string',
            'siks_nomor_ijin'          => 'nullable|string',
            'siks_tanggal_ijin'        => 'nullable|string',
        ]);

        $docxPath = self::generateDocx($pendaftar, $data);

        if (!$docxPath) {
            return back()->with('error', 'Gagal generate sertifikat. Pastikan template tersedia.');
        }

        // Simpan path, nomor sertifikat, dan nomor ktab ke DB
        $pendaftar->update([
            'nomor_sertifikat' => $data['nomor_sertifikat'],
            'nomor_ktab'       => $data['nomor_ktab'] ?? null,
            'sertifikat_path'  => str_replace(Storage::disk('public')->path(''), '', $docxPath)
        ]);

        $fileName = 'SBU_' . preg_replace('/[^A-Za-z0-9\-]/', '_', $pendaftar->nomor_sertifikat ?? $pendaftar->kode) . '.docx';

        return response()->download($docxPath, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(false);
    }

    /**
     * Generate DOCX saat status berubah ke siap_diambil (otomatis).
     */
    public static function generate(Pendaftar $pendaftar): ?string
    {
        $pendaftar->loadMissing(['jenisUsaha', 'kbli', 'kompetensis.kbli']);

        $data = [
            'nomor_sertifikat'         => $pendaftar->nomor_sertifikat ?? '',
            'nomor_ktab'               => $pendaftar->nomor_ktab ?? '',
            'nama_perusahaan'          => $pendaftar->nama_perusahaan ?? '',
            'bentuk_usaha'             => $pendaftar->bentuk_usaha ?? '',
            'npwp'                     => $pendaftar->npwp ?? '',
            'nib'                      => $pendaftar->nib ?? '',
            'telepon'                  => $pendaftar->telepon ?? '',
            'nama_direktur'            => $pendaftar->nama_lengkap ?? '',
            'npwp_direktur'            => $pendaftar->npwp_direktur ?? '',
            'alamat'                   => $pendaftar->alamat ?? '',
            'kabupaten_kota'           => $pendaftar->kabupaten_kota ?? '',
            'pmdn'                     => $pendaftar->pmdn ?? '',
            'akta_notaris'             => $pendaftar->akta_notaris ?? '',
            'akta_nomor'               => $pendaftar->akta_nomor ?? '',
            'akta_tanggal'             => $pendaftar->akta_tanggal ?? '',
            'akta_perubahan_notaris'   => $pendaftar->akta_perubahan_notaris ?? '',
            'akta_perubahan_nomor'     => $pendaftar->akta_perubahan_nomor ?? '',
            'akta_perubahan_tanggal'   => $pendaftar->akta_perubahan_tanggal ?? '',
            'modal_statuta'            => $pendaftar->modal_statuta ?? '',
            'modal_dasar'              => $pendaftar->modal_dasar ?? '',
            'modal_ditempatkan'        => $pendaftar->modal_ditempatkan ?? '',
            'modal_non_ekuitas'        => $pendaftar->modal_non_ekuitas ?? '',
            'kemampuan_keuangan'       => $pendaftar->kemampuan_keuangan ?? '',
            'surat_dukungan_bank'      => $pendaftar->surat_dukungan_bank ?? '',
            'nilai_proyek'             => $pendaftar->nilai_proyek ?? '',
            'omset_tahunan'            => $pendaftar->omset_tahunan ?? '',
            'pn_nomor_tanggal'         => $pendaftar->pn_nomor_tanggal ?? '',
            'kehakiman_nomor_tanggal'  => $pendaftar->kehakiman_nomor_tanggal ?? '',
            'berita_negara_nomor'      => $pendaftar->berita_negara_nomor ?? '',
            'berita_negara_tanggal'    => $pendaftar->berita_negara_tanggal ?? '',
            'pmdn_nomor_ijin'          => $pendaftar->pmdn_nomor_ijin ?? '',
            'pmdn_tanggal_ijin'        => $pendaftar->pmdn_tanggal_ijin ?? '',
            'sup_nomor_ijin'           => $pendaftar->sup_nomor_ijin ?? '',
            'sup_tanggal_ijin'         => $pendaftar->sup_tanggal_ijin ?? '',
            'siks_nomor_ijin'          => $pendaftar->siks_nomor_ijin ?? '',
            'siks_tanggal_ijin'        => $pendaftar->siks_tanggal_ijin ?? '',
            'tanggal_terbit'           => now()->locale('id')->isoFormat('D MMMM YYYY'),
            'tanggal_berlaku'          => now()->addYears(3)->locale('id')->isoFormat('D MMMM YYYY'),
            'kompetensis'      => $pendaftar->kompetensis->map(function ($k) {
                return [
                    'kbli_kode'          => $k->kbli?->kode ?? '',
                    'kbli_nama'          => $k->kbli?->nama ?? '',
                    'kualifikasi'        => $k->kualifikasi ?? '',
                    'jumlah_tenaga_ahli' => $k->jumlah_tenaga_ahli ?? '',
                    'jumlah_kontrak'     => $k->jumlah_kontrak ?? '',
                ];
            })->toArray(),
        ];

        // Fallback ke kbli utama jika belum ada kompetensis
        if (empty($data['kompetensis']) && $pendaftar->kbli) {
            $data['kompetensis'][] = [
                'kbli_kode'          => $pendaftar->kbli->kode ?? '',
                'kbli_nama'          => $pendaftar->kbli->nama ?? '',
                'kualifikasi'        => $pendaftar->jenisUsaha?->nama ?? '',
                'jumlah_tenaga_ahli' => '',
                'jumlah_kontrak'     => '',
            ];
        }

        $fullPath = self::generateDocx($pendaftar, $data);
        if (!$fullPath) return null;

        // Return path relatif ke storage/public
        return 'sertifikat/' . $pendaftar->id . '/SBU_' . preg_replace('/[^A-Za-z0-9\-]/', '_', $pendaftar->kode) . '.docx';
    }

    /**
     * Core: generate DOCX dan return full path ke file.
     */
    private static function generateDocx(Pendaftar $pendaftar, array $data): ?string
    {
        $templatePath = storage_path('app/template/SERTIFIKAT_BADAN_USAHA.docx');

        if (!file_exists($templatePath)) {
            logger()->error('Template sertifikat tidak ditemukan: ' . $templatePath);
            return null;
        }

        $outputDir  = Storage::disk('public')->path('sertifikat/' . $pendaftar->id);
        if (!is_dir($outputDir)) mkdir($outputDir, 0755, true);

        $outputName = 'SBU_' . preg_replace('/[^A-Za-z0-9\-]/', '_', $pendaftar->kode) . '.docx';
        $outputPath = $outputDir . '/' . $outputName;

        copy($templatePath, $outputPath);

        $zip = new ZipArchive();
        if ($zip->open($outputPath) !== true) {
            logger()->error('Gagal membuka DOCX: ' . $outputPath);
            return null;
        }

        $xml = $zip->getFromName('word/document.xml');
        if ($xml === false) { $zip->close(); return null; }

        // Inject signature relationship and file
        $rels = $zip->getFromName('word/_rels/document.xml.rels');
        if ($rels !== false) {
            $rels = self::addImageRel($rels, 'rIdTtdHerry', 'ttd_herry.png');
            $rels = self::addImageRel($rels, 'rIdTtdHassan', 'ttd_hassan.png');
            $zip->addFromString('word/_rels/document.xml.rels', $rels);
        }

        $signatureFile = base_path('ttd and cap herry.png');
        if (file_exists($signatureFile)) {
            $zip->addFile($signatureFile, 'word/media/ttd_herry.png');
        }

        $signatureFileHassan = base_path('ttd dan cap hassan.png');
        if (file_exists($signatureFileHassan)) {
            $zip->addFile($signatureFileHassan, 'word/media/ttd_hassan.png');
        }

        $nomorSertifikat = $data['nomor_sertifikat'] ?? '';
        $namaPerusahaan  = $data['nama_perusahaan']  ?? '';
        $npwp            = $data['npwp']             ?? '';
        $nib             = $data['nib']              ?? '';
        $telepon         = $data['telepon']          ?? '';
        $namaDirektur    = $data['nama_direktur']    ?? '';
        $tanggalTerbit   = $data['tanggal_terbit']   ?? now()->locale('id')->isoFormat('D MMMM YYYY');
        $tanggalBerlaku  = $data['tanggal_berlaku']  ?? now()->addYears(3)->locale('id')->isoFormat('D MMMM YYYY');
        $kompetensis     = array_slice($data['kompetensis'] ?? [], 0, 4);
        // Inject alamat & kabupaten ke T1
        $alamat          = $data['alamat']           ?? '';
        $kabupatenKota   = $data['kabupaten_kota']   ?? '';

        // === Inject data ke cells kosong ===

        // T1 - Data Perusahaan
        $xml = self::injectToCell($xml, '4E8C0471', $namaPerusahaan);   // Nama Perusahaan
        $xml = self::injectToCell($xml, '0CC6AF27', $alamat);           // Alamat
        $xml = self::injectToCell($xml, '77593CEF', $kabupatenKota);    // Kabupaten/Kota
        $xml = self::injectToCell($xml, '5A89E741', $telepon);          // Telepon
        $xml = self::injectToCell($xml, '433B1313', $namaDirektur);     // Direktur Utama
        $xml = self::injectToCell($xml, '7E276698', '');                // Penanggung Jawab (kosong)

        // T4 - Nama Perusahaan halaman 2
        $xml = self::injectToCell($xml, '2EDD48C8', $namaPerusahaan);

        // T5 - Nomor Sertifikat halaman 2
        $xml = self::injectToCell($xml, '41060691', $nomorSertifikat);
        $xml = self::injectTopSertifikat($xml, $nomorSertifikat);
        // Nomor KTAB
        $xml = self::injectToCell($xml, '12301ADF', $data['nomor_ktab'] ?? '');
        $xml = self::injectTopKtab($xml, $data['nomor_ktab'] ?? '');

        // T6 - Data Legalitas
        $xml = self::forceInjectToCell($xml, '4BCC8666', $npwp);
        $xml = self::forceInjectToCell($xml, '75CB93C8', $data['npwp_direktur'] ?? '');

        // Akta Pendirian
        $xml = self::forceInjectToCell($xml, '0392690E', $data['akta_notaris'] ?? '');
        $xml = self::forceInjectToCell($xml, '707919C2', $data['akta_nomor'] ?? '');
        $xml = self::forceInjectToCell($xml, '59C3E6D2', $data['akta_tanggal'] ?? '');

        // Akta Perubahan
        $xml = self::forceInjectToCell($xml, '66860DE0', $data['akta_perubahan_notaris'] ?? '');
        $xml = self::forceInjectToCell($xml, '25C4CD00', $data['akta_perubahan_nomor'] ?? '');
        $xml = self::forceInjectToCell($xml, '45DAEDCE', $data['akta_perubahan_tanggal'] ?? '');

        // Pendaftaran di Pengadilan Negeri
        $xml = self::forceInjectToCell($xml, '7F6BAC11', $data['pn_nomor_tanggal'] ?? '');

        // Pengesahan Menteri Kehakiman
        $xml = self::forceInjectToCell($xml, '3C34A3FA', $data['kehakiman_nomor_tanggal'] ?? '');

        // Pengumuman Berita Negara
        $xml = self::forceInjectToCell($xml, '075BCE29', $data['berita_negara_nomor'] ?? '');
        $xml = self::forceInjectToCell($xml, '2868E2A6', $data['berita_negara_tanggal'] ?? '');

        // PMDN/PMA
        $xml = self::forceInjectToCell($xml, '0BADC37F', $data['pmdn'] ?? '');
        $xml = self::forceInjectToCell($xml, '2330077B', $data['pmdn_nomor_ijin'] ?? '');
        $xml = self::forceInjectToCell($xml, '0B693892', $data['pmdn_tanggal_ijin'] ?? '');

        // Surat Usaha Perdagangan (NIB)
        $xml = self::forceInjectToCell($xml, '7B7D47E8', ''); // Judul/Semacam Header (Kosongkan)
        $xml = self::forceInjectToCell($xml, '4E974FA3', $data['sup_nomor_ijin'] ?? '');
        $xml = self::forceInjectToCell($xml, '6748A03A', $data['sup_tanggal_ijin'] ?? '');

        // Surat Ijin Khusus Sektoral
        $xml = self::forceInjectToCell($xml, '029544F5', $data['siks_nomor_ijin'] ?? '');
        $xml = self::forceInjectToCell($xml, '59A1D909', $data['siks_tanggal_ijin'] ?? '');

        // C. Kemampuan Permodalan
        $xml = self::forceInjectToCell($xml, '2144F289', ''); // Judul/Semacam Header (Kosongkan)
        $xml = self::forceInjectToCell($xml, '01BE26B3', $data['modal_dasar'] ?? '', true);
        $xml = self::forceInjectToCell($xml, '47A9AE33', $data['modal_ditempatkan'] ?? '', true);
        $xml = self::forceInjectToCell($xml, '1EC7F5E3', $data['modal_non_ekuitas'] ?? '', true);
        $xml = self::forceInjectToCell($xml, '17B48C16', $data['kemampuan_keuangan'] ?? '', true);
        $xml = self::forceInjectToCell($xml, '6ADA89E3', $data['surat_dukungan_bank'] ?? '', true);

        // D. Referensi Proyek
        $xml = self::forceInjectToCell($xml, '473C582A', $data['nilai_proyek'] ?? '', true);
        $xml = self::forceInjectToCell($xml, '079048EE', $data['omset_tahunan'] ?? '', true);

        // T0 - Header Nomor Sertifikat (tambah setelah ":")
        // No. Registrasi otomatis
        $xml = self::appendToCell($xml, '6D128F43', ' ' . $pendaftar->kode);

        // T2 - Kompetensi (baris R1-R4)
        $kompetensiParaIds = [
            1 => ['693F096E', '4A4D094A', '086A4815', '705C0C31', '164CA758'],
            2 => ['333854C6', '4A4C6922', '706A1DA2', '31FFB95A', '3A7681F2'],
            3 => ['41D24529', '5F43E365', '4A77892F', '66D6B4B3', '55DF350E'],
            4 => ['2B19B675', '50AB51DF', '5770BD3D', '1B18B636', '1E13026C'],
        ];

        foreach ($kompetensis as $i => $k) {
            $row = $i + 1;
            if (!isset($kompetensiParaIds[$row])) break;
            $ids = $kompetensiParaIds[$row];
            $xml = self::injectToCell($xml, $ids[0], $k['kbli_kode'] ?? '');
            $xml = self::injectToCell($xml, $ids[1], $k['kbli_nama'] ?? '');
            $xml = self::injectToCell($xml, $ids[2], $k['kualifikasi'] ?? '');
            $xml = self::injectToCell($xml, $ids[3], $k['jumlah_tenaga_ahli'] ?? '');
            $xml = self::injectToCell($xml, $ids[4], $k['jumlah_kontrak'] ?? '');
        }

        // T8 - Tanggal ditetapkan
        $xml = str_replace(
            '<w:t>Ditetapkan di</w:t>',
            '<w:t xml:space="preserve">Ditetapkan di Semarang</w:t>',
            $xml
        );
        $xml = str_replace(
            '<w:t>Pada Tanggal :</w:t>',
            '<w:t xml:space="preserve">Pada Tanggal : ' . htmlspecialchars($tanggalTerbit, ENT_XML1) . '</w:t>',
            $xml
        );

        // Hapus teks Ttd Cap dan Nama Ketua Kadin di bagian bawah
        $xml = self::clearParagraph($xml, '5575D844');

        // Inject signature image into paragraph 2BF59D4F (above Harry Nuryanto Soediro)
        $xml = self::injectImageToCell($xml, '2BF59D4F', 'rIdTtdHerry', 1400000, 1120000, 416000, -800000);

        // Inject signature image into paragraph 57223641 (above Prof. Dr. Hasan)
        $xml = self::injectImageToCell($xml, '57223641', 'rIdTtdHassan', 1200000, 960000, 516000, -550000);

        $zip->addFromString('word/document.xml', $xml);
        $zip->close();

        return $outputPath;
    }

    // =========================================================================
    // Helper methods
    // =========================================================================

    private static function clearParagraph(string $xml, string $paraId): string
    {
        return preg_replace_callback(
            '/(<w:p\s[^>]*w14:paraId="' . preg_quote($paraId, '/') . '"[^>]*>)(.*?)(<\/w:p>)/s',
            function ($m) {
                $inner = preg_replace('/<w:r\b[^>]*>.*?<\/w:r>/s', '', $m[2]);
                return $m[1] . $inner . $m[3];
            },
            $xml
        );
    }

    private static function forceInjectToCell(string $xml, string $paraId, string $value, bool $withColon = false): string
    {
        // Append nilai setelah konten existing (misal setelah ":")
        $v   = htmlspecialchars($value ?? '', ENT_XML1, 'UTF-8');
        $colonPrefix = $withColon && $value !== '' ? ' : ' : ' ';
        $run = '<w:r><w:rPr><w:rFonts w:ascii="Arial Narrow" w:hAnsi="Arial Narrow"/><w:sz w:val="18"/><w:szCs w:val="18"/></w:rPr><w:t xml:space="preserve">' . $colonPrefix . $v . '</w:t></w:r>';
        return preg_replace_callback(
            '/(<w:p\s[^>]*w14:paraId="' . preg_quote($paraId, '/') . '"[^>]*>)(.*?)(<\/w:p>)/s',
            function ($m) use ($run) {
                // Hapus run inject sebelumnya jika ada (run dengan Arial Narrow sz 18 yang kita tambahkan)
                $inner = preg_replace('/<w:r><w:rPr><w:rFonts w:ascii="Arial Narrow"[^<]*<\/w:rPr><w:t[^>]*>.*?<\/w:t><\/w:r>/s', '', $m[2]);
                return $m[1] . $inner . $run . $m[3];
            },
            $xml
        );
    }

    private static function injectToCell(string $xml, string $paraId, string $value): string
    {
        if ($value === '') return $xml;
        $v   = htmlspecialchars($value, ENT_XML1, 'UTF-8');
        $run = '<w:r><w:rPr><w:sz w:val="18"/><w:szCs w:val="18"/></w:rPr><w:t xml:space="preserve">' . $v . '</w:t></w:r>';
        return preg_replace_callback(
            '/(<w:p\s[^>]*w14:paraId="' . preg_quote($paraId, '/') . '"[^>]*>)(.*?)(<\/w:p>)/s',
            function ($m) use ($run) {
                if (strpos($m[2], '<w:r>') === false && strpos($m[2], '<w:r ') === false) {
                    return $m[1] . $m[2] . $run . $m[3];
                }
                return $m[0];
            },
            $xml
        );
    }

    private static function appendToCell(string $xml, string $paraId, string $value): string
    {
        if (!$value) return $xml;
        $v   = htmlspecialchars($value, ENT_XML1, 'UTF-8');
        $run = '<w:r><w:rPr><w:sz w:val="18"/><w:szCs w:val="18"/></w:rPr><w:t xml:space="preserve">' . $v . '</w:t></w:r>';
        return preg_replace(
            '/(<w:p\s[^>]*w14:paraId="' . preg_quote($paraId, '/') . '"[^>]*>)(.*?)(<\/w:p>)/s',
            '$1$2' . $run . '$3',
            $xml
        );
    }

    private static function injectAfterLabelInRow(string $xml, string $label, string $value): string
    {
        if ($value === null || $value === '') return $xml;
        $v = htmlspecialchars($value, ENT_XML1, 'UTF-8');
        return preg_replace_callback(
            '/(<w:tr\b[^>]*>)(.*?)(<\/w:tr>)/s',
            function ($m) use ($label, $v) {
                if (strpos($m[2], $label) === false) return $m[0];
                $cellCount = 0;
                $result = preg_replace_callback(
                    '/(<w:tc\b[^>]*>)(.*?)(<\/w:tc>)/s',
                    function ($c) use (&$cellCount, $v) {
                        $cellCount++;
                        if ($cellCount === 2) {
                            // Hapus semua run existing dari sel ini
                            $inner = preg_replace('/<w:r(?:\s[^>]*)?>.*?<\/w:r>/s', '', $c[2]);
                            // Inject run baru di paragraf pertama
                            $run = '<w:r><w:rPr><w:sz w:val="18"/><w:szCs w:val="18"/></w:rPr>'
                                 . '<w:t xml:space="preserve"> ' . $v . '</w:t></w:r>';
                            $inner = preg_replace('/<\/w:p>/', $run . '</w:p>', $inner, 1);
                            return $c[1] . $inner . $c[3];
                        }
                        return $c[0];
                    },
                    $m[1] . $m[2] . $m[3]
                );
                return $result;
            },
            $xml
        );
    }

        /**
     * Tambah relationship gambar ke rels XML.
     */
    private static function addImageRel(string $rels, string $rId, string $filename): string
    {
        $mimeMap = ['png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $newRel = '<Relationship Id="' . $rId . '" '
            . 'Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" '
            . 'Target="media/' . $filename . '"/>';
        return str_replace('</Relationships>', $newRel . '</Relationships>', $rels);
    }

    /**
     * Inject gambar ke dalam paragraph dengan paraId tertentu.
     * cx/cy dalam EMU (English Metric Units): 1cm = 360000 EMU
     */
    private static function injectImageToCell(string $xml, string $paraId, string $rId, int $cx = 1800000, int $cy = 900000, int $offsetX = 416000, int $offsetY = -800000): string
    {
        static $drawingId = 100;
        $drawingId++;

        $drawing = '<w:r><w:rPr/><w:drawing>'
            . '<wp:anchor distT="0" distB="0" distL="0" distR="0" simplePos="0" relativeHeight="251658240" behindDoc="0" locked="0" layoutInCell="1" allowOverlap="1">'
            . '<wp:simplePos x="0" y="0"/>'
            . '<wp:positionH relativeFrom="column"><wp:posOffset>' . $offsetX . '</wp:posOffset></wp:positionH>'
            . '<wp:positionV relativeFrom="paragraph"><wp:posOffset>' . $offsetY . '</wp:posOffset></wp:positionV>'
            . '<wp:extent cx="' . $cx . '" cy="' . $cy . '"/>'
            . '<wp:effectExtent l="0" t="0" r="0" b="0"/>'
            . '<wp:wrapNone/>'
            . '<wp:docPr id="' . $drawingId . '" name="TTD_' . $drawingId . '"/>'
            . '<wp:cNvGraphicFramePr><a:graphicFrameLocks xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" noChangeAspect="1"/></wp:cNvGraphicFramePr>'
            . '<a:graphic xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main">'
            . '<a:graphicData uri="http://schemas.openxmlformats.org/drawingml/2006/picture">'
            . '<pic:pic xmlns:pic="http://schemas.openxmlformats.org/drawingml/2006/picture">'
            . '<pic:nvPicPr><pic:cNvPr id="' . $drawingId . '" name="TTD_' . $drawingId . '"/><pic:cNvPicPr/></pic:nvPicPr>'
            . '<pic:blipFill>'
            . '<a:blip r:embed="' . $rId . '" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"/>'
            . '<a:stretch><a:fillRect/></a:stretch>'
            . '</pic:blipFill>'
            . '<pic:spPr>'
            . '<a:xfrm><a:off x="0" y="0"/><a:ext cx="' . $cx . '" cy="' . $cy . '"/></a:xfrm>'
            . '<a:prstGeom prst="rect"><a:avLst/></a:prstGeom>'
            . '</pic:spPr>'
            . '</pic:pic></a:graphicData></a:graphic>'
            . '</wp:anchor></w:drawing></w:r>';

        return preg_replace_callback(
            '/(<w:p\s[^>]*w14:paraId="' . preg_quote($paraId, '/') . '"[^>]*>)(.*?)(<\/w:p>)/s',
            function ($m) use ($drawing) {
                return $m[1] . $m[2] . $drawing . $m[3];
            },
            $xml
        );
    }

    private static function injectTopSertifikat(string $xml, string $value): string
    {
        if ($value === '') return $xml;
        $v = htmlspecialchars($value, ENT_XML1, 'UTF-8');
        $run = '<w:r><w:rPr><w:sz w:val="18"/><w:szCs w:val="18"/></w:rPr>'
             . '<w:t xml:space="preserve"> ' . $v . '</w:t></w:r>';
        return preg_replace_callback(
            '/(<w:p\s[^>]*w14:paraId="2B573086"[^>]*>)(.*?)(<\/w:p>)/s',
            function ($m) use ($run) {
                $inner = preg_replace('/<w:r><w:rPr><w:sz w:val="(?:18|22|36)"[^>]*>.*?<\/w:r>/s', '', $m[2]);
                return $m[1] . $inner . $run . $m[3];
            },
            $xml
        );
    }
 
    private static function injectTopKtab(string $xml, string $value): string
    {
        if ($value === '') return $xml;
        $v = htmlspecialchars($value, ENT_XML1, 'UTF-8');
        $run = '<w:r><w:rPr><w:sz w:val="18"/><w:szCs w:val="18"/></w:rPr>'
             . '<w:t xml:space="preserve"> ' . $v . '</w:t></w:r>';
        return preg_replace_callback(
            '/(<w:p\s[^>]*w14:paraId="4AED444B"[^>]*>)(.*?)(<\/w:p>)/s',
            function ($m) use ($run) {
                $inner = preg_replace('/<w:r><w:rPr><w:sz w:val="(?:18|22|36)"[^>]*>.*?<\/w:r>/s', '', $m[2]);
                return $m[1] . $inner . $run . $m[3];
            },
            $xml
        );
    }

    /**
     * Generate DOCX langsung dari data DB dan download (tanpa halaman edit).
     */
    public function generateDownload(Pendaftar $pendaftar)
    {
        $pendaftar->loadMissing(['jenisUsaha', 'kbli', 'kompetensis.kbli']);

        $data = [
            'nomor_sertifikat'         => $pendaftar->nomor_sertifikat ?? '',
            'nomor_ktab'               => $pendaftar->nomor_ktab ?? '',
            'nama_perusahaan'          => $pendaftar->nama_perusahaan ?? '',
            'bentuk_usaha'             => $pendaftar->bentuk_usaha ?? '',
            'npwp'                     => $pendaftar->npwp ?? '',
            'nib'                      => $pendaftar->nib ?? '',
            'telepon'                  => $pendaftar->telepon ?? '',
            'nama_direktur'            => $pendaftar->nama_lengkap ?? '',
            'npwp_direktur'            => $pendaftar->npwp_direktur ?? '',
            'alamat'                   => $pendaftar->alamat ?? '',
            'kabupaten_kota'           => $pendaftar->kabupaten_kota ?? '',
            'pmdn'                     => $pendaftar->pmdn ?? '',
            'akta_notaris'             => $pendaftar->akta_notaris ?? '',
            'akta_nomor'               => $pendaftar->akta_nomor ?? '',
            'akta_tanggal'             => $pendaftar->akta_tanggal ?? '',
            'akta_perubahan_notaris'   => $pendaftar->akta_perubahan_notaris ?? '',
            'akta_perubahan_nomor'     => $pendaftar->akta_perubahan_nomor ?? '',
            'akta_perubahan_tanggal'   => $pendaftar->akta_perubahan_tanggal ?? '',
            'pn_nomor_tanggal'         => $pendaftar->pn_nomor_tanggal ?? '',
            'kehakiman_nomor_tanggal'  => $pendaftar->kehakiman_nomor_tanggal ?? '',
            'berita_negara_nomor'      => $pendaftar->berita_negara_nomor ?? '',
            'berita_negara_tanggal'    => $pendaftar->berita_negara_tanggal ?? '',
            'pmdn_nomor_ijin'          => $pendaftar->pmdn_nomor_ijin ?? '',
            'pmdn_tanggal_ijin'        => $pendaftar->pmdn_tanggal_ijin ?? '',
            'sup_nomor_ijin'           => $pendaftar->sup_nomor_ijin ?? '',
            'sup_tanggal_ijin'         => $pendaftar->sup_tanggal_ijin ?? '',
            'siks_nomor_ijin'          => $pendaftar->siks_nomor_ijin ?? '',
            'siks_tanggal_ijin'        => $pendaftar->siks_tanggal_ijin ?? '',
            'modal_statuta'            => $pendaftar->modal_statuta ?? '',
            'modal_dasar'              => $pendaftar->modal_dasar ?? '',
            'modal_ditempatkan'        => $pendaftar->modal_ditempatkan ?? '',
            'modal_non_ekuitas'        => $pendaftar->modal_non_ekuitas ?? '',
            'kemampuan_keuangan'       => $pendaftar->kemampuan_keuangan ?? '',
            'surat_dukungan_bank'      => $pendaftar->surat_dukungan_bank ?? '',
            'nilai_proyek'             => $pendaftar->nilai_proyek ?? '',
            'omset_tahunan'            => $pendaftar->omset_tahunan ?? '',
            'tanggal_terbit'           => now()->locale('id')->isoFormat('D MMMM YYYY'),
            'tanggal_berlaku'          => now()->addYears(3)->locale('id')->isoFormat('D MMMM YYYY'),
            'kompetensis'              => $pendaftar->kompetensis->map(fn($k) => [
                'kbli_kode'          => $k->kbli?->kode ?? '',
                'kbli_nama'          => $k->kbli?->nama ?? '',
                'kualifikasi'        => $k->kualifikasi ?? '',
                'jumlah_tenaga_ahli' => $k->jumlah_tenaga_ahli ?? '',
                'jumlah_kontrak'     => $k->jumlah_kontrak ?? '',
            ])->toArray(),
        ];

        if (empty($data['kompetensis']) && $pendaftar->kbli) {
            $data['kompetensis'][] = [
                'kbli_kode'  => $pendaftar->kbli->kode ?? '',
                'kbli_nama'  => $pendaftar->kbli->nama ?? '',
                'kualifikasi'=> $pendaftar->jenisUsaha?->nama ?? '',
                'jumlah_tenaga_ahli' => '',
                'jumlah_kontrak'     => '',
            ];
        }

        $docxPath = self::generateDocx($pendaftar, $data);

        if (!$docxPath) {
            return back()->with('error', 'Gagal generate sertifikat. Pastikan template tersedia.');
        }

        $pendaftar->update(['sertifikat_path' => 'sertifikat/' . $pendaftar->id . '/' . basename($docxPath)]);

        $fileName = 'SBU_' . preg_replace('/[^A-Za-z0-9\-]/', '_', $pendaftar->nomor_sertifikat ?? $pendaftar->kode) . '.docx';

        return response()->download($docxPath, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(false);
    }

    /**
     * Upload PDF sertifikat dari admin.
     */
    public function uploadPdf(Request $request, Pendaftar $pendaftar)
    {
        $request->validate([
            'sertifikat_pdf' => 'required|file|mimes:pdf|max:10240',
        ]);

        // Hapus file lama jika ada
        if ($pendaftar->sertifikat_pdf_path) {
            Storage::disk('public')->delete($pendaftar->sertifikat_pdf_path);
        }

        $path = $request->file('sertifikat_pdf')->storeAs(
            'sertifikat/' . $pendaftar->id,
            'SBU_' . preg_replace('/[^A-Za-z0-9\-]/', '_', $pendaftar->kode) . '.pdf',
            'public'
        );

        $pendaftar->update(['sertifikat_pdf_path' => $path]);

        return redirect()->route('master.pendaftar.index')
            ->with('success', "PDF sertifikat {$pendaftar->nama_perusahaan} berhasil diupload.");
    }

    /**
     * Download sertifikat yang sudah digenerate.
     */
    public function download(Pendaftar $pendaftar)
    {
        if (!$pendaftar->sertifikat_path || !Storage::disk('public')->exists($pendaftar->sertifikat_path)) {
            abort(404, 'File sertifikat tidak ditemukan.');
        }
        $filePath = Storage::disk('public')->path($pendaftar->sertifikat_path);
        $fileName = 'SBU_' . preg_replace('/[^A-Za-z0-9]/', '_', $pendaftar->nama_perusahaan) . '.docx';
        return response()->download($filePath, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ]);
    }
}