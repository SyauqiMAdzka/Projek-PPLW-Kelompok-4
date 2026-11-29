<?php

namespace App\Http\Controllers;

use App\Models\KategoriBarang;

class KategoriBarangController extends Controller
{
    public function index()
    {
        $kategori = KategoriBarang::orderBy('nama_kategori')->get();

        return view('admin.kategori.index', compact('kategori'));
    }
}
