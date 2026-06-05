<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class MasterNotifikasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Notifikasi::query();

        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        $notifikasi = $query->orderByDesc('created_at')->paginate(20);
        return view('admin.master.notifikasi.index', compact('notifikasi'));
    }

    public function create()
    {
        return view('admin.master.notifikasi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'      => 'required|string|max:255',
            'pesan'      => 'required|string',
            'tipe'       => 'required|in:info,warning,success,error',
            'target'     => 'required|in:all,admin,pelanggan,kurir',
            'is_broadcast' => 'boolean',
        ]);

        Notifikasi::create($validated);

        return redirect()->route('admin.master.notifikasi.index')
            ->with('success', 'Notifikasi berhasil dibuat.');
    }

    public function markAsRead(Notifikasi $notifikasi)
    {
        $notifikasi->update(['dibaca' => true, 'dibaca_at' => now()]);
        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllRead()
    {
        Notifikasi::where('dibaca', false)->update(['dibaca' => true, 'dibaca_at' => now()]);
        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function destroy(Notifikasi $notifikasi)
    {
        $notifikasi->delete();
        return redirect()->route('admin.master.notifikasi.index')
            ->with('success', 'Notifikasi berhasil dihapus.');
    }
}