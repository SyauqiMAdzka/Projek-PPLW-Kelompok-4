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

    <div class="mb-3">
        <label for="keperluan_preset" class="form-label">Keperluan</label>
        <select class="form-select" id="keperluan_preset" name="keperluan_preset" required>
            <option value="">-- Pilih keperluan --</option>
            @foreach($keperluanOptions as $option)
                <option value="{{ $option }}" @selected(old('keperluan_preset') === $option)>{{ $option }}</option>
            @endforeach
        </select>
        <div class="mt-2" id="keperluan-custom-wrapper" hidden>
            <label for="keperluan_custom" class="form-label">Jelaskan keperluan</label>
            <textarea class="form-control" id="keperluan_custom" name="keperluan_custom"
                      rows="3">{{ old('keperluan_custom') }}</textarea>
        </div>
    </div>

    <h5>Barang yang Dipinjam</h5>
    <p class="text-muted">Setiap barang memiliki jadwal pinjam dan kembali sendiri. Tanggal header pengajuan menjadi rentang seluruh jadwal.</p>
    <div id="detail-barang">
        @php
            $oldBarang = old('barang', [['barang_id' => '', 'jumlah' => 1]]);
        @endphp

        @foreach($oldBarang as $index => $detail)
            <div class="row g-2 align-items-end mb-3 detail-row" data-index="{{ $index }}">
                <div class="col-md-4">
                    <label class="form-label">Barang</label>
                    <select class="form-select" name="barang[{{ $index }}][barang_id]" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach($barang as $item)
                            <option value="{{ $item->id }}"
                                @selected((string) ($detail['barang_id'] ?? '') === (string) $item->id)>
                                {{ $item->kategori->nama_kategori }} - {{ $item->nama_barang }}
                                (Stok tersedia: {{ $item->stok_tersedia }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Jumlah</label>
                    <input type="number" class="form-control" min="1"
                           name="barang[{{ $index }}][jumlah]"
                           value="{{ $detail['jumlah'] ?? 1 }}" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tanggal pinjam</label>
                    <input type="date" class="form-control"
                           name="barang[{{ $index }}][tanggal_pinjam]"
                           value="{{ $detail['tanggal_pinjam'] ?? old('tanggal_pinjam') }}"
                           min="{{ now()->toDateString() }}" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tanggal kembali</label>
                    <input type="date" class="form-control"
                           name="barang[{{ $index }}][tanggal_kembali]"
                           value="{{ $detail['tanggal_kembali'] ?? old('tanggal_kembali') }}"
                           required>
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
    <div class="row g-2 align-items-end mb-3 detail-row">
        <div class="col-md-4">
            <label class="form-label">Barang</label>
            <select class="form-select" required>
                <option value="">-- Pilih Barang --</option>
                @foreach($barang as $item)
                    <option value="{{ $item->id }}">
                        {{ $item->kategori->nama_kategori }} - {{ $item->nama_barang }}
                        (Stok tersedia: {{ $item->stok_tersedia }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Jumlah</label>
            <input type="number" class="form-control" min="1" value="1" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Tanggal pinjam</label>
            <input type="date" class="form-control" min="{{ now()->toDateString() }}" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Tanggal kembali</label>
            <input type="date" class="form-control" required>
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-outline-danger remove-detail" aria-label="Hapus barang">&times;</button>
        </div>
    </div>
</template>

<script>
    const container = document.getElementById('detail-barang');
    const template = document.getElementById('template-detail');
    let nextIndex = Math.max(
        ...Array.from(container.querySelectorAll('.detail-row'), (row) => Number(row.dataset.index) + 1),
        0
    );

    const purposeSelect = document.getElementById('keperluan_preset');
    const customPurposeWrapper = document.getElementById('keperluan-custom-wrapper');
    const customPurpose = document.getElementById('keperluan_custom');
    const updateCustomPurpose = () => {
        const isCustom = purposeSelect.value === 'Lainnya';
        customPurposeWrapper.hidden = !isCustom;
        customPurpose.required = isCustom;
    };

    purposeSelect.addEventListener('change', updateCustomPurpose);
    updateCustomPurpose();

    document.getElementById('tambah-detail').addEventListener('click', () => {
        const index = nextIndex++;
        const row = template.content.firstElementChild.cloneNode(true);
        row.dataset.index = index;
        row.querySelector('select').name = `barang[${index}][barang_id]`;
        row.querySelector('[type="number"]').name = `barang[${index}][jumlah]`;
        row.querySelectorAll('[type="date"]')[0].name = `barang[${index}][tanggal_pinjam]`;
        row.querySelectorAll('[type="date"]')[1].name = `barang[${index}][tanggal_kembali]`;
        container.appendChild(row);
    });

    container.addEventListener('click', (event) => {
        const removeButton = event.target.closest('.remove-detail');
        if (removeButton && container.querySelectorAll('.detail-row').length > 1) {
            removeButton.closest('.detail-row').remove();
        }
    });
</script>
@endsection
