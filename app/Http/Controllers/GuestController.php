<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Ruangan;

class GuestController extends Controller
{
    public function dashboard()
    {
        return view('guest.dashboard');
    }

    public function barang()
    {
        $barang = Barang::with('kategori')
            ->orderBy('nama_barang')
            ->paginate(15);

        return view('guest.barang', compact('barang'));
    }

    public function ruangan()
    {
        $ruangan = Ruangan::where('status', 'Aktif')
            ->orderBy('nama_ruangan')
            ->paginate(15);

        return view('guest.ruangan', compact('ruangan'));
    }
}
