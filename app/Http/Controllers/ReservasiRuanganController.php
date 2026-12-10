<?php

namespace App\Http\Controllers;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use App\Models\Ruangan;
use App\Models\ReservasiRuangan;
use App\Models\PersetujuanReservasi;

class ReservasiRuanganController extends Controller
{
    // Menampilkan reservasi milik Staff
    public function index()
    {
        $reservasi = ReservasiRuangan::with('ruangan')
            ->where('user_id', Auth::id())
            ->orderByDesc('tanggal')
            ->get();

        return view('staff.reservasi.index', compact('reservasi'));
    }

    // Menampilkan form reservasi
    public function create(Request $request)
    {
        $ruangan = Ruangan::where('status', 'Aktif')
            ->orderBy('nama_ruangan')
            ->get();

        $prefill = $request->validate([
            'ruangan_id' => ['nullable', 'integer', Rule::exists('ruangan', 'id')->where(fn ($query) => $query->where('status', 'Aktif'))],
            'tanggal' => ['nullable', 'date', 'after_or_equal:today'],
            'jam_mulai' => ['nullable', 'date_format:H:i'],
            'jam_selesai' => ['nullable', 'date_format:H:i', 'after:jam_mulai'],
        ]);

        return view('staff.reservasi.create', compact('ruangan', 'prefill'));
    }

    public function availability(Request $request)
    {
        $today = CarbonImmutable::today();
        $lastBookableDate = $today->addDays(90);
        $rooms = Ruangan::where('status', 'Aktif')
            ->orderBy('nama_ruangan')
            ->get();

        $validated = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
            'tanggal' => ['nullable', 'date', 'after_or_equal:'.$today->toDateString(), 'before_or_equal:'.$lastBookableDate->toDateString()],
            'ruangan_id' => ['nullable', 'integer', Rule::exists('ruangan', 'id')->where(fn ($query) => $query->where('status', 'Aktif'))],
        ]);

        $calendarMonth = CarbonImmutable::createFromFormat('!Y-m', $validated['month'] ?? $today->format('Y-m'));
        $firstBookableMonth = $today->startOfMonth();
        $lastBookableMonth = $lastBookableDate->startOfMonth();

        if ($calendarMonth->lt($firstBookableMonth) || $calendarMonth->gt($lastBookableMonth)) {
            throw ValidationException::withMessages([
                'month' => ['Kalender hanya menampilkan bulan yang berada dalam 90 hari ke depan.'],
            ]);
        }

        $selectedDate = $validated['tanggal'] ?? (
            $calendarMonth->isSameMonth($today)
                ? $today->toDateString()
                : $calendarMonth->toDateString()
        );

        if (! str_starts_with($selectedDate, $calendarMonth->format('Y-m'))) {
            throw ValidationException::withMessages([
                'tanggal' => ['Tanggal yang dipilih harus berada di bulan kalender yang sedang dibuka.'],
            ]);
        }

        $room = $rooms->firstWhere('id', (int) ($validated['ruangan_id'] ?? $rooms->first()?->id));
        $gridStart = $calendarMonth->startOfWeek(CarbonImmutable::MONDAY);
        $gridEnd = $calendarMonth->endOfMonth()->endOfWeek(CarbonImmutable::SUNDAY);
        $busyByDate = [];

        if ($room) {
            $reservations = ReservasiRuangan::query()
                ->where('ruangan_id', $room->id)
                ->whereBetween('tanggal', [$gridStart->toDateString(), $gridEnd->toDateString()])
                ->whereIn('status', ['Menunggu', 'Disetujui'])
                ->get(['tanggal', 'jam_mulai', 'jam_selesai']);

            foreach ($reservations as $reservation) {
                $date = CarbonImmutable::parse($reservation->tanggal)->toDateString();
                $busyByDate[$date][] = [
                    'start' => substr((string) $reservation->jam_mulai, 0, 5),
                    'end' => substr((string) $reservation->jam_selesai, 0, 5),
                ];
            }
        }

        $calendarDays = [];
        for ($date = $gridStart; $date->lte($gridEnd); $date = $date->addDay()) {
            $dateString = $date->toDateString();
            $busyIntervals = collect($busyByDate[$dateString] ?? [])
                ->sortBy('start')
                ->values()
                ->all();
            $withinBookingWindow = $date->betweenIncluded($today, $lastBookableDate);
            $openingTime = $date->isSameDay($today)
                ? max('08:00', now()->addMinute()->format('H:i'))
                : '08:00';

            $calendarDays[] = [
                'date' => $dateString,
                'day' => $date->day,
                'in_month' => $date->isSameMonth($calendarMonth),
                'in_window' => $withinBookingWindow,
                'selected' => $dateString === $selectedDate,
                'busy' => $busyIntervals,
                'free' => $withinBookingWindow ? $this->freeIntervals($busyIntervals, $openingTime) : [],
            ];
        }

        $selectedDay = collect($calendarDays)->firstWhere('date', $selectedDate);
        $previousMonth = $calendarMonth->gt($firstBookableMonth) ? $calendarMonth->subMonth()->format('Y-m') : null;
        $nextMonth = $calendarMonth->lt($lastBookableMonth) ? $calendarMonth->addMonth()->format('Y-m') : null;
        $monthLabel = $calendarMonth->locale('id')->translatedFormat('F Y');

        return view('reservasi.ketersediaan', compact(
            'rooms',
            'room',
            'calendarDays',
            'calendarMonth',
            'monthLabel',
            'selectedDay',
            'selectedDate',
            'previousMonth',
            'nextMonth'
        ));
    }

    private function freeIntervals(array $busyIntervals, string $openingTime): array
    {
        $closingTime = '17:00';
        $cursor = $openingTime;
        $freeIntervals = [];

        foreach ($busyIntervals as $interval) {
            $busyStart = max($interval['start'], $openingTime);
            $busyEnd = min($interval['end'], $closingTime);

            if ($busyEnd <= $cursor || $busyStart >= $closingTime) {
                continue;
            }

            if ($busyStart > $cursor) {
                $freeIntervals[] = ['start' => $cursor, 'end' => $busyStart];
            }

            $cursor = max($cursor, $busyEnd);
        }

        if ($cursor < $closingTime) {
            $freeIntervals[] = ['start' => $cursor, 'end' => $closingTime];
        }

        return $freeIntervals;
    }

    // Menyimpan pengajuan reservasi
    public function store(Request $request)
    {
        $request->validate([
            'ruangan_id' => 'required|exists:ruangan,id',
            'tanggal' => 'required|date|after_or_equal:today',
            'jam_mulai' => [
                'required',
                'date_format:H:i',
                function (string $attribute, mixed $value, \Closure $fail) use ($request) {
                    if ($value < '08:00') {
                        $fail('Jam mulai reservasi paling awal adalah 08.00.');
                    }

                    if ($request->input('tanggal') === today()->toDateString() && $value <= now()->format('H:i')) {
                        $fail('Jam mulai reservasi harus lebih akhir dari waktu sekarang untuk tanggal hari ini.');
                    }
                },
            ],
            'jam_selesai' => [
                'required',
                'date_format:H:i',
                'after:jam_mulai',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if ($value > '17:00') {
                        $fail('Jam selesai reservasi paling akhir adalah 17.00.');
                    }
                },
            ],
            'keperluan' => 'required|string|max:1000',
        ]);

        DB::transaction(function () use ($request) {

            $ruangan = Ruangan::where('id', $request->ruangan_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($ruangan->status !== 'Aktif') {
                throw ValidationException::withMessages([
                    'ruangan_id' => ['Ruangan yang dipilih sedang tidak aktif.'],
                ]);
            }

            $bentrok = ReservasiRuangan::where('ruangan_id', $request->ruangan_id)
                ->whereDate('tanggal', $request->tanggal)
                ->whereIn('status', ['Menunggu', 'Disetujui'])
                ->where('jam_mulai', '<', $request->jam_selesai)
                ->where('jam_selesai', '>', $request->jam_mulai)
                ->exists();

            if ($bentrok) {
                throw ValidationException::withMessages([
                    'jam_mulai' => ['Jadwal ruangan sudah digunakan. Pilih rentang waktu yang kosong.'],
                ]);
            }

            $reservasi = new ReservasiRuangan();

            $reservasi->user_id = Auth::id();
            $reservasi->ruangan_id = $request->ruangan_id;
            $reservasi->tanggal = $request->tanggal;
            $reservasi->jam_mulai = $request->jam_mulai;
            $reservasi->jam_selesai = $request->jam_selesai;
            $reservasi->keperluan = $request->keperluan;
            $reservasi->status = 'Menunggu';
            $reservasi->created_at = now();

            $reservasi->save();
        });

        return redirect()
            ->route('staff.reservasi.index')
            ->with('success', 'Pengajuan reservasi berhasil dikirim.');
    }


