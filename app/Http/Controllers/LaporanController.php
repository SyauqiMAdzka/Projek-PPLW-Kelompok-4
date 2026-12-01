<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function inventaris()
    {
        $laporan = DB::table('barang as b')
            ->join('kategori_barang as k', 'k.id', '=', 'b.kategori_id')
            ->leftJoin('detail_peminjaman as dp', 'dp.barang_id', '=', 'b.id')
            ->leftJoin('peminjaman as p', function ($join) {
                $join->on('p.id', '=', 'dp.peminjaman_id')
                    ->whereIn('p.status', ['Disetujui', 'Diproses', 'Selesai']);
            })
            ->select([
                'b.id',
                'b.kode_barang',
                'b.nama_barang',
                'b.stok_total',
                'b.stok_tersedia',
                'k.nama_kategori',
            ])
            ->selectRaw('COUNT(DISTINCT p.id) AS jumlah_peminjaman')
            ->selectRaw('COALESCE(SUM(CASE WHEN p.id IS NOT NULL THEN dp.jumlah ELSE 0 END), 0) AS total_barang_diminta')
            ->groupBy(
                'b.id',
                'b.kode_barang',
                'b.nama_barang',
                'b.stok_total',
                'b.stok_tersedia',
                'k.nama_kategori'
            )
            ->orderByDesc('total_barang_diminta')
            ->orderBy('b.nama_barang')
            ->paginate(15);

        return view('admin.laporan.inventaris', compact('laporan'));
    }
}
