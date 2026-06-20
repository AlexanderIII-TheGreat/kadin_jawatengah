<?php

namespace App\Http\Controllers;

use App\Mail\PendaftarMenungguPembayaranMail;
use App\Mail\PendaftarMenungguVerifikasiMail;
use App\Mail\PendaftarProsesCetakMail;
use App\Mail\PendaftarSiapDiambilMail;
use App\Models\JenisUsaha;
use App\Models\Pendaftar;
use App\Models\PendaftarKompetensi;
use App\Models\StokNomorSertifikat;
use App\Models\PendaftarFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class PendaftarController extends Controller
{
    // -------------------------------------------------------------------------
    // INDEX
    // -------------------------------------------------------------------------
    public function index(Request $request)
    {
        $query = Pendaftar::with('jenisUsaha', 'kbli', 'files')->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('bentuk_usaha')) {
            $query->where('bentuk_usaha', $request->bentuk_usaha);
        }

        if ($request->filled('jenis_usaha_id')) {
            $query->where('jenis_usaha_id', $request->jenis_usaha_id);
        }

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($qb) use ($q) {
                $qb->where('nama_perusahaan', 'like', "%{$q}%")
                    ->orWhere('kode', 'like', "%{$q}%")
                    ->orWhere('nama_lengkap', 'like', "%{$q}%");
            });
        }

        $pendaftars = $query->paginate(15)->withQueryString();
        $jenisUsahas = JenisUsaha::orderBy('nama')->get();

        return view('master.master-pendaftar', compact('pendaftars', 'jenisUsahas'));
    }

    // -------------------------------------------------------------------------
    // STORE
    // -------------------------------------------------------------------------
    public function store(Request $request)
    {
        $data = $request->validate([
            'bentuk_usaha' => 'required|string|max:100',
            'jenis_usaha_id' => 'nullable|exists:jenis_usahas,id',
            'kbli_id' => 'nullable|exists:kbli,id',
            'nama_perusahaan' => 'required|string|max:200',
            'npwp' => 'nullable|string|max:30',
            'nib' => 'nullable|string|max:30',
            'nama_lengkap' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'telepon' => 'required|string|max:20',
            'password' => 'nullable|string|min:8',
            'jumlah_karyawan' => 'required|string|max:50',
            'catatan_admin' => 'nullable|string',
            'nomor_ktab' => 'nullable|string|max:50',
        ]);

        $data['status'] = 'menunggu_verifikasi';

        if (!empty($data['password'])) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($data['password']);
        }
        else {
            unset($data['password']);
        }

        $pendaftar = Pendaftar::create($data);

        // Simpan file yang diupload sekaligus (opsional)
        if ($request->hasFile('files')) {
            $labels = $request->input('file_labels', []);
            foreach ($request->file('files') as $i => $file) {
                if (!$file || !$file->isValid())
                    continue;
                $label = trim($labels[$i] ?? '') ?: 'Dokumen ' . ($i + 1);
                $path = $file->store('pendaftar-files/' . $pendaftar->id, 'public');
                PendaftarFile::create([
                    'pendaftar_id' => $pendaftar->id,
                    'label' => $label,
                    'original_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'mime_type' => $file->getMimeType(),
                    'size' => $file->getSize(),
                    'uploaded_by' => auth()->user()->name ?? 'Admin',
                ]);
            }
        }



        return redirect()->route('master.pendaftar.index')
            ->with('success', "Pendaftar #{$pendaftar->kode} berhasil ditambahkan. Email konfirmasi telah dikirim.");
    }

    // -------------------------------------------------------------------------
    // UPDATE
    // -------------------------------------------------------------------------
    public function update(Request $request, Pendaftar $pendaftar)
    {
        $data = $request->validate([
            'bentuk_usaha'             => 'required|string|max:100',
            'jenis_usaha_id'           => 'nullable|exists:jenis_usahas,id',
            'kbli_id'                  => 'nullable|exists:kbli,id',
            'nama_perusahaan'          => 'required|string|max:200',
            'npwp'                     => 'nullable|string|max:30',
            'nib'                      => 'nullable|string|max:30',
            'nama_lengkap'             => 'required|string|max:150',
            'email'                    => 'required|email|max:150',
            'telepon'                  => 'required|string|max:20',
            'password'                 => 'nullable|string|min:8',
            'jumlah_karyawan'          => 'required|string|max:50',
            'catatan_admin'            => 'nullable|string',
            'nomor_ktab'               => 'nullable|string|max:50',
            'npwp_direktur'            => 'nullable|string|max:20',
            'alamat'                   => 'nullable|string',
            'kabupaten_kota'           => 'nullable|string|max:100',
            'pmdn'                     => 'nullable|string|max:10',
            'akta_notaris'             => 'nullable|string|max:150',
            'akta_nomor'               => 'nullable|string|max:50',
            'akta_tanggal'             => 'nullable|string|max:30',
            'akta_perubahan_notaris'   => 'nullable|string|max:150',
            'akta_perubahan_nomor'     => 'nullable|string|max:50',
            'akta_perubahan_tanggal'   => 'nullable|string|max:30',
            'modal_statuta'            => 'nullable|string|max:50',
            'modal_dasar'              => 'nullable|string|max:50',
            'modal_ditempatkan'        => 'nullable|string|max:50',
            'modal_non_ekuitas'        => 'nullable|string|max:50',
            'kemampuan_keuangan'       => 'nullable|string|max:50',
            'surat_dukungan_bank'      => 'nullable|string|max:100',
            'nilai_proyek'             => 'nullable|string|max:50',
            'omset_tahunan'            => 'nullable|string|max:50',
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
            'modal_dasar'              => 'nullable|string|max:50',
            'modal_ditempatkan'        => 'nullable|string|max:50',
            'kompetensis_ids'          => 'nullable|array|max:4',
            'kompetensis_ids.*'        => 'nullable|exists:kbli,id',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        // Hapus kompetensis_ids dari data sebelum update pendaftar
        $kompetensisIds = $request->input('kompetensis_ids', []);
        unset($data['kompetensis_ids']);

        $pendaftar->update($data);

        // Sync kompetensis
        if (!empty($kompetensisIds)) {
            PendaftarKompetensi::where('pendaftar_id', $pendaftar->id)->delete();
            foreach ($kompetensisIds as $i => $kbliId) {
                if (!$kbliId) continue;
                PendaftarKompetensi::create([
                    'pendaftar_id' => $pendaftar->id,
                    'kbli_id'      => $kbliId,
                    'urutan'       => $i + 1,
                ]);
            }
            // Update primary kbli_id ke yang pertama
            $pendaftar->update(['kbli_id' => $kompetensisIds[0]]);
        }

        return redirect()->route('master.pendaftar.index')
            ->with('success', "Data pendaftar #{$pendaftar->kode} berhasil diperbarui.");
    }

    // -------------------------------------------------------------------------
    // UPDATE STATUS
    // -------------------------------------------------------------------------
    public function updateStatus(Request $request, Pendaftar $pendaftar)
    {
        $rules = [
            'status' => 'required|in:menunggu_verifikasi,menunggu_pembayaran,proses_cetak,siap_diambil',
        ];

        // Jika status menunggu_pembayaran, nominal_pembayaran wajib diisi
        if ($request->status === 'menunggu_pembayaran') {
            $rules['nominal_pembayaran'] = 'required|numeric|min:10000';
        }

        // Jika status yang dipilih adalah proses_cetak atau siap_diambil, nomor_sertifikat wajib diisi
        if (in_array($request->status, ['proses_cetak', 'siap_diambil'])) {
            // Cek apakah pendaftar sudah punya nomor sertifikat
            if (empty($pendaftar->nomor_sertifikat)) {
                $rules['nomor_sertifikat'] = [
                    'required',
                    'string',
                    'max:50',
                    'unique:pendaftars,nomor_sertifikat,' . $pendaftar->id
                ];
            } else {
                // Jika sudah ada nomor sertifikat, optional (bisa diupdate atau tidak)
                $rules['nomor_sertifikat'] = [
                    'nullable',
                    'string',
                    'max:50',
                    'unique:pendaftars,nomor_sertifikat,' . $pendaftar->id
                ];
            }
        }

        $messages = [
            'nominal_pembayaran.required' => 'Nominal pembayaran wajib diisi untuk status Menunggu Pembayaran.',
            'nominal_pembayaran.min' => 'Nominal pembayaran minimal Rp 10.000.',
            'nomor_sertifikat.required' => 'Nomor sertifikat wajib diisi untuk status Proses Cetak atau Siap Diambil.',
            'nomor_sertifikat.unique' => 'Nomor sertifikat sudah digunakan. Harap gunakan nomor lain.',
            'nomor_sertifikat.max' => 'Nomor sertifikat maksimal 10 karakter.',
        ];

        $validated = $request->validate($rules, $messages);

        $newStatus = $validated['status'];
        
        // Update status, nominal pembayaran, dan nomor sertifikat jika ada
        $updateData = ['status' => $newStatus];
        
        if (isset($validated['nominal_pembayaran'])) {
            $updateData['nominal_pembayaran'] = $validated['nominal_pembayaran'];
        }
        
        if (isset($validated['nomor_sertifikat'])) {
            $updateData['nomor_sertifikat'] = $validated['nomor_sertifikat'];
        }
        
        $pendaftar->update($updateData);

        // Tandai stok nomor sebagai terpakai
        if (isset($updateData["nomor_sertifikat"])) {
            \App\Models\StokNomorSertifikat::where("nomor", $updateData["nomor_sertifikat"])->where("status", "tersedia")->update(["status" => "terpakai", "pendaftar_id" => $pendaftar->id, "used_at" => now()]);
        }

        // Generate sertifikat DOCX saat status siap_diambil
        if ($newStatus === 'siap_diambil') {
            try {
                $sertifikatPath = \App\Http\Controllers\SertifikatController::generate($pendaftar->fresh()->load(['jenisUsaha', 'kbli']));
                if ($sertifikatPath) {
                    $pendaftar->update(['sertifikat_path' => $sertifikatPath]);
                }
            } catch (\Exception $e) {
                logger()->error('Gagal generate sertifikat: ' . $e->getMessage());
            }
        }



        $labels = [
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'menunggu_pembayaran' => 'Menunggu Pembayaran',
            'proses_cetak' => 'Proses Cetak Sertifikat',
            'siap_diambil' => 'Sertifikat Siap Diambil',
        ];

        return redirect()->route('master.pendaftar.index')
            ->with('success', "Status #{$pendaftar->kode} berhasil diubah ke \"{$labels[$newStatus]}\". Email notifikasi dikirim.");
    }

    // -------------------------------------------------------------------------
    // CREATE PAYMENT (TriPay Sandbox)
    // -------------------------------------------------------------------------
    public function createPayment(Request $request, Pendaftar $pendaftar)
    {
        $request->validate([
            'nominal_pembayaran' => 'required|numeric|min:10000',
        ]);

        $pendaftar->update([
            'nominal_pembayaran' => (int)$request->nominal_pembayaran,
        ]);

        return redirect()->route('master.pendaftar.index')
            ->with('success', 'Nominal pembayaran berhasil diset. User dapat melakukan pembayaran melalui halaman cek status.');
    }

    // -------------------------------------------------------------------------
    // PAYMENT CALLBACK (TriPay Webhook)
    // -------------------------------------------------------------------------
    public function paymentCallback(Request $request)
    {
        $privateKey = env('TRIPAY_PRIVATE_KEY');
        $callbackSignature = $request->server('HTTP_X_CALLBACK_SIGNATURE');
        $json = $request->getContent();
        $signature = hash_hmac('sha256', $json, $privateKey);

        if ($signature !== $callbackSignature) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $data = json_decode($json, true);
        $ref = $data['merchant_ref'] ?? null;
        $status = $data['status'] ?? null;

        if (!$ref)
            return response()->json(['message' => 'OK']);

        $pendaftar = Pendaftar::where('kode', $ref)->first();
        if (!$pendaftar)
            return response()->json(['message' => 'OK']);

        if ($status === 'PAID') {
            $pendaftar->update([
                'payment_status' => 'paid',
                'tanggal_bayar' => now(),
                'status' => 'proses_cetak',
            ]);


        }
        elseif (in_array($status, ['FAILED', 'EXPIRED'])) {
            $pendaftar->update(['payment_status' => strtolower($status)]);
        }

        return response()->json(['message' => 'OK']);
    }

    // -------------------------------------------------------------------------
    // LIST FILES (JSON untuk AJAX)
    // -------------------------------------------------------------------------
    public function files(Request $request, Pendaftar $pendaftar)
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json($pendaftar->files->values());
        }

        // Jika akses langsung (non-AJAX), redirect kembali
        return redirect()->route('master.pendaftar.index');
    }

    // -------------------------------------------------------------------------
    // UPLOAD FILE
    // -------------------------------------------------------------------------
    public function uploadFile(Request $request, Pendaftar $pendaftar)
    {
        $request->validate([
            'label' => 'required|string|max:100',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx|max:10240',
        ]);

        $file = $request->file('file');
        $path = $file->store('pendaftar-files/' . $pendaftar->id, 'public');

        PendaftarFile::create([
            'pendaftar_id' => $pendaftar->id,
            'label' => $request->label,
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'uploaded_by' => auth()->user()->name ?? 'Admin',
        ]);

        return redirect()->back()->with('success', 'File berhasil diupload.');
    }

    // -------------------------------------------------------------------------
    // DELETE FILE
    // -------------------------------------------------------------------------
    public function deleteFile(PendaftarFile $file)
    {
        Storage::disk('public')->delete($file->file_path);
        $file->delete();

        return redirect()->back()->with('success', 'File berhasil dihapus.');
    }

    // -------------------------------------------------------------------------
    // DESTROY
    // -------------------------------------------------------------------------
    public function destroy(Pendaftar $pendaftar)
    {
        $kode = $pendaftar->kode;
        // Hapus semua file terkait dari storage
        foreach ($pendaftar->files as $f) {
            Storage::disk('public')->delete($f->file_path);
        }
        $pendaftar->delete();

        return redirect()->route('master.pendaftar.index')
            ->with('success', "Pendaftar #{$kode} berhasil dihapus.");
    }
}