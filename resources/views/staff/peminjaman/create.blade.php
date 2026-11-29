@extends('layout')

@section('title', 'Ajukan Peminjaman')

@section('navbar-color', 'bg-success')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Ajukan Peminjaman Barang</h3>
    <a href="{{ route('staff.peminjaman.index') }}" class="btn btn-outline-secondary btn-sm">Riwayat</a>
</div>

<form action="{{ route('staff.peminjaman.store') }}" method="POST" id="form-peminjaman">
    @csrf

    <div class="row mb-3">
        <div class="col-md-6">
            <label for="tanggal_pinjam" class="form-label">Tanggal Peminjaman</label>
            <input type="date" class="form-control" id="tanggal_pinjam" name="tanggal_pinjam"
                   value="{{ old('tanggal_pinjam') }}" required>
        </div>
        <div class="col-md-6">
            <label for="tanggal_kembali" class="form-label">Rencana Tanggal Kembali</label>
            <input type="date" class="form-control" id="tanggal_kembali" name="tanggal_kembali"
                   value="{{ old('tanggal_kembali') }}" required>
        </div>
    </div>

    <div class="mb-3">
        <label for="keperluan" class="form-label">Keperluan</label>
        <textarea class="form-control" id="keperluan" name="keperluan" rows="3"
                  required>{{ old('keperluan') }}</textarea>
    </div>

    <h5>Barang yang Dipinjam</h5>
    <div id="detail-barang">
        @php
            $oldBarang = old('barang', [['barang_id' => '', 'jumlah' => 1]]);
        @endphp

        @foreach($oldBarang as $index => $detail)
            <div class="row g-2 align-items-end mb-2 detail-row">
                <div class="col-md-8">
                    <label class="form-label">Barang</label>
                    <select class="form-select" name="barang[{{ $index }}][barang_id]" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach($barang as $item)
                            <option value="{{ $item->id }}"
                                @selected((string) ($detail['barang_id'] ?? '') === (string) $item->id)>
                                {{ $item->nama_barang }} (Stok tersedia: {{ $item->stok_tersedia }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" class="form-control" min="1"
                           name="barang[{{ $index }}][jumlah]"
                           value="{{ $detail['jumlah'] ?? 1 }}" required>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-outline-danger remove-detail" aria-label="Hapus barang">&times;</button>
                </div>
            </div>
        @endforeach
    </div>

    <button type="button" class="btn btn-outline-success btn-sm mb-3" id="tambah-detail">
        + Tambah Barang
    </button>

    <div class="d-grid">
        <button type="submit" class="btn btn-success">Kirim Pengajuan</button>
    </div>
</form>

<template id="template-detail">
    <div class="row g-2 align-items-end mb-2 detail-row">
        <div class="col-md-8">
            <label class="form-label">Barang</label>
            <select class="form-select" required>
                <option value="">-- Pilih Barang --</option>
                @foreach($barang as $item)
                    <option value="{{ $item->id }}">{{ $item->nama_barang }} (Stok tersedia: {{ $item->stok_tersedia }})</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Jumlah</label>
            <input type="number" class="form-control" min="1" value="1" required>
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-outline-danger remove-detail" aria-label="Hapus barang">&times;</button>
        </div>
    </div>
</template>

<script>
    const container = document.getElementById('detail-barang');
    const template = document.getElementById('template-detail');

    document.getElementById('tambah-detail').addEventListener('click', () => {
        const index = container.querySelectorAll('.detail-row').length;
        const row = template.content.firstElementChild.cloneNode(true);
        row.querySelector('select').name = `barang[${index}][barang_id]`;
        row.querySelector('input').name = `barang[${index}][jumlah]`;
        container.appendChild(row);
    });

    container.addEventListener('click', (event) => {
        if (event.target.classList.contains('remove-detail') && container.querySelectorAll('.detail-row').length > 1) {
            event.target.closest('.detail-row').remove();
        }
    });
</script>
@endsection
