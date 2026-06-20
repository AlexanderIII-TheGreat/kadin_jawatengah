<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kbli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KbliController extends Controller
{
    public function index(Request $request)
    {
        $query = Kbli::query();

        // Filter by parent_id
        if ($request->has('parent_id')) {
            $query->where('parent_id', $request->parent_id);
        }

        // Filter by level
        if ($request->has('level')) {
            $query->where('level', $request->level);
        }

        // Get root categories if no parent_id specified
        if (!$request->has('parent_id') && !$request->has('level')) {
            $query->whereNull('parent_id');
        }

        // Include children if requested
        if ($request->boolean('with_children')) {
            $query->with('allChildren');
        }

        // Search by nama or kode
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('kode', 'like', "%{$search}%");
            });
        }

        $kbli = $query->withCount('children')->orderBy('kode')->get();

        return response()->json([
            'success' => true,
            'data' => $kbli,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'kode' => 'nullable|string|max:50',
            'parent_id' => 'nullable|exists:kbli,id',
            'level' => 'required|integer|min:1|max:4',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $kbli = Kbli::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'KBLI berhasil ditambahkan',
            'data' => $kbli,
        ], 201);
    }

    public function show($id)
    {
        $kbli = Kbli::with(['parent', 'children'])->find($id);

        if (!$kbli) {
            return response()->json([
                'success' => false,
                'message' => 'KBLI tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $kbli,
        ]);
    }

    public function update(Request $request, $id)
    {
        $kbli = Kbli::find($id);

        if (!$kbli) {
            return response()->json([
                'success' => false,
                'message' => 'KBLI tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'kode' => 'nullable|string|max:50',
            'parent_id' => 'nullable|exists:kbli,id',
            'level' => 'required|integer|min:1|max:4',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $kbli->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'KBLI berhasil diupdate',
            'data' => $kbli,
        ]);
    }

    public function destroy($id)
    {
        $kbli = Kbli::find($id);

        if (!$kbli) {
            return response()->json([
                'success' => false,
                'message' => 'KBLI tidak ditemukan',
            ], 404);
        }

        $kbli->delete();

        return response()->json([
            'success' => true,
            'message' => 'KBLI berhasil dihapus',
        ]);
    }

    public function tree()
    {
        $kbli = Kbli::whereNull('parent_id')
            ->with('allChildren')
            ->orderBy('kode')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $kbli,
        ]);
    }
}
