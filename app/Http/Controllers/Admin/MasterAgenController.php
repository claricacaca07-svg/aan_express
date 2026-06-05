<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Agen;
use Illuminate\Http\Request;

class MasterAgenController extends Controller
{
    public function index(Request $request)
    {
        $query = Agen::query();

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_agen', 'like', '%' . $request->search . '%');
        }

        $agen = $query->orderBy('nama')->paginate(20);
        return view('admin.master.agen.index', compact('agen'));
    }

    public function create()
    {
        return view('admin.master.agen.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'       => 'required|string|max:255',
            'kode_agen'  => 'required|string|max:20|unique:agens',
            'alamat'     => 'required|string',
            'kota'       => 'required|string|max:100',
            'provinsi'   => 'required|string|max:100',
            'telepon'    => 'required|string|max:20',
            'email'      => 'nullable|email|max:255',
            'pic'        => 'nullable|string|max:255',
            'status'     => 'required|in:aktif,nonaktif',
        ]);

        Agen::create($validated);

        return redirect()->route('admin.master.agen.index')
            ->with('success', 'Agen berhasil ditambahkan.');
    }

    public function show(Agen $agen)
    {
        $agen->load('pengiriman');
        return view('admin.master.agen.show', compact('agen'));
    }

    public function edit(Agen $agen)
    {
        return view('admin.master.agen.edit', compact('agen'));
    }

    public function update(Request $request, Agen $agen)
    {
        $validated = $request->validate([
            'nama'      => 'required|string|max:255',
            'kode_agen' => 'required|string|max:20|unique:agens,kode_agen,' . $agen->id,
            'alamat'    => 'required|string',
            'kota'      => 'required|string|max:100',
            'provinsi'  => 'required|string|max:100',
            'telepon'   => 'required|string|max:20',
            'email'     => 'nullable|email|max:255',
            'pic'       => 'nullable|string|max:255',
            'status'    => 'required|in:aktif,nonaktif',
        ]);

        $agen->update($validated);

        return redirect()->route('admin.master.agen.index')
            ->with('success', 'Agen berhasil diperbarui.');
    }

    public function destroy(Agen $agen)
    {
        $agen->delete();
        return redirect()->route('admin.master.agen.index')
            ->with('success', 'Agen berhasil dihapus.');
    }
}