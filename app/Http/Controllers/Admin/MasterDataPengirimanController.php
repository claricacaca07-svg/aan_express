<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Pengiriman;
use App\Models\Agen;
use App\Models\Layanan;
use App\Models\Tarif;
use Illuminate\Http\Request;

class MasterPengirimanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengiriman::with(['resi', 'agen', 'layanan']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('resi', fn($q) => $q->where('kode_resi', 'like', "%{$search}%"))
                  ->orWhere('nama_pengirim', 'like', "%{$search}%")
                  ->orWhere('nama_penerima', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengiriman = $query->orderByDesc('created_at')->paginate(20);

        return view('admin.master.pengiriman.index', compact('pengiriman'));
    }

    public function create()
    {
        $agen    = Agen::where('status', 'aktif')->get();
        $layanan = Layanan::where('status', 'aktif')->get();
        return view('admin.master.pengiriman.create', compact('agen', 'layanan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pengirim'   => 'required|string|max:255',
            'nama_penerima'   => 'required|string|max:255',
            'alamat_penerima' => 'required|string',
            'tujuan_negara'   => 'required|string|max:100',
            'tujuan_kota'     => 'required|string|max:100',
            'berat'           => 'required|numeric|min:0.1',
            'layanan_id'      => 'required|exists:layanans,id',
            'agen_id'         => 'required|exists:agens,id',
            'catatan'         => 'nullable|string',
        ]);

        $pengiriman = Pengiriman::create(array_merge($validated, ['status' => 'pending']));

        // Auto-generate resi
        $pengiriman->resi()->create([
            'kode_resi' => 'AAN-' . strtoupper(substr($validated['tujuan_negara'], 0, 2)) . str_pad($pengiriman->id, 3, '0', STR_PAD_LEFT),
            'status'    => 'pending',
        ]);

        return redirect()->route('admin.master.pengiriman.index')
            ->with('success', 'Pengiriman berhasil ditambahkan.');
    }

    public function show(Pengiriman $pengiriman)
    {
        $pengiriman->load(['resi', 'agen', 'layanan', 'tracking']);
        return view('admin.master.pengiriman.show', compact('pengiriman'));
    }

    public function edit(Pengiriman $pengiriman)
    {
        $agen    = Agen::where('status', 'aktif')->get();
        $layanan = Layanan::where('status', 'aktif')->get();
        return view('admin.master.pengiriman.edit', compact('pengiriman', 'agen', 'layanan'));
    }

    public function update(Request $request, Pengiriman $pengiriman)
    {
        $validated = $request->validate([
            'nama_pengirim'   => 'required|string|max:255',
            'nama_penerima'   => 'required|string|max:255',
            'alamat_penerima' => 'required|string',
            'tujuan_negara'   => 'required|string|max:100',
            'tujuan_kota'     => 'required|string|max:100',
            'berat'           => 'required|numeric|min:0.1',
            'layanan_id'      => 'required|exists:layanans,id',
            'agen_id'         => 'required|exists:agens,id',
            'status'          => 'required|in:pending,pickup,transit,delivered,cancelled',
            'catatan'         => 'nullable|string',
        ]);

        $pengiriman->update($validated);

        return redirect()->route('admin.master.pengiriman.index')
            ->with('success', 'Pengiriman berhasil diperbarui.');
    }

    public function destroy(Pengiriman $pengiriman)
    {
        $pengiriman->delete();
        return redirect()->route('admin.master.pengiriman.index')
            ->with('success', 'Pengiriman berhasil dihapus.');
    }
}