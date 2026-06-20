<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JenisUsaha;
use Illuminate\Http\Request;

class JenisUsahaController extends Controller
{
    /**
     * GET /api/jenis-usaha
     */
    public function index()
    {
        $data = JenisUsaha::orderBy('nama')->get();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * GET /api/jenis-usaha/{id}
     */
    public function show(JenisUsaha $jenisUsaha)
    {
        return response()->json([
            'success' => true,
            'data' => $jenisUsaha,
        ]);
    }

    /**
     * POST /api/jenis-usaha
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100|unique:jenis_usahas,nama',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $jenisUsaha = JenisUsaha::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Jenis usaha berhasil ditambahkan.',
            'data' => $jenisUsaha,
        ], 201);
    }

    /**
     * PUT /api/jenis-usaha/{id}
     */
    public function update(Request $request, JenisUsaha $jenisUsaha)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100|unique:jenis_usahas,nama,' . $jenisUsaha->id,
            'keterangan' => 'nullable|string|max:500',
        ]);

        $jenisUsaha->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Jenis usaha berhasil diperbarui.',
            'data' => $jenisUsaha->fresh(),
        ]);
    }

    /**
     * DELETE /api/jenis-usaha/{id}
     */
    public function destroy(JenisUsaha $jenisUsaha)
    {
        $jenisUsaha->delete();

        return response()->json([
            'success' => true,
            'message' => 'Jenis usaha berhasil dihapus.',
        ]);
    }
}
