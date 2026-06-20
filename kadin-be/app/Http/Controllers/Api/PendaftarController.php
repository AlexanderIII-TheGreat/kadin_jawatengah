<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pendaftar;
use App\Models\PendaftarFile;
use App\Models\PendaftarKompetensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class PendaftarController extends Controller
{
    /**
     * GET /api/pendaftar
     * List pendaftar (opsional filter status, search).
     */
    public function index(Request $request)
    {
        $query = Pendaftar::with('jenisUsaha', 'kbli', 'files')->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($qb) use ($q) {
                $qb->where('nama_perusahaan', 'like', "%{$q}%")
                    ->orWhere('kode', 'like', "%{$q}%")
                    ->orWhere('nama_lengkap', 'like', "%{$q}%");
            });
        }

        $pendaftars = $query->paginate(15);

        // Reload with kompetensis
        $pendaftar->load('jenisUsaha', 'kbli', 'files', 'kompetensis');

        return response()->json([
            'success' => true,
            'data' => $pendaftars,
        ]);
    }

    /**
     * GET /api/pendaftar/{id}
     */
    public function show($id)
    {
        // Cari berdasarkan ID atau Kode
        $pendaftar = Pendaftar::with('jenisUsaha', 'kbli', 'files')
            ->where('id', $id)
            ->orWhere('kode', $id)
            ->firstOrFail();

        // Reload with kompetensis
        $pendaftar->load('jenisUsaha', 'kbli', 'files', 'kompetensis');

        return response()->json([
            'success' => true,
            'data' => $pendaftar,
        ]);
    }

    /**
     * POST /api/pendaftar
     * Register pendaftar baru + upload files
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'bentuk_usaha' => 'required|string|max:100',
            'jenis_usaha' => 'required|string|max:150',
            'kbli_id' => 'nullable|exists:kbli,id',
            'nama_perusahaan' => 'required|string|max:200',
            'npwp' => 'nullable|string|max:30',
            'nib' => 'nullable|string|max:30',
            'nama_lengkap' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'telepon' => 'required|string|max:20',
            'password' => 'required|string|min:8',
            'jumlah_karyawan' => 'required|string|max:50',
            'files.*' => 'nullable|max:10240',
            'npwp_direktur'           => 'nullable|string|max:20',
            'alamat'                  => 'nullable|string',
            'kabupaten_kota'          => 'nullable|string|max:100',
            'pmdn'                    => 'nullable|string|max:10',
            'akta_notaris'            => 'nullable|string|max:150',
            'akta_nomor'              => 'nullable|string|max:50',
            'akta_tanggal'            => 'nullable|string|max:30',
            'akta_perubahan_notaris'  => 'nullable|string|max:150',
            'akta_perubahan_nomor'    => 'nullable|string|max:50',
            'akta_perubahan_tanggal'  => 'nullable|string|max:30',
            'modal_statuta'           => 'nullable|string|max:50',
            'modal_dasar'             => 'nullable|string|max:50',
            'modal_ditempatkan'       => 'nullable|string|max:50',
            'modal_non_ekuitas'       => 'nullable|string|max:50',
            'kemampuan_keuangan'      => 'nullable|string|max:50',
            'surat_dukungan_bank'     => 'nullable|string|max:100',
            'nilai_proyek'            => 'nullable|string|max:50',
            'omset_tahunan'           => 'nullable|string|max:50',
            'pn_nomor_tanggal'         => 'nullable|string|max:100',
            'kehakiman_nomor_tanggal'  => 'nullable|string|max:100',
            'berita_negara_nomor'      => 'nullable|string|max:100',
            'berita_negara_tanggal'    => 'nullable|string|max:50',
            'pmdn_nomor_ijin'          => 'nullable|string|max:100',
            'pmdn_tanggal_ijin'        => 'nullable|string|max:50',
            'sup_nomor_ijin'           => 'nullable|string|max:100',
            'sup_tanggal_ijin'         => 'nullable|string|max:50',
            'siks_nomor_ijin'          => 'nullable|string|max:100',
            'siks_tanggal_ijin'        => 'nullable|string|max:50',
            'nomor_ktab'               => 'nullable|string|max:50',
        ]);

        // Extract kompetensis from request (array of objects)
        $kompetensisData = [];
        if ($request->has('kompetensis')) {
            $raw = $request->input('kompetensis');
            if (is_string($raw)) {
                $kompetensisData = json_decode($raw, true) ?? [];
            } elseif (is_array($raw)) {
                $kompetensisData = $raw;
            }
        }

        $validated['status'] = 'menunggu_verifikasi';

        // Handle auto-create or find Jenis Usaha based on string from Next.js
        if (!empty($validated['jenis_usaha'])) {
            $ju = \App\Models\JenisUsaha::firstOrCreate(['nama' => $validated['jenis_usaha']]);
            $validated['jenis_usaha_id'] = $ju->id;
            unset($validated['jenis_usaha']);
        }

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $pendaftar = Pendaftar::create($validated);

        // Simpan kompetensi
        if (!empty($kompetensisData)) {
            foreach ($kompetensisData as $i => $k) {
                if (empty($k['kbli_id'])) continue;
                PendaftarKompetensi::create([
                    'pendaftar_id'      => $pendaftar->id,
                    'kbli_id'           => $k['kbli_id'],
                    'kualifikasi'       => $k['kualifikasi'] ?? null,
                    'jumlah_tenaga_ahli'=> $k['jumlah_tenaga_ahli'] ?? null,
                    'jumlah_kontrak'    => $k['jumlah_kontrak'] ?? null,
                    'urutan'            => $i + 1,
                ]);
            }
        } elseif (!empty($validated['kbli_id'])) {
            // Fallback: jika tidak ada kompetensis array, gunakan kbli_id tunggal
            PendaftarKompetensi::create([
                'pendaftar_id' => $pendaftar->id,
                'kbli_id'      => $validated['kbli_id'],
                'urutan'       => 1,
            ]);
        }

        // Handle file uploads if any
        if ($request->hasFile('files')) {
            $labels = $request->input('file_labels', []);
            foreach ($request->file('files') as $i => $file) {
                if (!$file || !$file->isValid())
                    continue;

                $label = trim($labels[$i] ?? '') ?: 'Dokumen ' . (is_numeric($i) ? ($i + 1) : ucfirst(str_replace('_', ' ', $i)));
                $path = $file->store('pendaftar-files/' . $pendaftar->id, 'public');

                PendaftarFile::create([
                    'pendaftar_id' => $pendaftar->id,
                    'label' => $label,
                    'original_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'mime_type' => $file->getMimeType(),
                    'size' => $file->getSize(),
                    'uploaded_by' => 'Sistem API',
                ]);
            }
        }

        // Return new loaded relationships
        // Reload with kompetensis
        $pendaftar->load('jenisUsaha', 'kbli', 'files', 'kompetensis');

        return response()->json([
            'success' => true,
            'message' => 'Pendaftaran berhasil dikirim. Menunggu verifikasi.',
            'data' => $pendaftar->load('files'),
        ], 201);
    }

    public function updateStatus(Request $request, Pendaftar $pendaftar)
    {
        $rules = [
            'status' => 'required|in:menunggu_verifikasi,menunggu_pembayaran,proses_cetak,siap_diambil',
        ];

        // Jika status yang dipilih adalah proses_cetak atau siap_diambil, nomor_sertifikat wajib diisi
        if (in_array($request->status, ['proses_cetak', 'siap_diambil'])) {
            $rules['nomor_sertifikat'] = [
                'required',
                'string',
                'max:10',
                'unique:pendaftars,nomor_sertifikat,' . $pendaftar->id
            ];
        }

        $messages = [
            'nomor_sertifikat.required' => 'Nomor sertifikat wajib diisi untuk status Proses Cetak atau Siap Diambil.',
            'nomor_sertifikat.unique' => 'Nomor sertifikat sudah digunakan. Harap gunakan nomor lain.',
            'nomor_sertifikat.max' => 'Nomor sertifikat maksimal 10 karakter.',
        ];

        $validated = $request->validate($rules, $messages);

        $pendaftar->update($validated);

        // Reload with kompetensis
        $pendaftar->load('jenisUsaha', 'kbli', 'files', 'kompetensis');

        return response()->json([
            'success' => true,
            'message' => 'Status pendaftar berhasil diperbarui.',
            'data' => $pendaftar->fresh(),
        ]);
    }

    /**
     * GET /api/pendaftar/{kode}
     * Public endpoint untuk cek status by kode (tanpa auth)
     */
    public function showByKode($kode)
    {
        $pendaftar = Pendaftar::where('kode', $kode)->first();

        if (!$pendaftar) {
            return response()->json([
                'success' => false,
                'message' => 'Pendaftaran tidak ditemukan.',
            ], 404);
        }

        // Mapping status internal Laravel ke status yang diharapkan React frontend
        $statusMapping = [
            'menunggu_verifikasi' => 'on_progress',
            'menunggu_pembayaran' => 'menunggu_pembayaran',
            'proses_cetak' => 'on_progress',
            'siap_diambil' => 'terverifikasi',
        ];

        $frontendStatus = $statusMapping[$pendaftar->status] ?? 'on_progress';

        // Reload with kompetensis
        $pendaftar->load('jenisUsaha', 'kbli', 'files', 'kompetensis');

        return response()->json([
            'success' => true,
            'data' => [
                'kode' => $pendaftar->kode,
                'nama_perusahaan' => $pendaftar->nama_perusahaan,
                'status' => $frontendStatus,
                'status_label' => $pendaftar->status_label,
                'payment_status' => $pendaftar->payment_status,
                'payment_url' => $pendaftar->payment_url,
                'payment_reference' => $pendaftar->payment_reference,
                'nominal_pembayaran' => $pendaftar->nominal_pembayaran,
                'tanggal_bayar' => $pendaftar->tanggal_bayar,
                'email' => $pendaftar->email,
                'nomor_ktab' => $pendaftar->nomor_ktab,
                'sertifikat_pdf_url' => $pendaftar->sertifikat_pdf_path
                    ? url('/api/pendaftar/download-pdf/' . $pendaftar->kode)
                    : null,
                'sertifikat_docx_url' => $pendaftar->status === 'siap_diambil'
                    ? url('/api/pendaftar/download-docx/' . $pendaftar->kode)
                    : null,
            ]
        ]);
    }

    /**
     * POST /api/pendaftar/cek-status
     * Cek status berdasarkan kode registrasi
     */
    public function checkStatus(Request $request)
    {
        $request->validate([
            'kode' => 'required|string',
        ]);

        $pendaftar = Pendaftar::where('kode', $request->kode)->first();

        if (!$pendaftar) {
            return response()->json([
                'success' => false,
                'message' => 'Pendaftaran tidak ditemukan.',
            ], 404);
        }

        // Mapping status internal Laravel ke status yang diharapkan React frontend
        $statusMapping = [
            'menunggu_verifikasi' => 'on_progress',
            'menunggu_pembayaran' => 'menunggu_pembayaran',
            'proses_cetak' => 'on_progress', // Atau bisa disesuaikan, misal 'terverifikasi' tapi sertifikat belum diambil
            'siap_diambil' => 'terverifikasi',
        ];

        $frontendStatus = $statusMapping[$pendaftar->status] ?? 'on_progress';

        // Reload with kompetensis
        $pendaftar->load('jenisUsaha', 'kbli', 'files', 'kompetensis');

        return response()->json([
            'success' => true,
            'data' => [
                'kode' => $pendaftar->kode,
                'nama_perusahaan' => $pendaftar->nama_perusahaan,
                'status' => $frontendStatus,
                'status_label' => $pendaftar->status_label,
                'nomor_sertifikat' => $pendaftar->nomor_sertifikat,
                'payment_status' => $pendaftar->payment_status,
                'payment_url' => $pendaftar->payment_url,
                'payment_reference' => $pendaftar->payment_reference,
                'nominal_pembayaran' => $pendaftar->nominal_pembayaran,
                'tanggal_bayar' => $pendaftar->tanggal_bayar,
                'email' => $pendaftar->email,
                'nomor_ktab' => $pendaftar->nomor_ktab,
                'sertifikat_pdf_path' => $pendaftar->sertifikat_pdf_path,
                'sertifikat_pdf_url' => $pendaftar->sertifikat_pdf_path
                    ? url('/api/pendaftar/download-pdf/' . $pendaftar->kode)
                    : null,
                'sertifikat_docx_url' => $pendaftar->status === 'siap_diambil'
                    ? url('/api/pendaftar/download-docx/' . $pendaftar->kode)
                    : null,
            ]
        ]);
    }

    /**
     * POST /api/pendaftar/bayar
     * Public endpoint untuk user melakukan pembayaran
     */
    public function createUserPayment(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string',
            'channel' => 'required|string',
        ]);

        $pendaftar = Pendaftar::where('kode', $validated['kode'])->first();

        if (!$pendaftar) {
            return response()->json([
                'success' => false,
                'message' => 'Pendaftaran tidak ditemukan.',
            ], 404);
        }

        // Cek apakah status menunggu pembayaran
        if ($pendaftar->status !== 'menunggu_pembayaran') {
            return response()->json([
                'success' => false,
                'message' => 'Status pendaftaran tidak dalam tahap menunggu pembayaran.',
            ], 400);
        }

        // Cek apakah nominal sudah diset
        if (!$pendaftar->nominal_pembayaran) {
            return response()->json([
                'success' => false,
                'message' => 'Nominal pembayaran belum diset oleh admin.',
            ], 400);
        }

        // Cek apakah sudah pernah bayar
        if ($pendaftar->payment_status === 'PAID') {
            return response()->json([
                'success' => false,
                'message' => 'Pembayaran sudah lunas.',
            ], 400);
        }

        $nominal = (int)$pendaftar->nominal_pembayaran;
        $isProduction = env('TRIPAY_IS_PRODUCTION', false);
        $baseUrl = $isProduction
            ? env('TRIPAY_URL_PRODUCTION')
            : env('TRIPAY_URL_SANDBOX');
        $apiKey = env('TRIPAY_API_KEY');
        $privateKey = env('TRIPAY_PRIVATE_KEY');
        $merchantCode = env('TRIPAY_MERCHANT_CODE');

        // Generate signature
        $signature = hash_hmac('sha256', $merchantCode . $pendaftar->kode . $nominal, $privateKey);

        $payload = [
            'method' => $validated['channel'],
            'merchant_ref' => $pendaftar->kode,
            'amount' => $nominal,
            'customer_name' => $pendaftar->nama_lengkap,
            'customer_email' => $pendaftar->email,
            'customer_phone' => $pendaftar->telepon,
            'order_items' => [
                [
                    'sku' => 'KADIN-MEMBER',
                    'name' => 'Iuran Keanggotaan Kadin Jateng - ' . $pendaftar->nama_perusahaan,
                    'price' => $nominal,
                    'quantity' => 1,
                ],
            ],
            'return_url' => rtrim(env('FRONTEND_URL', 'http://localhost:3000'), '/') . '/cek-status?kode=' . $pendaftar->kode,
            'callback_url' => url('/api/payment/callback'),
            'signature' => $signature,
            'expired_time' => now()->addDay()->timestamp,
        ];

        // Call TriPay API
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_FRESH_CONNECT => true,
            CURLOPT_URL => $baseUrl . '/transaction/create',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => false,
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $apiKey],
            CURLOPT_FAILONERROR => false,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($payload),
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal terhubung ke payment gateway: ' . $error,
            ], 500);
        }

        $result = json_decode($response, true);

        if (!isset($result['success']) || !$result['success']) {
            $msg = $result['message'] ?? 'Terjadi kesalahan pada payment gateway.';
            return response()->json([
                'success' => false,
                'message' => $msg,
            ], 400);
        }

        $data = $result['data'];

        // Update pendaftar dengan payment info
        $pendaftar->update([
            'payment_reference' => $data['reference'],
            'payment_url' => $data['checkout_url'],
        ]);

        // Reload with kompetensis
        $pendaftar->load('jenisUsaha', 'kbli', 'files', 'kompetensis');

        return response()->json([
            'success' => true,
            'message' => 'Link pembayaran berhasil dibuat.',
            'data' => [
                'payment_url' => $data['checkout_url'],
                'payment_reference' => $data['reference'],
                'amount' => $nominal,
                'expired_time' => $data['expired_time'] ?? null,
            ],
        ]);
    }

    /**
     * POST /api/pendaftar/upload-bukti
     */
    public function uploadBuktiBayar(Request $request)
    {
        $validated = $request->validate([
            'kode'        => 'required|string',
            'bukti_bayar' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $pendaftar = Pendaftar::where('kode', $validated['kode'])->first();

        if (!$pendaftar) {
            return response()->json(['success' => false, 'message' => 'Pendaftaran tidak ditemukan.'], 404);
        }

        if ($pendaftar->status !== 'menunggu_pembayaran') {
            return response()->json(['success' => false, 'message' => 'Status tidak dalam tahap menunggu pembayaran.'], 400);
        }

        if ($pendaftar->bukti_bayar_path) {
            Storage::disk('public')->delete($pendaftar->bukti_bayar_path);
        }

        $file = $request->file('bukti_bayar');
        $path = $file->store('bukti-bayar/' . $pendaftar->id, 'public');

        $pendaftar->update([
            'bukti_bayar_path'          => $path,
            'bukti_bayar_original_name' => $file->getClientOriginalName(),
            'payment_status'            => 'menunggu_konfirmasi',
        ]);

        return response()->json(['success' => true, 'message' => 'Bukti pembayaran berhasil dikirim. Menunggu konfirmasi dari admin.']);
    }

    /**
     * GET /api/pendaftar/download-docx/{kode}
     */
    public function downloadDocx($kode)
    {
        $pendaftar = Pendaftar::where('kode', $kode)->firstOrFail();

        if (!$pendaftar->sertifikat_path || !Storage::disk('public')->exists($pendaftar->sertifikat_path)) {
            if ($pendaftar->status === 'siap_diambil') {
                try {
                    $path = \App\Http\Controllers\SertifikatController::generate($pendaftar->load(['jenisUsaha', 'kbli']));
                    if ($path) {
                        $pendaftar->update(['sertifikat_path' => $path]);
                    } else {
                        abort(404, 'File sertifikat tidak ditemukan.');
                    }
                } catch (\Exception $e) {
                    logger()->error('Gagal generate sertifikat via API: ' . $e->getMessage());
                    abort(500, 'Gagal generate sertifikat.');
                }
            } else {
                abort(404, 'Sertifikat belum diterbitkan.');
            }
        }

        $filePath = Storage::disk('public')->path($pendaftar->sertifikat_path);
        $fileName = 'SBU_' . preg_replace('/[^A-Za-z0-9]/', '_', $pendaftar->nama_perusahaan) . '.docx';
        
        return response()->download($filePath, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ]);
    }

    /**
     * GET /api/pendaftar/download-pdf/{kode}
     */
    public function downloadPdf($kode)
    {
        $pendaftar = Pendaftar::where('kode', $kode)->firstOrFail();

        if (!$pendaftar->sertifikat_pdf_path || !Storage::disk('public')->exists($pendaftar->sertifikat_pdf_path)) {
            abort(404, 'File PDF sertifikat tidak ditemukan.');
        }

        $filePath = Storage::disk('public')->path($pendaftar->sertifikat_pdf_path);
        $fileName = 'SBU_' . preg_replace('/[^A-Za-z0-9]/', '_', $pendaftar->nama_perusahaan) . '.pdf';

        return response()->download($filePath, $fileName, [
            'Content-Type' => 'application/pdf',
        ]);
    }
}