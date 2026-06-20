<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pendaftar;
use Illuminate\Http\Request;

class ValidationController extends Controller
{
    /**
     * POST /api/validate/nomor-sertifikat
     * Cek apakah nomor sertifikat sudah digunakan
     */
    public function checkNomorSertifikat(Request $request)
    {
        $request->validate([
            'nomor_sertifikat' => 'required|string|max:10',
            'pendaftar_id' => 'nullable|integer',
        ]);

        $query = Pendaftar::where('nomor_sertifikat', $request->nomor_sertifikat);

        // Exclude current pendaftar if editing
        if ($request->pendaftar_id) {
            $query->where('id', '!=', $request->pendaftar_id);
        }

        $exists = $query->exists();

        return response()->json([
            'success' => true,
            'exists' => $exists,
            'message' => $exists ? 'Nomor sertifikat sudah digunakan' : 'Nomor sertifikat tersedia',
        ]);
    }

    /**
     * POST /api/validate/cek-sertifikat
     * Cek apakah nomor sertifikat sudah dicetak (public endpoint)
     */
    public function cekSertifikat(Request $request)
    {
        $request->validate([
            'nomor_sertifikat' => 'required|string|max:10',
        ]);

        $pendaftar = Pendaftar::where('nomor_sertifikat', $request->nomor_sertifikat)->first();

        if (!$pendaftar) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor sertifikat tidak ditemukan.',
                'data' => null,
            ], 404);
        }

        // Cek apakah sertifikat sudah dicetak (status proses_cetak atau siap_diambil)
        $sudahDicetak = in_array($pendaftar->status, ['proses_cetak', 'siap_diambil']);

        return response()->json([
            'success' => true,
            'message' => $sudahDicetak ? 'Sertifikat sudah dicetak' : 'Sertifikat belum dicetak',
            'data' => [
                'nomor_sertifikat' => $pendaftar->nomor_sertifikat,
                'nama_perusahaan' => $pendaftar->nama_perusahaan,
                'bentuk_usaha' => $pendaftar->bentuk_usaha,
                'jenis_usaha' => $pendaftar->jenisUsaha?->nama,
                'nama_lengkap' => $pendaftar->nama_lengkap,
                'status' => $pendaftar->status,
                'status_label' => $pendaftar->status_label,
                'sudah_dicetak' => $sudahDicetak,
                'siap_diambil' => $pendaftar->status === 'siap_diambil',
            ],
        ]);
    }
}
