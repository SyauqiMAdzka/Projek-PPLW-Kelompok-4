@extends('layout')

@section('title', 'Ketersediaan Ruangan')
@section('page-heading', 'Kalender Ketersediaan Ruangan')
@section('page-subtitle', 'Pilih ruangan dan tanggal untuk melihat waktu yang sudah terpakai maupun yang masih kosong.')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="text-muted mb-0">
                Jadwal menunggu dan disetujui sama-sama menahan waktu. Nama pemesan dan keperluan tidak ditampilkan.
            </p>
        </div>
        @if(auth()->user()?->role?->nama_role === 'Staff')
            <a href="{{ route('staff.reservasi.create') }}" class="btn btn-success">
                <i class="bi bi-plus-circle me-1"></i> Ajukan Reservasi
            </a>
        @endif
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex flex-wrap align-items-end justify-content-between gap-3">
            @if($rooms->isNotEmpty())
                <form method="GET" action="{{ route('availability.ruangan') }}" class="d-flex flex-wrap align-items-end gap-3">
                    <div>
                        <label for="ruangan_id" class="form-label fw-semibold">Pilih ruangan</label>
                        <select name="ruangan_id" id="ruangan_id" class="form-select" onchange="this.form.submit()">
                            @foreach($rooms as $availableRoom)
                                <option value="{{ $availableRoom->id }}" @selected($room?->id === $availableRoom->id)>
                                    {{ $availableRoom->nama_ruangan }} — {{ $availableRoom->lokasi }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <input type="hidden" name="month" value="{{ $calendarMonth->format('Y-m') }}">
                    <input type="hidden" name="tanggal" value="{{ $selectedDate }}">
                    <noscript><button class="btn btn-outline-success" type="submit">Tampilkan</button></noscript>
                </form>
            @endif

            <div class="d-flex align-items-center gap-2 ms-auto">
                @if($previousMonth)
                    <a class="btn btn-outline-secondary" aria-label="Bulan sebelumnya"
                       href="{{ route('availability.ruangan', ['ruangan_id' => $room?->id, 'month' => $previousMonth]) }}">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                @else
                    <button class="btn btn-outline-secondary" type="button" disabled aria-label="Bulan sebelumnya">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                @endif
                <h2 class="h5 fw-bold mb-0 text-capitalize">{{ $monthLabel }}</h2>
                @if($nextMonth)
                    <a class="btn btn-outline-secondary" aria-label="Bulan berikutnya"
                       href="{{ route('availability.ruangan', ['ruangan_id' => $room?->id, 'month' => $nextMonth]) }}">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                @else
                    <button class="btn btn-outline-secondary" type="button" disabled aria-label="Bulan berikutnya">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                @endif
            </div>
        </div>
    </div>

    @if(!$room)
        <div class="alert alert-info border-0 shadow-sm">
            Belum ada ruangan aktif yang dapat ditampilkan.
        </div>
    @else
        <div class="row g-4">
            <div class="col-xl-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-3 p-md-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <h3 class="h6 fw-bold mb-1">{{ $room->nama_ruangan }}</h3>
                                <span class="text-muted small">{{ $room->lokasi }}</span>
                            </div>
                            <div class="d-flex flex-wrap gap-3 small" aria-label="Keterangan kalender">
                                <span><i class="bi bi-circle-fill text-success me-1"></i>Ada waktu kosong</span>
                                <span><i class="bi bi-circle-fill text-danger me-1"></i>Jadwal terpakai</span>
                            </div>
                        </div>

                        <div class="room-calendar" role="grid" aria-label="Kalender reservasi ruangan">
                            @foreach(['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $weekday)
                                <div class="room-calendar-weekday" role="columnheader">{{ $weekday }}</div>
                            @endforeach

                            @foreach($calendarDays as $day)
                                @php
                                    $dayUrl = route('availability.ruangan', [
                                        'ruangan_id' => $room->id,
                                        'month' => \Carbon\CarbonImmutable::parse($day['date'])->format('Y-m'),
                                        'tanggal' => $day['date'],
                                    ]);
                                @endphp
                                <a href="{{ $dayUrl }}"
                                   class="room-calendar-day {{ $day['in_month'] ? '' : 'is-outside' }} {{ $day['in_window'] ? '' : 'is-unavailable' }} {{ $day['selected'] ? 'is-selected' : '' }}"
                                   role="gridcell"
                                   aria-label="{{ \Carbon\CarbonImmutable::parse($day['date'])->locale('id')->translatedFormat('l, d F Y') }}{{ !$day['in_window'] ? ', di luar periode pemesanan' : '' }}"
                                   @if($day['selected']) aria-current="date" @endif>
                                    <span class="room-calendar-number">{{ $day['day'] }}</span>
                                    @if($day['in_window'])
                                        <span class="room-calendar-indicator {{ count($day['free']) ? 'has-free-time' : 'fully-booked' }}">
                                            {{ count($day['free']) ? 'Kosong' : 'Penuh' }}
                                        </span>
                                        @if(count($day['busy']))
                                            <span class="room-calendar-count">{{ count($day['busy']) }} jadwal</span>
                                        @endif
                                    @else
                                        <span class="room-calendar-indicator text-muted">—</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>

                        <p class="small text-muted mt-3 mb-0">
                            <i class="bi bi-info-circle me-1"></i>
                            Kalender menampilkan tanggal hari ini sampai 90 hari ke depan. Waktu reservasi: 08.00–17.00.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <span class="badge text-bg-light border mb-2">JADWAL HARIAN</span>
                        <h3 class="h5 fw-bold mb-1">
                            {{ \Carbon\CarbonImmutable::parse($selectedDate)->locale('id')->translatedFormat('l, d F Y') }}
                        </h3>
                        <p class="text-muted small mb-4">{{ $room->nama_ruangan }} · Jam operasional 08.00–17.00</p>

                        <h4 class="h6 fw-semibold">Waktu tersedia</h4>
                        @if(!$selectedDay['in_window'])
                            <p class="text-muted small">Tanggal ini berada di luar periode pemesanan.</p>
                        @elseif(count($selectedDay['free']))
                            <div class="d-grid gap-2 mb-4">
                                @foreach($selectedDay['free'] as $interval)
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 rounded-3 border border-success-subtle bg-success-subtle p-3">
                                        <span class="fw-semibold text-success">
                                            {{ $interval['start'] }}–{{ $interval['end'] }}
                                        </span>
                                        @if(auth()->user()?->role?->nama_role === 'Staff')
                                            <a class="btn btn-sm btn-success"
                                               href="{{ route('staff.reservasi.create', [
                                                   'ruangan_id' => $room->id,
                                                   'tanggal' => $selectedDate,
                                                   'jam_mulai' => $interval['start'],
                                                   'jam_selesai' => $interval['end'],
                                               ]) }}">
                                                Pilih waktu
                                            </a>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="small text-muted mb-4">Tidak ada waktu kosong pada tanggal ini.</p>
                        @endif

                        <h4 class="h6 fw-semibold">Jadwal terpakai</h4>
                        @forelse($selectedDay['busy'] as $interval)
                            <div class="d-flex align-items-center gap-2 rounded-3 border bg-light p-3 mb-2">
                                <i class="bi bi-clock text-danger"></i>
                                <span>{{ $interval['start'] }}–{{ $interval['end'] }}</span>
                                <span class="badge text-bg-secondary ms-auto">Terpakai</span>
                            </div>
                        @empty
                            <p class="text-muted small mb-0">Belum ada jadwal terpakai.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
