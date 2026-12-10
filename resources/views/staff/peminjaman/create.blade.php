
@extends('layout')

@section('title', 'Ajukan Peminjaman')

@section('navbar-color', 'bg-success')

@section('content')

<div class="container-fluid px-0">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Ajukan Peminjaman Barang</h3>
            <p class="text-muted mb-0">
                Lengkapi informasi dan pilih barang yang ingin dipinjam.
            </p>
        </div>

        <a href="{{ route('staff.peminjaman.index') }}"
           class="btn btn-outline-success">
            <i class="bi bi-clock-history me-1"></i>
            Riwayat Peminjaman
        </a>
    </div>

    <form action="{{ route('staff.peminjaman.store') }}"
          method="POST"
          id="form-peminjaman">

        @csrf

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body d-flex flex-wrap align-items-center gap-3 p-4">
                <div class="rounded-3 bg-success-subtle text-success p-3">
                    <i class="bi bi-person-check fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Peminjam</div>
                    <div class="fw-semibold">{{ $borrower->nama }}</div>
                    <div class="text-muted small">{{ $borrower->email }}</div>
                </div>
                <span class="badge text-bg-light border ms-md-auto">
                    Identitas dari akun Staff yang sedang login
                </span>
            </div>
        </div>

        {{-- INFORMASI KEPERLUAN --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-clipboard-check text-success me-2"></i>
                    Informasi Peminjaman
                </h5>
            </div>

            <div class="card-body p-4">
                <div class="mb-3">
                    <label for="keperluan_preset" class="form-label fw-semibold">
                        Keperluan Peminjaman
                        <span class="text-danger">*</span>
                    </label>

                    <select
                        class="form-select @error('keperluan_preset') is-invalid @enderror"
                        id="keperluan_preset"
                        name="keperluan_preset"
                        required>

                        <option value="">-- Pilih Keperluan --</option>

                        @foreach($keperluanOptions as $option)
                            <option value="{{ $option }}"
                                @selected(old('keperluan_preset') === $option)>
                                {{ $option }}
                            </option>
                        @endforeach
                    </select>

                    @error('keperluan_preset')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div id="keperluan-custom-wrapper"
                     class="mb-2"
                     hidden>

                    <label for="keperluan_custom" class="form-label fw-semibold">
                        Jelaskan Keperluan
                        <span class="text-danger">*</span>
                    </label>

                    <textarea
                        class="form-control @error('keperluan_custom') is-invalid @enderror"
                        id="keperluan_custom"
                        name="keperluan_custom"
                        rows="3"
                        placeholder="Jelaskan tujuan peminjaman barang...">{{ old('keperluan_custom') }}</textarea>

                    @error('keperluan_custom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- DAFTAR BARANG --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h5 class="fw-bold mb-1">
                            <i class="bi bi-box-seam text-success me-2"></i>
                            Barang yang Dipinjam
                        </h5>
                        <small class="text-muted">
                            Tambahkan satu atau beberapa barang sesuai kebutuhan.
                        </small>
                    </div>

                    <span class="badge text-bg-success">
                        Multi Barang
                    </span>
                </div>
            </div>

            <div class="card-body p-4">

                <div class="alert alert-info border-0">
                    <i class="bi bi-info-circle me-1"></i>
                    Setiap barang memiliki jadwal peminjaman sendiri.
                    Stok akan diperiksa berdasarkan jadwal yang diajukan.
                </div>

                @error('barang')
                    <div class="alert alert-danger py-2">
                        {{ $message }}
                    </div>
                @enderror

                <div id="detail-barang">

                    @php
                        $oldBarang = old('barang', [
                            [
                                'barang_id' => '',
                                'jumlah' => 1,
                                'tanggal_pinjam' => '',
                                'tanggal_kembali' => ''
                            ]
                        ]);
                    @endphp

                    @foreach($oldBarang as $index => $detail)

                        <div class="detail-row border rounded-3 p-3 mb-3"
                             data-index="{{ $index }}">

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0">
                                    Barang #{{ $loop->iteration }}
                                </h6>

                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-danger remove-detail"
                                    aria-label="Hapus barang">
                                    <i class="bi bi-trash"></i>
                                    Hapus
                                </button>
                            </div>

                            <div class="row g-3">

                                {{-- PILIH BARANG --}}
                                <div class="col-lg-5">
                                    <label class="form-label fw-semibold">
                                        Nama Barang
                                        <span class="text-danger">*</span>
                                    </label>

                                    <select
                                        class="form-select @error('barang.' . $index . '.barang_id') is-invalid @enderror"
                                        name="barang[{{ $index }}][barang_id]"
                                        required>

                                        <option value="">-- Pilih Barang --</option>

                                        @foreach($barang as $item)
                                            <option
                                                value="{{ $item->id }}"
                                                @selected((string) ($detail['barang_id'] ?? '') === (string) $item->id)>

                                                {{ $item->kategori->nama_kategori }}
                                                - {{ $item->nama_barang }}
                                                (Stok: {{ $item->stok_tersedia }})

                                            </option>
                                        @endforeach
                                    </select>

                                    @error('barang.' . $index . '.barang_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- JUMLAH --}}
                                <div class="col-lg-2 col-md-4">
                                    <label class="form-label fw-semibold">
                                        Jumlah
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="number"
                                        class="form-control @error('barang.' . $index . '.jumlah') is-invalid @enderror"
                                        name="barang[{{ $index }}][jumlah]"
                                        min="1"
                                        value="{{ $detail['jumlah'] ?? 1 }}"
                                        required>

                                    @error('barang.' . $index . '.jumlah')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- TANGGAL PINJAM --}}
                                <div class="col-lg-2 col-md-4">
                                    <label class="form-label fw-semibold">
                                        Tanggal Pinjam
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="date"
                                        class="form-control @error('barang.' . $index . '.tanggal_pinjam') is-invalid @enderror"
                                        name="barang[{{ $index }}][tanggal_pinjam]"
                                        value="{{ $detail['tanggal_pinjam'] ?? '' }}"
                                        min="{{ now()->toDateString() }}"
                                        required>

                                    @error('barang.' . $index . '.tanggal_pinjam')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- TANGGAL KEMBALI --}}
                                <div class="col-lg-3 col-md-4">
                                    <label class="form-label fw-semibold">
                                        Tanggal Kembali
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="date"
                                        class="form-control @error('barang.' . $index . '.tanggal_kembali') is-invalid @enderror"
                                        name="barang[{{ $index }}][tanggal_kembali]"
                                        value="{{ $detail['tanggal_kembali'] ?? '' }}"
                                        min="{{ $detail['tanggal_pinjam'] ?? now()->toDateString() }}"
                                        required>

                                    @error('barang.' . $index . '.tanggal_kembali')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </div>

                    @endforeach

                </div>

                <button
                    type="button"
                    class="btn btn-outline-success"
                    id="tambah-detail">

                    <i class="bi bi-plus-circle me-1"></i>
                    Tambah Barang

                </button>

            </div>
        </div>

        {{-- TOMBOL AKSI --}}
        <div class="d-flex flex-wrap justify-content-end gap-2 mb-4">

            <a href="{{ route('staff.peminjaman.index') }}"
               class="btn btn-light border px-4">
                Batal
            </a>

            <button type="submit" class="btn btn-success px-4">
                <i class="bi bi-send me-1"></i>
                Kirim Pengajuan
            </button>

        </div>

    </form>