// Menampilkan semua pengajuan reservasi untuk Admin
public function adminIndex()
{
    $reservasi = ReservasiRuangan::with(['user', 'ruangan'])
        ->orderByDesc('created_at')
        ->get();

    return view('admin.reservasi.index', compact('reservasi'));
}

// Menampilkan detail pengajuan reservasi
public function adminShow($id)
{
    $reservasi = ReservasiRuangan::with(['user', 'ruangan'])
        ->findOrFail($id);

    return view('admin.reservasi.show', compact('reservasi'));
}

// Memproses keputusan Admin
public function keputusan(Request $request, $id)
{
    $request->validate([
        'keputusan' => 'required|in:Disetujui,Ditolak',
        'catatan' => 'nullable|string|max:1000',
    ]);

    try {
        DB::transaction(function () use ($request, $id) {

            $reservasi = ReservasiRuangan::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            // Hanya pengajuan Menunggu yang bisa diproses
            if ($reservasi->status !== 'Menunggu') {
                throw new \Exception(
                    'Pengajuan ini sudah pernah diproses.'
                );
            }

            // Simpan keputusan Admin
            $persetujuan = new PersetujuanReservasi();

            $persetujuan->reservasi_id = $reservasi->id;
            $persetujuan->admin_id = Auth::id();
            $persetujuan->keputusan = $request->keputusan;
            $persetujuan->catatan = $request->catatan;
            $persetujuan->diproses_at = now();

            $persetujuan->save();

            // Perbarui status reservasi
            $reservasi->status = $request->keputusan;
            $reservasi->save();
        });

        return redirect()
            ->route('admin.reservasi.index')
            ->with('success', 'Keputusan reservasi berhasil disimpan.');

    } catch (\Exception $e) {
        return back()->with('error', $e->getMessage());
    }
}

}
