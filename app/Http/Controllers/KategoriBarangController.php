<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KategoriBarang;
use App\Models\Barang;

class KategoriBarangController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($validated['q'] ?? '');
        $kategoriQuery = KategoriBarang::query();

        if ($search !== '') {
            $pattern = '%'.strtolower($search).'%';
            $kategoriQuery->where(function ($query) use ($pattern) {
                $query->whereRaw('LOWER(nama_kategori) LIKE ?', [$pattern])
                    ->orWhereRaw('LOWER(deskripsi) LIKE ?', [$pattern]);
            });
        }

        $kategori = $kategoriQuery->orderBy('nama_kategori')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kategori.index', compact('kategori', 'search'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function show($id)
    {
        $kategori = KategoriBarang::with('barang')->findOrFail($id);

        return view('admin.kategori.show', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_barang,nama_kategori',
            'deskripsi' => 'nullable|string'
        ]);

        KategoriBarang::create([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi
        ]);

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori barang berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kategori = KategoriBarang::findOrFail($id);

        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $kategori = KategoriBarang::findOrFail($id);

        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_barang,nama_kategori,' . $id,
            'deskripsi' => 'nullable|string'
        ]);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi
        ]);

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori barang berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kategori = KategoriBarang::findOrFail($id);

        if (Barang::where('kategori_id', $kategori->id)->exists()) {
            return redirect()
                ->route('kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh data barang.');
        }

        $kategori->delete();

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori barang berhasil dihapus.');
    }
}
