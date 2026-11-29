<?php
namespace App\Http\Controllers;

use App\Models\Barang;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::with('kategori')->get();

        return view('admin.barang.index', compact('barang'));
    }
}
