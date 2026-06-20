<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\SettingTtdKota;

class SettingController extends Controller
{
    // Daftar 35 kabupaten/kota Jawa Tengah
    const KOTA_JATENG = [
        'Kota Semarang', 'Kota Solo', 'Kota Salatiga', 'Kota Magelang', 'Kota Tegal',
        'Kota Pekalongan',
        'Kab. Semarang', 'Kab. Kendal', 'Kab. Demak', 'Kab. Grobogan', 'Kab. Kudus',
        'Kab. Jepara', 'Kab. Pati', 'Kab. Rembang', 'Kab. Blora', 'Kab. Boyolali',
        'Kab. Klaten', 'Kab. Sukoharjo', 'Kab. Wonogiri', 'Kab. Karanganyar', 'Kab. Sragen',
        'Kab. Magelang', 'Kab. Temanggung', 'Kab. Wonosobo', 'Kab. Purworejo', 'Kab. Kebumen',
        'Kab. Cilacap', 'Kab. Banyumas', 'Kab. Purbalingga', 'Kab. Banjarnegara',
        'Kab. Pekalongan', 'Kab. Batang', 'Kab. Pemalang', 'Kab. Tegal', 'Kab. Brebes',
    ];

    public function index()
    {
        $qrisPath = \DB::table('settings')->where('key', 'qris_image')->value('value');
        $ttdKadinPath = \DB::table('settings')->where('key', 'ttd_kadin_jateng')->value('value');
        $ttdKotas = SettingTtdKota::pluck('ttd_path', 'kota')->toArray();
        $kotaList = self::KOTA_JATENG;

        return view('master.master-setting', compact('qrisPath', 'ttdKadinPath', 'ttdKotas', 'kotaList'));
    }

    public function uploadQris(Request $request)
    {
        $request->validate([
            'qris_image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $oldPath = \DB::table('settings')->where('key', 'qris_image')->value('value');
        if ($oldPath) Storage::disk('public')->delete($oldPath);

        $path = $request->file('qris_image')->store('qris', 'public');

        \DB::table('settings')->updateOrInsert(
            ['key' => 'qris_image'],
            ['value' => $path, 'updated_at' => now(), 'created_at' => now()]
        );

        return redirect()->route('master.setting.index')->with('success', 'Gambar QRIS berhasil diperbarui.');
    }

    public function uploadTtdKadin(Request $request)
    {
        $request->validate([
            'ttd_kadin' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $oldPath = \DB::table('settings')->where('key', 'ttd_kadin_jateng')->value('value');
        if ($oldPath) Storage::disk('public')->delete($oldPath);

        $path = $request->file('ttd_kadin')->store('ttd', 'public');

        \DB::table('settings')->updateOrInsert(
            ['key' => 'ttd_kadin_jateng'],
            ['value' => $path, 'updated_at' => now(), 'created_at' => now()]
        );

        return redirect()->route('master.setting.index')->with('success', 'TTD KADIN Jawa Tengah berhasil diperbarui.');
    }

    public function uploadTtdKota(Request $request)
    {
        $request->validate([
            'kota'    => 'required|string|max:100',
            'ttd_kota'=> 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $kota = $request->input('kota');

        // Hapus file lama
        $existing = SettingTtdKota::where('kota', $kota)->first();
        if ($existing?->ttd_path) {
            Storage::disk('public')->delete($existing->ttd_path);
        }

        $path = $request->file('ttd_kota')->store('ttd/kota', 'public');

        SettingTtdKota::updateOrCreate(
            ['kota' => $kota],
            ['ttd_path' => $path]
        );

        return redirect()->route('master.setting.index')
            ->with('success', "TTD {$kota} berhasil diupload.");
    }

    public function deleteTtdKota(Request $request)
    {
        $kota = $request->input('kota');
        $existing = SettingTtdKota::where('kota', $kota)->first();
        if ($existing) {
            if ($existing->ttd_path) Storage::disk('public')->delete($existing->ttd_path);
            $existing->delete();
        }
        return redirect()->route('master.setting.index')
            ->with('success', "TTD {$kota} berhasil dihapus.");
    }
}