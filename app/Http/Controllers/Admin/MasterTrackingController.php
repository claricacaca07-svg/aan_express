<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Tracking;
use App\Models\Resi;
use Illuminate\Http\Request;

class MasterTrackingController extends Controller
{
    public function index(Request $request)
    {
        $query = Tracking::with('resi');

        if ($request->filled('resi')) {
            $query->whereHas('resi', fn($q) => $q->where('kode_resi', 'like', '%' . $request->resi . '%'));
        }

        $tracking = $query->orderByDesc('waktu')->paginate(30);
        return view('admin.master.tracking.index', compact('tracking'));
    }

    public function create()
    {
        $resi = Resi::orderByDesc('created_at')->get();
        return view('admin.master.tracking.create', compact('resi'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'resi_id'    => 'required|exists:resis,id',
            'status'     => 'required|in:pending,pickup,in_transit,arrived,out_for_delivery,delivered,failed,returned',
            'lokasi'     => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'waktu'      => 'required|date',
        ]);

        Tracking::create($validated);

        // Update status resi
        $resi = Resi::find($validated['resi_id']);
        $resi->update(['status' => $validated['status']]);

        return redirect()->route('admin.master.tracking.index')
            ->with('success', 'Tracking berhasil ditambahkan.');
    }

    public function edit(Tracking $tracking)
    {
        $resi = Resi::orderByDesc('created_at')->get();
        return view('admin.master.tracking.edit', compact('tracking', 'resi'));
    }

    public function update(Request $request, Tracking $tracking)
    {
        $validated = $request->validate([
            'status'     => 'required|in:pending,pickup,in_transit,arrived,out_for_delivery,delivered,failed,returned',
            'lokasi'     => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'waktu'      => 'required|date',
        ]);

        $tracking->update($validated);

        return redirect()->route('admin.master.tracking.index')
            ->with('success', 'Tracking berhasil diperbarui.');
    }

    public function destroy(Tracking $tracking)
    {
        $tracking->delete();
        return redirect()->route('admin.master.tracking.index')
            ->with('success', 'Tracking berhasil dihapus.');
    }
}