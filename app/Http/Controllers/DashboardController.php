<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\ReservasiRuangan;
use App\Models\Ruangan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function adminIndex()
    {
        $stats = [
            'totalBarang' => Barang::count(),
            'totalUnit' => (int) Barang::sum('stok_total'),
            'stokTersedia' => (int) Barang::sum('stok_tersedia'),
            'stokHabis' => Barang::where('stok_tersedia', 0)->count(),
            'totalPeminjaman' => Peminjaman::count(),
            'peminjamanMenunggu' => Peminjaman::where('status', 'Menunggu')->count(),
            'totalReservasi' => ReservasiRuangan::count(),
            'reservasiMenunggu' => ReservasiRuangan::where('status', 'Menunggu')->count(),
            'totalRuangan' => Ruangan::count(),
            'ruanganAktif' => Ruangan::where('status', 'Aktif')->count(),
        ];
        $loanStatusCounts = Peminjaman::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->orderBy('status')
            ->get();
        $inventoryConditions = Barang::query()
            ->selectRaw('kondisi, COUNT(*) as total')
            ->groupBy('kondisi')
            ->orderBy('kondisi')
            ->get();
        $latestPeminjaman = Peminjaman::with(['user', 'detailPeminjaman.barang'])
            ->latest('tanggal_pengajuan')
            ->limit(5)
            ->get();
        $latestReservasi = ReservasiRuangan::with(['user', 'ruangan'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'loanStatusCounts',
            'inventoryConditions',
            'latestPeminjaman',
            'latestReservasi'
        ));
    }

    public function staffIndex()
    {
        $user = Auth::user();
        return view('dashboard.staff', compact('user'));
    }
}
