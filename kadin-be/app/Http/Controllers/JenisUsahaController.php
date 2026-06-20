<?php

namespace App\Http\Controllers;

use App\Models\JenisUsaha;
use Illuminate\Http\Request;

class JenisUsahaController extends Controller
{
    public function index()
    {
        $jenisUsahas = JenisUsaha::orderBy('nama')->get();
        return view('master.master-jenis-usaha', compact('jenisUsahas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100|unique:jenis_usahas,nama',
            'keterangan' => 'nullable|string|max:500',
        ], [
            'nama.required' => 'Nama jenis usaha wajib diisi.',
            'nama.unique' => 'Nama jenis usaha sudah terdaftar.',
        ]);

        JenisUsaha::create($request->only('nama', 'keterangan'));

        return redirect()->route('master.jenis-usaha.index')
            ->with('success', 'Jenis usaha berhasil ditambahkan.');
    }

    public function update(Request $request, JenisUsaha $jenisUsaha)
    {
        $request->validate([
            'nama' => 'required|string|max:100|unique:jenis_usahas,nama,' . $jenisUsaha->id,
            'keterangan' => 'nullable|string|max:500',
        ], [
            'nama.required' => 'Nama jenis usaha wajib diisi.',
            'nama.unique' => 'Nama jenis usaha sudah terdaftar.',
        ]);

        $jenisUsaha->update($request->only('nama', 'keterangan'));

        return redirect()->route('master.jenis-usaha.index')
            ->with('success', 'Jenis usaha berhasil diperbarui.');
    }

    public function destroy(JenisUsaha $jenisUsaha)
    {
        $jenisUsaha->delete();

        return redirect()->route('master.jenis-usaha.index')
            ->with('success', 'Jenis usaha berhasil dihapus.');
    }

    public function exportTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template_jenis_usaha.csv"',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Nama Jenis Usaha', 'Keterangan']);
            fputcsv($file, ['Pertanian', 'Mencakup kegiatan budidaya tanaman, perhutanan, dan peternakan.']);
            fputcsv($file, ['Perdagangan Besar dan Eceran', 'Meliputi penjualan grosir maupun eceran barang jadi.']);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:4096',
        ], [
            'file.required' => 'Silakan pilih file CSV terlebih dahulu.',
            'file.mimes' => 'Format file harus berupa CSV (.csv) atau TXT.',
            'file.max' => 'Ukuran file maksimal 4MB.',
        ]);

        $file = $request->file('file');
        $handle = fopen($file->getRealPath(), 'r');

        // Skip header if exists (asumsi memiliki nama kolom di baris pertama)
        $header = fgetcsv($handle);
        $importedCount = 0;

        while (($row = fgetcsv($handle)) !== false) {
            $nama = trim($row[0] ?? '');
            $keterangan = trim($row[1] ?? '');

            if (!empty($nama)) {
                JenisUsaha::firstOrCreate(
                ['nama' => $nama],
                ['keterangan' => $keterangan]
                );
                $importedCount++;
            }
        }
        fclose($handle);

        return redirect()->route('master.jenis-usaha.index')
            ->with('success', "Proses import selesai. Berhasil menambahkan {$importedCount} data Jenis Usaha baru.");
    }
}
