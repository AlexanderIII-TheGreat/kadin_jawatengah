<?php

namespace App\Http\Controllers;

use App\Models\Kbli;
use Illuminate\Http\Request;

class KbliController extends Controller
{
    public function index()
    {
        $kategoris = Kbli::whereNull('parent_id')
            ->withCount('children')
            ->orderBy('kode')
            ->get();
        
        return view('master.master-kbli', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kode' => 'nullable|string|max:50',
            'parent_id' => 'nullable|exists:kbli,id',
            'level' => 'required|integer|min:1|max:4',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'level.required' => 'Level wajib dipilih.',
            'parent_id.exists' => 'Parent tidak valid.',
        ]);

        Kbli::create($request->only('nama', 'kode', 'parent_id', 'level'));

        return redirect()->route('master.kbli.index')
            ->with('success', 'KBLI berhasil ditambahkan.');
    }

    public function update(Request $request, Kbli $kbli)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kode' => 'nullable|string|max:50',
            'parent_id' => 'nullable|exists:kbli,id',
            'level' => 'required|integer|min:1|max:4',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'level.required' => 'Level wajib dipilih.',
            'parent_id.exists' => 'Parent tidak valid.',
        ]);

        $kbli->update($request->only('nama', 'kode', 'parent_id', 'level'));

        return redirect()->route('master.kbli.index')
            ->with('success', 'KBLI berhasil diperbarui.');
    }

    public function destroy(Kbli $kbli)
    {
        $kbli->delete();

        return redirect()->route('master.kbli.index')
            ->with('success', 'KBLI berhasil dihapus.');
    }

    public function getChildren($parentId)
    {
        $children = Kbli::where('parent_id', $parentId)->orderBy('kode')->get();
        return response()->json($children);
    }
}
