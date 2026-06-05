<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;

class MasterLayananController extends Controller
{
    public function index()
    {
        $layanan = Layanan::orderBy('nama')->paginate(20);
        return view('admin.master.layanan.index', compact('layanan'));
    }

    public function create()
    {
        return view('admin.master.layanan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'          => 'required|string|max:255',
            'kode'          => 'required|string|max:20|unique:layanans',
            'deskripsi'     => 'nullable|string',
            'estimasi_hari' => 'required|integer|min:1',
            'tipe'          => 'required|in:regular,express,same_day',
            'status'        => 'required|in:aktif,nonaktif',
        ]);

        Layanan::create($validated);

        return redirect()->route('admin.master.layanan.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan)
    {
        return view('admin.master.layanan.edit', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan)
    {
        $validated = $request->validate([
            'nama'          => 'required|string|max:255',
            'kode'          => 'required|string|max:20|unique:layanans,kode,' . $layanan->id,
            'deskripsi'     => 'nullable|string',
            'estimasi_hari' => 'required|integer|min:1',
            'tipe'          => 'required|in:regular,express,same_day',
            'status'        => 'required|in:aktif,nonaktif',
        ]);

        $layanan->update($validated);

        return redirect()->route('admin.master.layanan.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan)
    {
        $layanan->delete();
        return redirect()->route('admin.master.layanan.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}