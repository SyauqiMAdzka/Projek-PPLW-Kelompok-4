<?php

namespace App\Http\Controllers;

use App\Models\Pengadaan;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengadaanController extends Controller
{
    // Menampilkan daftar riwayat pengadaan
    public function index()
    {
        if (Auth::user()->role->nama_role === 'Admin') {
            $pengadaan = Pengadaan::with(['user', 'barang'])->latest()->paginate(10);
        } else {
            $pengadaan = Pengadaan::with(['user', 'barang'])
                ->where('user_id', Auth::id())
                ->latest()
                ->paginate(10);
        }

        return view('pengadaan.index', compact('pengadaan'));
    }

    // Form pengajuan pengadaan (Dijaga middleware role:Staff -> 403 jika bukan Staff)
    public function create()
    {
        $barang = Barang::orderBy('nama_barang')->get();
        return view('pengadaan.create', compact('barang'));
    }

    // Menyimpan pengajuan baru
    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barang,id',
            'jumlah'    => 'required|integer|min:1',
            'alasan'    => 'required|string',
        ]);

        Pengadaan::create([
            'user_id'   => Auth::id(),
            'barang_id' => $request->barang_id,
            'jumlah'    => $request->jumlah,
            'alasan'    => $request->alasan,
            'status'    => 'pending',
        ]);

        return redirect()->route('pengadaan.index')->with('success', 'Pengajuan berhasil dikirim.');
    }

    // Fungsi khusus Admin: Setujui dan tambah stok secara atomik
    public function approve($id)
    {
        $pengadaan = Pengadaan::findOrFail($id);

        if ($pengadaan->status === 'pending') {
            DB::transaction(function () use ($pengadaan) {
                $pengadaan->update(['status' => 'approved']);

                $barang = Barang::findOrFail($pengadaan->barang_id);
                $barang->increment('stok', $pengadaan->jumlah);
            });
        }

        return redirect()->route('pengadaan.index')->with('success', 'Pengajuan disetujui. Stok otomatis bertambah.');
    }

    // Fungsi khusus Admin: Tolak
    public function reject($id)
    {
        $pengadaan = Pengadaan::findOrFail($id);

        if ($pengadaan->status === 'pending') {
            $pengadaan->update(['status' => 'rejected']);
        }

        return redirect()->route('pengadaan.index')->with('success', 'Pengajuan ditolak.');
    }
}
