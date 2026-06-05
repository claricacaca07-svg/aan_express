<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Resi;
use Illuminate\Http\Request;

class MasterResiController extends Controller
{
    public function index(Request $request)
    {
        $query = Resi::with('pengiriman');

        if ($request->filled('search')) {
            $query->where('kode_resi', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $resi = $query->orderByDesc('created_at')->paginate(20);
        return view('admin.master.resi.index', compact('resi'));
    }

    public function show(Resi $resi)
    {
        $resi->load(['pengiriman', 'tracking']);
        return view('admin.master.resi.show', compact('resi'));
    }

    public function update(Request $request, Resi $resi)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,pickup,transit,delivered,cancelled',
        ]);

        $resi->update($validated);

        return back()->with('success', 'Status resi berhasil diperbarui.');
    }

    public function destroy(Resi $resi)
    {
        $resi->delete();
        return redirect()->route('admin.master.resi.index')
            ->with('success', 'Resi berhasil dihapus.');
    }

    /**
     * Public tracking page (no auth required).
     */
    public function track(Request $request)
    {
        $resi = null;
        if ($request->filled('kode')) {
            $resi = Resi::with(['pengiriman', 'tracking'])
                ->where('kode_resi', $request->kode)
                ->first();
        }
        return view('tracking', compact('resi'));
    }
}