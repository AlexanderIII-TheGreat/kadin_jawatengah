<?php

namespace App\Http\Controllers;

use App\Models\StokNomorSertifikat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokNomorController extends Controller
{
    /**
     * Cek password menu stok dari .env
     */
    private function checkPassword(Request $request): bool
    {
        $pass = $request->input('stok_password') ?? session('stok_auth');
        $envPass = env('STOK_MENU_PASSWORD', 'kadin2024');
        if ($pass === $envPass) {
            session(['stok_auth' => $pass]);
            return true;
        }
        return false;
    }

    /**
     * GET /master/stok-nomor - Halaman utama stok
     */
    public function index(Request $request)
    {
        // Cek auth session
        if (!session('stok_auth') || session('stok_auth') !== env('STOK_MENU_PASSWORD', 'kadin2024')) {
            return view('master.stok-nomor-login');
        }

        $stoks = StokNomorSertifikat::with('pendaftar:id,kode,nama_perusahaan')
            ->orderBy('status')
            ->orderBy('nomor')
            ->paginate(50);

        $totalTersedia = StokNomorSertifikat::where('status', 'tersedia')->count();
        $totalTerpakai = StokNomorSertifikat::where('status', 'terpakai')->count();

        return view('master.stok-nomor', compact('stoks', 'totalTersedia', 'totalTerpakai'));
    }

    /**
     * POST /master/stok-nomor/login
     */
    public function login(Request $request)
    {
        if ($this->checkPassword($request)) {
            return redirect()->route('master.stok-nomor.index');
        }
        return back()->with('error', 'Password salah.');
    }

    /**
     * POST /master/stok-nomor/logout
     */
    public function logout()
    {
        session()->forget('stok_auth');
        return redirect()->route('master.stok-nomor.index');
    }

    /**
     * GET /master/stok-nomor/template - Download template Excel
     */
    public function downloadTemplate()
    {
        // Generate simple CSV template
        $content = "nomor_sertifikat\n";
        $content .= "SBU-2024-001\n";
        $content .= "SBU-2024-002\n";
        $content .= "SBU-2024-003\n";

        return response($content)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="template_nomor_sertifikat.csv"');
    }

    /**
     * POST /master/stok-nomor/import - Import dari Excel/CSV
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt,xlsx,xls|max:2048',
        ]);

        $file = $request->file('file');
        $ext  = strtolower($file->getClientOriginalExtension());

        $nomors = [];

        if (in_array($ext, ['xlsx', 'xls'])) {
            // Baca Excel pakai PhpSpreadsheet
            if (!class_exists('\PhpOffice\PhpSpreadsheet\IOFactory')) {
                return back()->with('error', 'Library PhpSpreadsheet tidak tersedia. Gunakan format CSV.');
            }
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getPathname());
            $sheet = $spreadsheet->getActiveSheet();
            foreach ($sheet->getRowIterator(2) as $row) {
                $cell = $sheet->getCell('A' . $row->getRowIndex())->getValue();
                $val  = trim((string)$cell);
                if ($val) $nomors[] = $val;
            }
        } else {
            // CSV/TXT
            $handle = fopen($file->getPathname(), 'r');
            $header = true;
            while (($row = fgetcsv($handle)) !== false) {
                if ($header) { $header = false; continue; } // skip header
                $val = trim($row[0] ?? '');
                if ($val) $nomors[] = $val;
            }
            fclose($handle);
        }

        if (empty($nomors)) {
            return back()->with('error', 'File kosong atau format tidak sesuai.');
        }

        $imported = 0;
        $skipped  = 0;
        foreach ($nomors as $nomor) {
            $exists = StokNomorSertifikat::where('nomor', $nomor)->exists();
            if ($exists) { $skipped++; continue; }
            StokNomorSertifikat::create([
                'nomor'       => $nomor,
                'status'      => 'tersedia',
                'imported_at' => now(),
            ]);
            $imported++;
        }

        return back()->with('success', "Import selesai: {$imported} nomor ditambahkan, {$skipped} sudah ada.");
    }

    /**
     * DELETE /master/stok-nomor/{id} - Hapus nomor
     */
    public function destroy(StokNomorSertifikat $stokNomor)
    {
        if ($stokNomor->status === 'terpakai') {
            return back()->with('error', 'Nomor sudah terpakai, tidak bisa dihapus.');
        }
        $stokNomor->delete();
        return back()->with('success', 'Nomor sertifikat berhasil dihapus.');
    }

    /**
     * GET /api/stok-nomor/tersedia - API untuk dropdown di admin
     */
    public function tersedia()
    {
        $nomors = StokNomorSertifikat::tersedia()->get(['id', 'nomor']);
        return response()->json(['data' => $nomors]);
    }
}
