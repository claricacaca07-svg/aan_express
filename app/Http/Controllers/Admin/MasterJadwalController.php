<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Agen;
use App\Models\Kurir;
use Illuminate\Http\Request;

class MasterJadwalController extends Controller
{
    public function index(Request $request)
    {
        $query = Jadwal::with(['agen', 'kurir']);

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        } else {
            $query->whereDate('tanggal', today());
        }

        $jadwal = $query->orderBy('jam')->paginate(20);
        return view('admin.master.jadwal.index', compact('jadwal'));
    }

    public function create()
    {
        $agen  = Agen::where('status', 'aktif')->get();
        $kurir = Kurir::where('status', 'aktif')->get();
        return view('admin.master.jadwal.create', compact('agen', 'kurir'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis'      => 'required|in:pickup,delivery,transit',
            'tanggal'    => 'required|date',
            'jam'        => 'required|date_format:H:i',
            'agen_id'    => 'nullable|exists:agens,id',
            'kurir_id'   => 'nullable|exists:kurirs,id',
            'keterangan' => 'nullable|string',
            'status'     => 'required|in:scheduled,completed,cancelled',
        ]);

        Jadwal::create($validated);

        return redirect()->route('admin.master.jadwal.index')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Jadwal $jadwal)
    {
        $agen  = Agen::where('status', 'aktif')->get();
        $kurir = Kurir::where('status', 'aktif')->get();
        return view('admin.master.jadwal.edit', compact('jadwal', 'agen', 'kurir'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $validated = $request->validate([
            'jenis'      => 'required|in:pickup,delivery,transit',
            'tanggal'    => 'required|date',
            'jam'        => 'required|date_format:H:i',
            'agen_id'    => 'nullable|exists:agens,id',
            'kurir_id'   => 'nullable|exists:kurirs,id',
            'keterangan' => 'nullable|string',
            'status'     => 'required|in:scheduled,completed,cancelled',
        ]);

        $jadwal->update($validated);

        return redirect()->route('admin.master.jadwal.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();
        return redirect()->route('admin.master.jadwal.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }
}