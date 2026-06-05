<?php

namespace App\Http\Controllers;

use App\Models\BarangTerlarang;
use Illuminate\Http\Request;

class BarangTerlarangController extends Controller
{
    public function index(Request $request)
    {
        $query = BarangTerlarang::query();

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('kategori', 'like', '%' . $request->search . '%');
        }

        $barang = $query->orderBy('kategori')->orderBy('nama')->paginate(20);
        return view('admin.barang-terlarang.index', compact('barang'));
    }

    public function create()
    {
        return view('admin.barang-terlarang.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'       => 'required|string|max:255',
            'kategori'   => 'required|string|max:100',
            'alasan'     => 'required|string',
            'regulasi'   => 'nullable|string',
            'berlaku_di' => 'required|array',
            'berlaku_di.*' => 'string|max:100',
            'status'     => 'required|in:aktif,nonaktif',
        ]);

        $validated['berlaku_di'] = json_encode($validated['berlaku_di']);
        BarangTerlarang::create($validated);

        return redirect()->route('admin.barang-terlarang.index')
            ->with('success', 'Barang terlarang berhasil ditambahkan.');
    }

    public function edit(BarangTerlarang $barangTerlarang)
    {
        return view('admin.barang-terlarang.edit', compact('barangTerlarang'));
    }

    public function update(Request $request, BarangTerlarang $barangTerlarang)
    {
        $validated = $request->validate([
            'nama'       => 'required|string|max:255',
            'kategori'   => 'required|string|max:100',
            'alasan'     => 'required|string',
            'regulasi'   => 'nullable|string',
            'berlaku_di' => 'required|array',
            'berlaku_di.*' => 'string|max:100',
            'status'     => 'required|in:aktif,nonaktif',
        ]);

        $validated['berlaku_di'] = json_encode($validated['berlaku_di']);
        $barangTerlarang->update($validated);

        return redirect()->route('admin.barang-terlarang.index')
            ->with('success', 'Barang terlarang berhasil diperbarui.');
    }

    public function destroy(BarangTerlarang $barangTerlarang)
    {
        $barangTerlarang->delete();
        return redirect()->route('admin.barang-terlarang.index')
            ->with('success', 'Barang terlarang berhasil dihapus.');
    }
}