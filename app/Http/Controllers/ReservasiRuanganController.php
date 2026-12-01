<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Ruangan;
use App\Models\ReservasiRuangan;
use App\Models\PersetujuanReservasi;

class ReservasiRuanganController extends Controller
{
    // Menampilkan reservasi milik Staff
    public function index()
    {
        $reservasi = ReservasiRuangan::with('ruangan')
            ->where('user_id', Auth::id())
            ->orderByDesc('tanggal')
            ->get();

        return view('staff.reservasi.index', compact('reservasi'));
    }

    // Menampilkan form reservasi
    public function create()
    {
        $ruangan = Ruangan::where('status', 'Aktif')
            ->orderBy('nama_ruangan')
            ->get();

        return view('staff.reservasi.create', compact('ruangan'));
    }

    // Menyimpan pengajuan reservasi
    public function store(Request $request)
    {
        $request->validate([
            'ruangan_id' => 'required|exists:ruangan,id',
            'tanggal' => 'required|date|after_or_equal:today',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'keperluan' => 'required|string|max:1000',
        ]);

        try {
            DB::transaction(function () use ($request) {

                // Kunci data ruangan selama pemeriksaan jadwal
                $ruangan = Ruangan::where('id', $request->ruangan_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($ruangan->status !== 'Aktif') {
                    throw new \Exception('Ruangan sedang tidak aktif.');
                }

                // Periksa apakah jadwal sudah digunakan
                $bentrok = ReservasiRuangan::where(
                    'ruangan_id',
                    $request->ruangan_id
                )
                ->whereDate('tanggal', $request->tanggal)
                ->whereIn('status', ['Menunggu', 'Disetujui'])
                ->where('jam_mulai', '<', $request->jam_selesai)
                ->where('jam_selesai', '>', $request->jam_mulai)
                ->exists();

                if ($bentrok) {
                    throw new \Exception(
                        'Jadwal ruangan sudah digunakan. Silakan pilih waktu lain.'
                    );
                }

                $reservasi = new ReservasiRuangan();

                $reservasi->user_id = Auth::id();
                $reservasi->ruangan_id = $request->ruangan_id;
                $reservasi->tanggal = $request->tanggal;
                $reservasi->jam_mulai = $request->jam_mulai;
                $reservasi->jam_selesai = $request->jam_selesai;
                $reservasi->keperluan = $request->keperluan;
                $reservasi->status = 'Menunggu';
                $reservasi->created_at = now();

                $reservasi->save();
            });

            return redirect()
                ->route('staff.reservasi.index')
                ->with('success', 'Pengajuan reservasi berhasil dikirim.');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }


// Menampilkan semua pengajuan reservasi untuk Admin
public function adminIndex()
{
    $reservasi = ReservasiRuangan::with(['user', 'ruangan'])
        ->orderByDesc('created_at')
        ->get();

    return view('admin.reservasi.index', compact('reservasi'));
}

// Menampilkan detail pengajuan reservasi
public function adminShow($id)
{
    $reservasi = ReservasiRuangan::with(['user', 'ruangan'])
        ->findOrFail($id);

    return view('admin.reservasi.show', compact('reservasi'));
}

// Memproses keputusan Admin
public function keputusan(Request $request, $id)
{
    $request->validate([
        'keputusan' => 'required|in:Disetujui,Ditolak',
        'catatan' => 'nullable|string|max:1000',
    ]);

    try {
        DB::transaction(function () use ($request, $id) {

            $reservasi = ReservasiRuangan::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            // Hanya pengajuan Menunggu yang bisa diproses
            if ($reservasi->status !== 'Menunggu') {
                throw new \Exception(
                    'Pengajuan ini sudah pernah diproses.'
                );
            }

            // Simpan keputusan Admin
            $persetujuan = new PersetujuanReservasi();

            $persetujuan->reservasi_id = $reservasi->id;
            $persetujuan->admin_id = Auth::id();
            $persetujuan->keputusan = $request->keputusan;
            $persetujuan->catatan = $request->catatan;
            $persetujuan->diproses_at = now();

            $persetujuan->save();

            // Perbarui status reservasi
            $reservasi->status = $request->keputusan;
            $reservasi->save();
        });

        return redirect()
            ->route('admin.reservasi.index')
            ->with('success', 'Keputusan reservasi berhasil disimpan.');

    } catch (\Exception $e) {
        return back()->with('error', $e->getMessage());
    }
}

}
