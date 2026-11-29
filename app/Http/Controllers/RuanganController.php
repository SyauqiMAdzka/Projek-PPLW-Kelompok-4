<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ruangan;
use Illuminate\Database\QueryException;

class RuanganController extends Controller
{
    public function index()
    {
        $ruangan = Ruangan::orderBy('kode_ruangan')->get();

        return view('admin.ruangan.index', compact('ruangan'));
    }

    public function create()
    {
        return view('admin.ruangan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_ruangan' => 'required|string|max:30|unique:ruangan,kode_ruangan',
            'nama_ruangan' => 'required|string|max:100',
            'lokasi' => 'required|string|max:100',
            'kapasitas' => 'required|integer|min:1',
            'fasilitas' => 'nullable|string',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        Ruangan::create([
            'kode_ruangan' => $request->kode_ruangan,
            'nama_ruangan' => $request->nama_ruangan,
            'lokasi' => $request->lokasi,
            'kapasitas' => $request->kapasitas,
            'fasilitas' => $request->fasilitas,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('ruangan.index')
            ->with('success', 'Data ruangan berhasil ditambahkan.');
    }
    public function edit($id)
{
    $ruangan = Ruangan::findOrFail($id);

    return view('admin.ruangan.edit', compact('ruangan'));
}

public function update(Request $request, $id)
{
    $ruangan = Ruangan::findOrFail($id);

    $request->validate([
        'kode_ruangan' => 'required|string|max:30|unique:ruangan,kode_ruangan,' . $id . ',id',
        'nama_ruangan' => 'required|string|max:100',
        'lokasi' => 'required|string|max:100',
        'kapasitas' => 'required|integer|min:1',
        'fasilitas' => 'nullable|string',
        'status' => 'required|in:Aktif,Tidak Aktif',
    ]);

    $ruangan->update([
        'kode_ruangan' => $request->kode_ruangan,
        'nama_ruangan' => $request->nama_ruangan,
        'lokasi' => $request->lokasi,
        'kapasitas' => $request->kapasitas,
        'fasilitas' => $request->fasilitas,
        'status' => $request->status,
    ]);

    return redirect()
        ->route('ruangan.index')
        ->with('success', 'Data ruangan berhasil diperbarui.');
}
public function destroy($id)
{
    $ruangan = Ruangan::findOrFail($id);

    // Periksa apakah ruangan pernah digunakan untuk reservasi
    $pernahDireservasi = \App\Models\ReservasiRuangan::where(
        'ruangan_id',
        $id
    )->exists();

    if ($pernahDireservasi) {
        return redirect()
            ->route('ruangan.index')
            ->with('error', 'Ruangan tidak dapat dihapus karena sudah memiliki riwayat reservasi.');
    }

    try {
        $ruangan->delete();

        return redirect()
            ->route('ruangan.index')
            ->with('success', 'Data ruangan berhasil dihapus.');

    } catch (QueryException $e) {
        return redirect()
            ->route('ruangan.index')
            ->with('error', 'Ruangan tidak dapat dihapus karena masih digunakan pada data lain.');
    }
}
}
