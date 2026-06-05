<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\RuteDistrik;
use Illuminate\Http\Request;

class MasterRuteDistrikController extends Controller
{
    public function index(Request $request)
    {
        $query = RuteDistrik::query();

        if ($request->filled('negara')) {
            $query->where('negara_tujuan', $request->negara);
        }

        $rute = $query->orderBy('negara_tujuan')->orderBy('kota_tujuan')->paginate(20);
        return view('admin.master.rute-distrik.index', compact('rute'));
    }

    public function create()
    {
        return view('admin.master.rute-distrik.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'negara_tujuan'   => 'required|string|max:100',
            'kota_tujuan'     => 'required|string|max:100',
            'kode_pos'        => 'nullable|string|max:20',
            'distrik'         => 'nullable|string|max:255',
            'zona'            => 'required|string|max:50',
            'estimasi_hari'   => 'required|integer|min:1',
            'keterangan'      => 'nullable|string',
            'status'          => 'required|in:aktif,nonaktif',
        ]);

        RuteDistrik::create($validated);

        return redirect()->route('admin.master.rute-distrik.index')
            ->with('success', 'Rute distrik berhasil ditambahkan.');
    }

    public function edit(RuteDistrik $ruteDistrik)
    {
        return view('admin.master.rute-distrik.edit', compact('ruteDistrik'));
    }

    public function update(Request $request, RuteDistrik $ruteDistrik)
    {
        $validated = $request->validate([
            'negara_tujuan' => 'required|string|max:100',
            'kota_tujuan'   => 'required|string|max:100',
            'kode_pos'      => 'nullable|string|max:20',
            'distrik'       => 'nullable|string|max:255',
            'zona'          => 'required|string|max:50',
            'estimasi_hari' => 'required|integer|min:1',
            'keterangan'    => 'nullable|string',
            'status'        => 'required|in:aktif,nonaktif',
        ]);

        $ruteDistrik->update($validated);

        return redirect()->route('admin.master.rute-distrik.index')
            ->with('success', 'Rute distrik berhasil diperbarui.');
    }

    public function destroy(RuteDistrik $ruteDistrik)
    {
        $ruteDistrik->delete();
        return redirect()->route('admin.master.rute-distrik.index')
            ->with('success', 'Rute distrik berhasil dihapus.');
    }
}