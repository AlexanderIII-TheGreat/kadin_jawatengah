<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * GET /api/setting/qris
     * Public endpoint - ambil URL gambar QRIS
     */
    public function qris()
    {
        $path = DB::table('settings')->where('key', 'qris_image')->value('value');

        if (!$path || !Storage::disk('public')->exists($path)) {
            return response()->json([
                'success' => false,
                'message' => 'Gambar QRIS belum diupload.',
                'url'     => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'url'     => Storage::disk('public')->url($path),
        ]);
    }
}