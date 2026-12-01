
@extends('layout')

@section('title', 'Buat Reservasi Ruangan')
@section('navbar-color', 'bg-success')

@section('content')

<div class="reservation-form-page">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <span class="badge text-bg-success mb-2">LAYANAN STAFF</span>
            <h3 class="fw-bold mb-1">Buat Reservasi Ruangan</h3>
            <p class="text-muted mb-0">
                Ajukan penggunaan ruangan untuk kegiatan atau keperluan kantor.
            </p>
        </div>

        <a href="{{ route('staff.reservasi.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Riwayat
        </a>
    </div>

    {{-- INFORMASI --}}
    <div class="alert alert-info border-0 shadow-sm mb-4">
        <div class="d-flex gap-3">
            <i class="bi bi-info-circle-fill fs-4"></i>
            <div>
                <div class="fw-semibold mb-1">Informasi Pengajuan</div>
                <div class="small">
                    Reservasi yang kamu kirim akan diperiksa oleh Admin.
                    Ruangan baru dapat digunakan setelah pengajuan disetujui.
                </div>
            </div>
        </div>
    </div>

    {{-- ERROR UMUM --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <div class="fw-semibold mb-1">
                Pengajuan belum dapat dikirim.
            </div>
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('staff.reservasi.store') }}" method="POST">
        @csrf

        <div class="row g-4">

            {{-- FORM UTAMA --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">

                        <div class="reservation-section-heading mb-4">
                            <div class="reservation-section-icon">
                                <i class="bi bi-building"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Informasi Reservasi</h5>
                                <p class="text-muted small mb-0">
                                    Lengkapi ruangan dan jadwal penggunaan.
                                </p>
                            </div>
                        </div>

                        {{-- PILIH RUANGAN --}}
                        <div class="mb-4">
                            <label for="ruangan_id" class="form-label fw-semibold">
                                Pilih Ruangan <span class="text-danger">*</span>
                            </label>

                            <select
                                name="ruangan_id"
                                id="ruangan_id"
                                class="form-select @error('ruangan_id') is-invalid @enderror"
                                required>
                                <option value="">-- Pilih ruangan --</option>

                                @foreach($ruangan as $r)
                                    <option value="{{ $r->id }}"
                                        {{ old('ruangan_id') == $r->id ? 'selected' : '' }}>
                                        {{ $r->nama_ruangan }} - {{ $r->lokasi }}
                                    </option>
                                @endforeach
                            </select>

                            @error('ruangan_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div class="form-text">
                                Pilih ruangan yang sesuai dengan kebutuhan kegiatan.
                            </div>
                        </div>

                        {{-- TANGGAL --}}
                        <div class="mb-4">
                            <label for="tanggal" class="form-label fw-semibold">
                                Tanggal Reservasi <span class="text-danger">*</span>
                            </label>

                            <input
                                type="date"
                                name="tanggal"
                                id="tanggal"
                                class="form-control @error('tanggal') is-invalid @enderror"
                                value="{{ old('tanggal') }}"
                                min="{{ date('Y-m-d') }}"
                                required>

                            @error('tanggal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- JAM --}}
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="jam_mulai" class="form-label fw-semibold">
                                    Jam Mulai <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="time"
                                    name="jam_mulai"
                                    id="jam_mulai"
                                    class="form-control @error('jam_mulai') is-invalid @enderror"
                                    value="{{ old('jam_mulai') }}"
                                    required>

                                @error('jam_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="jam_selesai" class="form-label fw-semibold">
                                    Jam Selesai <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="time"
                                    name="jam_selesai"
                                    id="jam_selesai"
                                    class="form-control @error('jam_selesai') is-invalid @enderror"
                                    value="{{ old('jam_selesai') }}"
                                    required>

                                @error('jam_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- KEPERLUAN --}}
                        <div class="mb-2">
                            <label for="keperluan" class="form-label fw-semibold">
                                Keperluan <span class="text-danger">*</span>
                            </label>

                            <textarea
                                name="keperluan"
                                id="keperluan"
                                class="form-control @error('keperluan') is-invalid @enderror"
                                rows="4"
                                placeholder="Jelaskan tujuan penggunaan ruangan..."
                                required>{{ old('keperluan') }}</textarea>

                            @error('keperluan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div class="form-text">
                                Tuliskan kegiatan yang akan dilaksanakan di ruangan tersebut.
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex flex-wrap justify-content-end gap-2">
                            <a href="{{ route('staff.reservasi.index') }}"
                               class="btn btn-light border px-4">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-success px-4">
                                <i class="bi bi-send me-1"></i>
                                Kirim Pengajuan
                            </button>
                        </div>

                    </div>
                </div>
            </div>

            {{-- PANEL INFORMASI --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">

                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-clipboard-check text-success me-2"></i>
                            Alur Reservasi
                        </h6>

                        <div class="reservation-step">
                            <div class="reservation-step-number">1</div>
                            <div>
                                <div class="fw-semibold">Kirim Pengajuan</div>
                                <div class="text-muted small">
                                    Staff mengisi formulir reservasi.
                                </div>
                            </div>
                        </div>

                        <div class="reservation-step">
                            <div class="reservation-step-number">2</div>
                            <div>
                                <div class="fw-semibold">Pemeriksaan Admin</div>
                                <div class="text-muted small">
                                    Admin memeriksa jadwal dan ketersediaan ruangan.
                                </div>
                            </div>
                        </div>

                        <div class="reservation-step">
                            <div class="reservation-step-number">3</div>
                            <div>
                                <div class="fw-semibold">Keputusan Reservasi</div>
                                <div class="text-muted small">
                                    Admin menyetujui atau menolak pengajuan.
                                </div>
                            </div>
                        </div>

                        <div class="reservation-step reservation-step-last">
                            <div class="reservation-step-number">4</div>
                            <div>
                                <div class="fw-semibold">Penggunaan Ruangan</div>
                                <div class="text-muted small">
                                    Ruangan dapat digunakan setelah disetujui.
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-exclamation-triangle text-warning me-2"></i>
                            Hal yang Perlu Diperhatikan
                        </h6>

                        <ul class="small text-muted ps-3 mb-0">
                            <li class="mb-2">
                                Pastikan tanggal reservasi sesuai kebutuhan.
                            </li>
                            <li class="mb-2">
                                Jam selesai harus lebih akhir daripada jam mulai.
                            </li>
                            <li class="mb-2">
                                Periksa kembali ruangan yang dipilih.
                            </li>
                            <li>
                                Hindari jadwal yang bertabrakan dengan reservasi lain.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

@endsection
