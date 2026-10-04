<?php
namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- Ini solusi untuk mengatasi error "Auth not found"

class BarangController extends Controller
{
    // READ: Menampilkan daftar barang (Bisa diakses Admin dan Staff)
    public function index()
    {
        $barang = Barang::all();
        return view('barang.index', compact('barang'));
    }

    // CREATE: Menampilkan form tambah (Hanya Admin)
    public function create()
    {
        if (Auth::user()->role->nama_role !== 'Admin') {
            return redirect()->route('barang.index')->withErrors('Akses Ditolak: Hanya Admin yang bisa menambah barang.');
        }
        return view('barang.create');
    }

    // STORE: Menyimpan data barang baru (Hanya Admin)
    public function store(Request $request)
    {
        if (Auth::user()->role->nama_role !== 'Admin') {
            return redirect()->route('barang.index')->withErrors('Akses Ditolak.');
        }

        $data = $request->validate([
            'kode_barang' => 'required|unique:barang',
            'nama_barang' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required'
        ]);

        Barang::create($data);
        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambah');
    }

    // EDIT: Menampilkan form ubah data (Hanya Admin)
    public function edit(Barang $barang)
    {
        if (Auth::user()->role->nama_role !== 'Admin') {
            return redirect()->route('barang.index')->withErrors('Akses Ditolak: Hanya Admin yang bisa mengedit barang.');
        }
        return view('barang.edit', compact('barang')); // Pastikan kamu sudah membuat file resources/views/barang/edit.blade.php
    }

    // UPDATE: Menyimpan perubahan data barang (Hanya Admin)
    public function update(Request $request, Barang $barang)
    {
        if (Auth::user()->role->nama_role !== 'Admin') {
            return redirect()->route('barang.index')->withErrors('Akses Ditolak.');
        }

        $data = $request->validate([
            'kode_barang' => 'required|unique:barang,kode_barang,' . $barang->id,
            'nama_barang' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required'
        ]);

        $barang->update($data);
        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    // DESTROY: Menghapus barang (Hanya Admin)
    public function destroy(Barang $barang)
    {
        if (Auth::user()->role->nama_role !== 'Admin') {
            return redirect()->route('barang.index')->withErrors('Akses Ditolak.');
        }

        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus.');
    }
}