</div>

{{-- TEMPLATE BARANG BARU --}}
<template id="template-detail">

    <div class="detail-row border rounded-3 p-3 mb-3">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0">Barang Baru</h6>

            <button
                type="button"
                class="btn btn-sm btn-outline-danger remove-detail"
                aria-label="Hapus barang">

                <i class="bi bi-trash"></i>
                Hapus

            </button>
        </div>

        <div class="row g-3">

            <div class="col-lg-5">
                <label class="form-label fw-semibold">
                    Nama Barang <span class="text-danger">*</span>
                </label>

                <select class="form-select" required>
                    <option value="">-- Pilih Barang --</option>

                    @foreach($barang as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->kategori->nama_kategori }}
                            - {{ $item->nama_barang }}
                            (Stok: {{ $item->stok_tersedia }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-2 col-md-4">
                <label class="form-label fw-semibold">
                    Jumlah <span class="text-danger">*</span>
                </label>

                <input type="number"
                       class="form-control"
                       min="1"
                       value="1"
                       required>
            </div>

            <div class="col-lg-2 col-md-4">
                <label class="form-label fw-semibold">
                    Tanggal Pinjam <span class="text-danger">*</span>
                </label>

                <input type="date"
                       class="form-control"
                       min="{{ now()->toDateString() }}"
                       required>
            </div>

            <div class="col-lg-3 col-md-4">
                <label class="form-label fw-semibold">
                    Tanggal Kembali <span class="text-danger">*</span>
                </label>

                <input type="date"
                       class="form-control"
                       required>
            </div>

        </div>
    </div>

</template>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const container = document.getElementById('detail-barang');
    const template = document.getElementById('template-detail');
    const addButton = document.getElementById('tambah-detail');

    const purposeSelect = document.getElementById('keperluan_preset');
    const customWrapper = document.getElementById('keperluan-custom-wrapper');
    const customInput = document.getElementById('keperluan_custom');

    let nextIndex = Math.max(
        ...Array.from(
            container.querySelectorAll('.detail-row'),
            row => Number(row.dataset.index) + 1
        ),
        0
    );

    // Tampilkan input keperluan khusus jika memilih Lainnya
    function updateCustomPurpose() {
        const isCustom = purposeSelect.value === 'Lainnya';

        customWrapper.hidden = !isCustom;
        customInput.required = isCustom;
    }

    purposeSelect.addEventListener('change', updateCustomPurpose);
    updateCustomPurpose();

    // Atur tanggal kembali berdasarkan tanggal pinjam
    function setupDateValidation(row) {
        const dateInputs = row.querySelectorAll('input[type="date"]');

        const borrowDate = dateInputs[0];
        const returnDate = dateInputs[1];

        function updateReturnMinimum() {
            if (borrowDate.value) {
                returnDate.min = borrowDate.value;

                if (
                    returnDate.value &&
                    returnDate.value < borrowDate.value
                ) {
                    returnDate.value = '';
                }
            }
        }

        borrowDate.addEventListener('change', updateReturnMinimum);
        updateReturnMinimum();
    }

    container.querySelectorAll('.detail-row').forEach(setupDateValidation);

    // Tambahkan barang baru
    addButton.addEventListener('click', function () {

        const index = nextIndex++;

        const row = template.content.firstElementChild.cloneNode(true);

        row.dataset.index = index;

        const select = row.querySelector('select');
        const numberInput = row.querySelector('input[type="number"]');
        const dateInputs = row.querySelectorAll('input[type="date"]');

        select.name = `barang[${index}][barang_id]`;

        numberInput.name = `barang[${index}][jumlah]`;

        dateInputs[0].name = `barang[${index}][tanggal_pinjam]`;
        dateInputs[1].name = `barang[${index}][tanggal_kembali]`;

        container.appendChild(row);

        setupDateValidation(row);

        updateRowNumbers();
    });

    // Hapus barang
    container.addEventListener('click', function (event) {

        const removeButton = event.target.closest('.remove-detail');

        if (!removeButton) return;

        const rows = container.querySelectorAll('.detail-row');

        if (rows.length <= 1) {
            alert('Minimal harus ada satu barang dalam pengajuan.');
            return;
        }

        removeButton.closest('.detail-row').remove();

        updateRowNumbers();
    });

    // Perbarui nomor barang
    function updateRowNumbers() {

        container.querySelectorAll('.detail-row').forEach((row, index) => {

            const heading = row.querySelector('h6');

            if (heading) {
                heading.textContent = `Barang #${index + 1}`;
            }

        });
    }

});
</script>

@endsection
