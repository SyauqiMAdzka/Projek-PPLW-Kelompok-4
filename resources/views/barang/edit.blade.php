@extends('layouts.app')

@section('judul', 'Edit Barang')

@section('konten')
    <h2>Edit Data Barang</h2>
    <a href="{{ route('barang.index') }}">← Kembali ke Daftar Barang</a>
    <br><br>

    <form action="{{ route('barang.update', $barang->id) }}" method="POST" style="background: #f9f9f9; padding: 20px; border: 1px solid #ccc;">
        @csrf
        <!-- Direktif @method('PUT') wajib ada untuk proses Update (Ubah Data) di Laravel -->
        @method('PUT') 
        
        <div style="margin-bottom: 15px;">
            <label>Kode Barang:</label><br>
            <input type="text" name="kode_barang" value="{{ $barang->kode_barang }}" required style="width: 100%; padding: 8px;">
        </div>
        
        <div style="margin-bottom: 15px;">
            <label>Nama Barang:</label><br>
            <input type="text" name="nama_barang" value="{{ $barang->nama_barang }}" required style="width: 100%; padding: 8px;">
        </div>
        
        <div style="margin-bottom: 15px;">
            <label>Stok:</label><br>
            <input type="number" name="stok" value="{{ $barang->stok }}" min="0" required style="width: 100%; padding: 8px;">
        </div>
        
        <div style="margin-bottom: 15px;">
            <label>Kondisi:</label><br>
            <select name="kondisi" required style="width: 100%; padding: 8px;">
                <option value="Baru" {{ $barang->kondisi == 'Baru' ? 'selected' : '' }}>Baru</option>
                <option value="Bekas - Baik" {{ $barang->kondisi == 'Bekas - Baik' ? 'selected' : '' }}>Bekas - Baik</option>
                <option value="Rusak" {{ $barang->kondisi == 'Rusak' ? 'selected' : '' }}>Rusak</option>
            </select>
        </div>
        
        <button type="submit" style="padding: 10px 20px; background: blue; color: white; border: none; cursor: pointer;">Update Barang</button>
    </form>
@endsection