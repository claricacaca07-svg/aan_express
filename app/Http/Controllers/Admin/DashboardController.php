<?php

namespace App\Http\Controllers;

use App\Models\Pengiriman;
use App\Models\Cabang;
use App\Models\Pembayaran;
use App\Models\Resi;
use App\Models\Jadwal;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Stat cards
        $totalPengiriman  = Pengiriman::count();
        $totalCabang      = Cabang::where('status', 'aktif')->count();
        $pendapatanBulan  = Pembayaran::whereMonth('created_at', now()->month)
                                      ->where('status', 'lunas')
                                      ->sum('jumlah');
        $totalPending     = Resi::where('status', 'pending')->count();

        // Jadwal hari ini
        $jadwalHariIni = Jadwal::whereDate('tanggal', today())
                               ->orderBy('jam')
                               ->take(5)
                               ->get();

        // Notifikasi terbaru
        $notifikasiTerbaru = Notifikasi::orderByDesc('created_at')
                                       ->take(5)
                                       ->get();

        // Grafik pengiriman mingguan
        $grafikMingguan = Pengiriman::select(
                DB::raw('DAYOFWEEK(created_at) as hari'),
                DB::raw('COUNT(*) as total')
            )
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->groupBy('hari')
            ->pluck('total', 'hari');

        // Rute populer
        $rutePopuler = Pengiriman::select('tujuan_negara', DB::raw('COUNT(*) as total'))
            ->groupBy('tujuan_negara')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        // Pengiriman terbaru
        $pengirimanTerbaru = Pengiriman::with(['resi', 'agen'])
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalPengiriman',
            'totalCabang',
            'pendapatanBulan',
            'totalPending',
            'jadwalHariIni',
            'notifikasiTerbaru',
            'grafikMingguan',
            'rutePopuler',
            'pengirimanTerbaru'
        ));
    }
}