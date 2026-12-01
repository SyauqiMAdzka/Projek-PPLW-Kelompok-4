@extends('layout')

@section('title', 'Detail Barang')

@section('content')
<a href="{{ route('barang.index') }}" class="btn btn-outline-secondary btn-sm mb-3">Kembali ke Daftar Barang</a>
<h3>Detail Barang</h3>

<dl class="row">
    <dt class="col-sm-3">Kode</dt><dd class="col-sm-9">{{ $barang->kode_barang }}</dd>
    <dt class="col-sm-3">Nama</dt><dd class="col-sm-9">{{ $barang->nama_barang }}</dd>
    <dt class="col-sm-3">Kategori</dt><dd class="col-sm-9">{{ $barang->kategori->nama_kategori }}</dd>
    <dt class="col-sm-3">Stok total</dt><dd class="col-sm-9">{{ $barang->stok_total }}</dd>
    <dt class="col-sm-3">Stok tersedia</dt><dd class="col-sm-9">{{ $barang->stok_tersedia }}</dd>
    <dt class="col-sm-3">Kondisi</dt><dd class="col-sm-9">{{ $barang->kondisi }}</dd>
</dl>
@endsection
