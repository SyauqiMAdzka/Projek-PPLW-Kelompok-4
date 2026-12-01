@extends('layout')

@section('title', 'Detail Ruangan')

@section('content')
<a href="{{ route('ruangan.index') }}" class="btn btn-outline-secondary btn-sm mb-3">Kembali ke Daftar Ruangan</a>
<h3>Detail Ruangan</h3>

<dl class="row">
    <dt class="col-sm-3">Kode</dt><dd class="col-sm-9">{{ $ruangan->kode_ruangan }}</dd>
    <dt class="col-sm-3">Nama</dt><dd class="col-sm-9">{{ $ruangan->nama_ruangan }}</dd>
    <dt class="col-sm-3">Lokasi</dt><dd class="col-sm-9">{{ $ruangan->lokasi }}</dd>
    <dt class="col-sm-3">Kapasitas</dt><dd class="col-sm-9">{{ $ruangan->kapasitas }} orang</dd>
    <dt class="col-sm-3">Fasilitas</dt><dd class="col-sm-9">{{ $ruangan->fasilitas ?: '-' }}</dd>
    <dt class="col-sm-3">Status</dt><dd class="col-sm-9">{{ $ruangan->status }}</dd>
    <dt class="col-sm-3">Jumlah reservasi</dt><dd class="col-sm-9">{{ $ruangan->reservasi_ruangan_count }}</dd>
</dl>
@endsection
