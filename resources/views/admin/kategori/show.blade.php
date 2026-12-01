@extends('layout')

@section('title', 'Detail Kategori')

@section('content')
<a href="{{ route('kategori.index') }}" class="btn btn-outline-secondary btn-sm mb-3">Kembali ke Daftar Kategori</a>
<h3>Detail Kategori</h3>
<p><strong>Nama:</strong> {{ $kategori->nama_kategori }}</p>
<p><strong>Deskripsi:</strong> {{ $kategori->deskripsi ?: '-' }}</p>

<h4 class="mt-4">Barang dalam kategori</h4>
<ul>
    @forelse($kategori->barang as $barang)
        <li><a href="{{ route('barang.show', $barang->id) }}">{{ $barang->nama_barang }}</a></li>
    @empty
        <li>Belum ada barang dalam kategori ini.</li>
    @endforelse
</ul>
@endsection
