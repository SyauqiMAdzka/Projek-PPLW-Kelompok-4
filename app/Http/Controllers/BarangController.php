<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\KategoriBarang;
use Illuminate\Database\QueryException;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($validated['q'] ?? '');
        $barangQuery = Barang::with('kategori');

        if ($search !== '') {
            $pattern = '%'.strtolower($search).'%';
            $barangQuery->where(function ($query) use ($pattern) {
                $query->whereRaw('LOWER(kode_barang) LIKE ?', [$pattern])
                    ->orWhereRaw('LOWER(nama_barang) LIKE ?', [$pattern])
                    ->orWhereHas('kategori', fn ($kategori) => $kategori->whereRaw('LOWER(nama_kategori) LIKE ?', [$pattern]));
            });
        }

        $barang = $barangQuery->orderBy('nama_barang')
            ->paginate(10)
            ->withQueryString();

        return view('admin.barang.index', compact('barang', 'search'));
    }
    public function create()
{
    $kategori = KategoriBarang::orderBy('nama_kategori')->get();

    return view('admin.barang.create', compact('kategori'));
}

public function show($id)
{
    $barang = Barang::with('kategori')->findOrFail($id);

    return view('admin.barang.show', compact('barang'));
}

public function store(Request $request)
{
    $request->validate([
        'kategori_id' => 'required|exists:kategori_barang,id',
        'kode_barang' => 'required|string|max:30|unique:barang,kode_barang',
        'nama_barang' => 'required|string|max:100',
        'stok_total' => 'required|integer|min:0',
        'kondisi' => 'required|string|max:30',
    ]);

    Barang::create([
        'kategori_id' => $request->kategori_id,
        'kode_barang' => $request->kode_barang,
        'nama_barang' => $request->nama_barang,
        'stok_total' => $request->stok_total,
        'stok_tersedia' => $request->stok_total,
        'kondisi' => $request->kondisi,
    ]);

    return redirect()
        ->route('barang.index')
        ->with('success', 'Barang berhasil ditambahkan.');
}

public function edit($id)
{
    $barang = Barang::findOrFail($id);

    $kategori = KategoriBarang::orderBy('nama_kategori')->get();

    return view('admin.barang.edit', compact('barang', 'kategori'));
}

public function update(Request $request, $id)
{
    $barang = Barang::findOrFail($id);

    $request->validate([
        'kategori_id' => 'required|exists:kategori_barang,id',
        'kode_barang' => 'required|string|max:30|unique:barang,kode_barang,' . $id . ',id',
        'nama_barang' => 'required|string|max:100',
        'stok_total' => 'required|integer|min:0',
        'kondisi' => 'required|string|max:30',
    ]);

    // Hitung jumlah barang yang sedang dipinjam
    $jumlahDipinjam = $barang->stok_total - $barang->stok_tersedia;

    // Stok tersedia baru
    $stokTersediaBaru = $request->stok_total - $jumlahDipinjam;

    if ($stokTersediaBaru < 0) {
        return back()
            ->withInput()
            ->withErrors([
                'stok_total' => 'Stok total tidak boleh lebih kecil dari jumlah barang yang sedang dipinjam.'
            ]);
    }

    $barang->update([
        'kategori_id' => $request->kategori_id,
        'kode_barang' => $request->kode_barang,
        'nama_barang' => $request->nama_barang,
        'stok_total' => $request->stok_total,
        'stok_tersedia' => $stokTersediaBaru,
        'kondisi' => $request->kondisi,
    ]);

    return redirect()
        ->route('barang.index')
        ->with('success', 'Data barang berhasil diperbarui.');
}
public function destroy($id)
{
    $barang = Barang::findOrFail($id);

    // Periksa apakah barang sudah pernah digunakan dalam peminjaman
    $pernahDipinjam = \App\Models\DetailPeminjaman::where(
        'barang_id',
        $id
    )->exists();

    if ($pernahDipinjam) {
        return redirect()
            ->route('barang.index')
            ->with('error', 'Barang tidak dapat dihapus karena sudah memiliki riwayat peminjaman.');
    }

    try {
        $barang->delete();

        return redirect()
            ->route('barang.index')
            ->with('success', 'Barang berhasil dihapus.');

    } catch (QueryException $e) {
        return redirect()
            ->route('barang.index')
            ->with('error', 'Barang tidak dapat dihapus karena masih digunakan pada data lain.');
    }
}
}
