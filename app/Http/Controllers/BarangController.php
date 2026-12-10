<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailPeminjaman;
use App\Models\KategoriBarang;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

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
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategori_barang,id'],
            'kode_barang' => ['required', 'string', 'max:30', 'unique:barang,kode_barang'],
            'nama_barang' => ['required', 'string', 'max:100'],
            'stok_total' => ['required', 'integer', 'min:0'],
            'kondisi' => ['required', 'string', 'max:30'],
        ]);

        Barang::create([
            'kategori_id' => $validated['kategori_id'],
            'kode_barang' => $validated['kode_barang'],
            'nama_barang' => $validated['nama_barang'],
            'stok_total' => $validated['stok_total'],
            'stok_tersedia' => $validated['stok_total'],
            'kondisi' => $validated['kondisi'],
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
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategori_barang,id'],
            'kode_barang' => ['required', 'string', 'max:30', 'unique:barang,kode_barang,'.$id.',id'],
            'nama_barang' => ['required', 'string', 'max:100'],
            'stok_total' => ['required', 'integer', 'min:0'],
            'kondisi' => ['required', 'string', 'max:30'],
        ]);

        $jumlahDipinjam = $barang->stok_total - $barang->stok_tersedia;
        $stokTersediaBaru = $validated['stok_total'] - $jumlahDipinjam;

        if ($stokTersediaBaru < 0) {
            return back()
                ->withInput()
                ->withErrors([
                    'stok_total' => 'Stok total tidak boleh lebih kecil dari jumlah barang yang sedang dipinjam.',
                ]);
        }

        $barang->update([
            'kategori_id' => $validated['kategori_id'],
            'kode_barang' => $validated['kode_barang'],
            'nama_barang' => $validated['nama_barang'],
            'stok_total' => $validated['stok_total'],
            'stok_tersedia' => $stokTersediaBaru,
            'kondisi' => $validated['kondisi'],
        ]);

        return redirect()
            ->route('barang.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);

        if (DetailPeminjaman::where('barang_id', $id)->exists()) {
            return redirect()
                ->route('barang.index')
                ->with('error', 'Barang tidak dapat dihapus karena sudah memiliki riwayat peminjaman.');
        }

        try {
            $barang->delete();

            return redirect()
                ->route('barang.index')
                ->with('success', 'Barang berhasil dihapus.');
        } catch (QueryException $exception) {
            return redirect()
                ->route('barang.index')
                ->with('error', 'Barang tidak dapat dihapus karena masih digunakan pada data lain.');
        }
    }
}
