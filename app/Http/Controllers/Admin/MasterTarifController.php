<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Tarif;
use App\Models\Layanan;
use Illuminate\Http\Request;

class MasterTarifController extends Controller
{
    public function index(Request $request)
    {
        $query = Tarif::with('layanan');

        if ($request->filled('tujuan')) {
            $query->where('tujuan_negara', $request->tujuan);
        }

        $tarif = $query->orderBy('tujuan_negara')->paginate(20);
        return view('admin.master.tarif.index', compact('tarif'));
    }

    public function create()
    {
        $layanan = Layanan::where('status', 'aktif')->get();
        return view('admin.master.tarif.create', compact('layanan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'layanan_id'     => 'required|exists:layanans,id',
            'tujuan_negara'  => 'required|string|max:100',
            'berat_min'      => 'required|numeric|min:0',
            'berat_max'      => 'required|numeric|gt:berat_min',
            'harga_per_kg'   => 'required|numeric|min:0',
            'harga_minimal'  => 'required|numeric|min:0',
            'estimasi_hari'  => 'required|integer|min:1',
            'status'         => 'required|in:aktif,nonaktif',
        ]);

        Tarif::create($validated);

        return redirect()->route('admin.master.tarif.index')
            ->with('success', 'Tarif berhasil ditambahkan.');
    }

    public function edit(Tarif $tarif)
    {
        $layanan = Layanan::where('status', 'aktif')->get();
        return view('admin.master.tarif.edit', compact('tarif', 'layanan'));
    }

    public function update(Request $request, Tarif $tarif)
    {
        $validated = $request->validate([
            'layanan_id'    => 'required|exists:layanans,id',
            'tujuan_negara' => 'required|string|max:100',
            'berat_min'     => 'required|numeric|min:0',
            'berat_max'     => 'required|numeric|gt:berat_min',
            'harga_per_kg'  => 'required|numeric|min:0',
            'harga_minimal' => 'required|numeric|min:0',
            'estimasi_hari' => 'required|integer|min:1',
            'status'        => 'required|in:aktif,nonaktif',
        ]);

        $tarif->update($validated);

        return redirect()->route('admin.master.tarif.index')
            ->with('success', 'Tarif berhasil diperbarui.');
    }

    public function destroy(Tarif $tarif)
    {
        $tarif->delete();
        return redirect()->route('admin.master.tarif.index')
            ->with('success', 'Tarif berhasil dihapus.');
    }
}