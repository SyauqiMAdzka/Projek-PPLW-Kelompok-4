<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailSerahTerima;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\SerahTerima;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PeminjamanController extends Controller
{
    private const COMMON_PURPOSES = [
        'Rapat',
        'Presentasi',
        'Kegiatan operasional',
        'Pelatihan',
        'Pemeliharaan',
        'Lainnya',
    ];

    public function adminIndex()
    {
        $peminjaman = Peminjaman::with(['user', 'detailPeminjaman.barang', 'persetujuanPeminjaman.admin'])
            ->latest('tanggal_pengajuan')
            ->paginate(10);

        return view('admin.peminjaman.index', compact('peminjaman'));
    }

    public function adminShow(Peminjaman $peminjaman)
    {
        $peminjaman->load([
            'user',
            'detailPeminjaman.barang',
            'detailPeminjaman.detailSerahTerima',
            'persetujuanPeminjaman.admin',
            'serahTerima.detailSerahTerima.detailPengembalian',
            'pengembalian.admin',
            'pengembalian.detailPengembalian.detailSerahTerima.detailPeminjaman.barang',
        ]);
        $batasSerahTerima = $peminjaman->detailPeminjaman->min('tanggal_pinjam');
        $adaKekuranganStok = $peminjaman->detailPeminjaman
            ->groupBy('barang_id')
            ->contains(function ($details) {
                $barang = $details->first()->barang;
                $tanggalMulaiKebutuhan = $details->pluck('tanggal_pinjam')->unique();
                $jumlahPuncakDiminta = $tanggalMulaiKebutuhan->max(function ($tanggal) use ($details) {
                    return $details
                        ->filter(fn ($detail) => $detail->tanggal_pinjam <= $tanggal && $detail->tanggal_kembali >= $tanggal)
                        ->sum('jumlah');
                });

                return $jumlahPuncakDiminta > $barang->stok_tersedia;
            });

        return view('admin.peminjaman.show', compact('peminjaman', 'batasSerahTerima', 'adaKekuranganStok'));
    }

    public function staffShow(Request $request, Peminjaman $peminjaman)
    {
        $peminjaman = Peminjaman::where('user_id', $request->user()->id)
            ->with([
                'user',
                'detailPeminjaman.barang',
                'detailPeminjaman.detailSerahTerima.detailPengembalian',
                'persetujuanPeminjaman.admin',
                'serahTerima.admin',
                'serahTerima.detailSerahTerima.detailPengembalian',
                'serahTerima.detailSerahTerima.detailPeminjaman.barang',
                'pengembalian.admin',
                'pengembalian.detailPengembalian.detailSerahTerima.detailPeminjaman.barang',
            ])
            ->findOrFail($peminjaman->id);

        return view('staff.peminjaman.show', compact('peminjaman'));
    }

    public function pengembalian(Request $request, Peminjaman $peminjaman)
    {
        $validated = $request->validate([
            'catatan' => ['nullable', 'string', 'max:1000'],
            'detail' => ['required', 'array', 'min:1'],
            'detail.*.detail_serah_terima_id' => ['required', 'integer', 'distinct'],
            'detail.*.jumlah_baik' => ['nullable', 'integer', 'min:0'],
            'detail.*.jumlah_rusak_ringan' => ['nullable', 'integer', 'min:0'],
            'detail.*.jumlah_rusak_berat' => ['nullable', 'integer', 'min:0'],
            'detail.*.jumlah_hilang' => ['nullable', 'integer', 'min:0'],
        ], [
            'detail.required' => 'Pilih minimal satu barang yang dikembalikan.',
            'detail.*.detail_serah_terima_id.distinct' => 'Setiap detail serah terima hanya boleh dicatat satu kali.',
        ]);

        $conditionFields = [
            'jumlah_baik' => 'Baik',
            'jumlah_rusak_ringan' => 'Rusak Ringan',
            'jumlah_rusak_berat' => 'Rusak Berat',
            'jumlah_hilang' => 'Hilang',
        ];
        $details = collect($validated['detail'])->map(function (array $detail) use ($conditionFields) {
            $detail['kondisi_dan_jumlah'] = collect($conditionFields)
                ->map(fn (string $condition, string $field) => [
                    'kondisi' => $condition,
                    'jumlah' => (int) ($detail[$field] ?? 0),
                ])
                ->filter(fn (array $entry) => $entry['jumlah'] > 0)
                ->values()
                ->all();

            return $detail;
        })->filter(fn (array $detail) => $detail['kondisi_dan_jumlah'] !== []);

        if ($details->isEmpty()) {
            throw ValidationException::withMessages([
                'detail' => ['Masukkan jumlah minimal satu kondisi untuk barang yang dikembalikan.'],
            ]);
        }

        DB::transaction(function () use ($peminjaman, $validated, $details, $request) {
            $peminjaman = Peminjaman::whereKey($peminjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($peminjaman->status !== 'Diproses') {
                throw ValidationException::withMessages([
                    'peminjaman' => ['Pengembalian hanya dapat dicatat untuk peminjaman berstatus Diproses.'],
                ]);
            }

            $preparedDetails = [];
            $stokBaikPerBarang = [];

            foreach ($details as $detail) {
                $detailSerahTerima = DetailSerahTerima::whereKey($detail['detail_serah_terima_id'])
                    ->whereHas('serahTerima', fn ($query) => $query->where('peminjaman_id', $peminjaman->id))
                    ->lockForUpdate()
                    ->first();

                if (! $detailSerahTerima) {
                    throw ValidationException::withMessages([
                        'detail' => ['Detail serah terima tidak termasuk dalam peminjaman ini.'],
                    ]);
                }

                $jumlahSudahDikembalikan = $detailSerahTerima->detailPengembalian()
                    ->sum('jumlah_dikembalikan');
                $jumlahBelumDikembalikan = $detailSerahTerima->jumlah_diserahkan - $jumlahSudahDikembalikan;
                $jumlahDikembalikan = collect($detail['kondisi_dan_jumlah'])->sum('jumlah');

                if ($jumlahDikembalikan > $jumlahBelumDikembalikan) {
                    throw ValidationException::withMessages([
                        'detail' => ['Jumlah yang dikembalikan melebihi sisa jumlah yang telah diserahkan.'],
                    ]);
                }

                $barang = Barang::whereKey($detailSerahTerima->detailPeminjaman->barang_id)
                    ->lockForUpdate()
                    ->firstOrFail();
                $jumlahBaik = collect($detail['kondisi_dan_jumlah'])
                    ->firstWhere('kondisi', 'Baik')['jumlah'] ?? 0;
                $stokBaikPerBarang[$barang->id] = ($stokBaikPerBarang[$barang->id] ?? 0) + $jumlahBaik;

                $preparedDetails[] = [
                    'detail_serah_terima' => $detailSerahTerima,
                    'barang' => $barang,
                    'kondisi_dan_jumlah' => $detail['kondisi_dan_jumlah'],
                ];
            }

            foreach ($stokBaikPerBarang as $barangId => $jumlahBaik) {
                $barang = collect($preparedDetails)
                    ->first(fn (array $detail) => $detail['barang']->id === (int) $barangId)['barang'];

                if ($barang->stok_tersedia + $jumlahBaik > $barang->stok_total) {
                    throw ValidationException::withMessages([
                        'detail' => ["Stok tersedia {$barang->nama_barang} akan melebihi stok total."],
                    ]);
                }
            }

            $pengembalian = Pengembalian::create([
                'peminjaman_id' => $peminjaman->id,
                'admin_id' => $request->user()->id,
                'tanggal_pengembalian' => now(),
                'catatan' => $validated['catatan'] ?? null,
            ]);

            foreach ($preparedDetails as $detail) {
                foreach ($detail['kondisi_dan_jumlah'] as $conditionEntry) {
                    $pengembalian->detailPengembalian()->create([
                        'detail_serah_terima_id' => $detail['detail_serah_terima']->id,
                        'jumlah_dikembalikan' => $conditionEntry['jumlah'],
                        'kondisi_kembali' => $conditionEntry['kondisi'],
                    ]);
                }

                $jumlahBaik = collect($detail['kondisi_dan_jumlah'])
                    ->firstWhere('kondisi', 'Baik')['jumlah'] ?? 0;

                if ($jumlahBaik > 0) {
                    $detail['barang']->increment('stok_tersedia', $jumlahBaik);
                }
            }

            $semuaBarangSudahDikembalikan = DetailSerahTerima::whereHas(
                'serahTerima',
                fn ($query) => $query->where('peminjaman_id', $peminjaman->id)
            )->get()->every(function (DetailSerahTerima $detailSerahTerima) {
                return $detailSerahTerima->detailPengembalian()
                    ->sum('jumlah_dikembalikan') >= $detailSerahTerima->jumlah_diserahkan;
            });

            if ($semuaBarangSudahDikembalikan) {
                $peminjaman->update(['status' => 'Selesai']);
            }
        });

        return redirect()
            ->route('admin.peminjaman.show', $peminjaman)
            ->with('success', 'Pengembalian barang berhasil dicatat.');
    }

    public function approve(Request $request, Peminjaman $peminjaman)
    {
        return $this->processDecision($request, $peminjaman, 'Disetujui');
    }

    public function reject(Request $request, Peminjaman $peminjaman)
    {
        return $this->processDecision($request, $peminjaman, 'Ditolak');
    }

    public function serahTerima(Request $request, Peminjaman $peminjaman)
    {
        $validated = $request->validate([
            'catatan' => ['nullable', 'string', 'max:1000'],
            'detail' => ['required', 'array', 'min:1'],
            'detail.*.detail_peminjaman_id' => ['required', 'integer', 'distinct'],
            'detail.*.jumlah_diserahkan' => ['nullable', 'integer', 'min:1'],
        ], [
            'detail.required' => 'Tambahkan minimal satu barang yang diserahkan.',
            'detail.*.detail_peminjaman_id.distinct' => 'Setiap detail barang hanya boleh dicatat satu kali.',
            'detail.*.jumlah_diserahkan.min' => 'Jumlah yang diserahkan harus minimal 1.',
        ]);

        $details = collect($validated['detail'])
            ->filter(fn (array $detail) => filled($detail['jumlah_diserahkan'] ?? null));

        if ($details->isEmpty()) {
            throw ValidationException::withMessages([
                'detail' => ['Masukkan jumlah untuk minimal satu barang yang diserahkan.'],
            ]);
        }

        try {
            DB::transaction(function () use ($peminjaman, $validated, $details, $request) {
                $peminjaman = Peminjaman::whereKey($peminjaman->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($peminjaman->status !== 'Disetujui') {
                    throw ValidationException::withMessages([
                        'peminjaman' => ['Serah terima hanya dapat dilakukan untuk pengajuan yang berstatus Disetujui.'],
                    ]);
                }

                $serahTerima = SerahTerima::create([
                    'peminjaman_id' => $peminjaman->id,
                    'admin_id' => $request->user()->id,
                    'tanggal_serah' => now(),
                    'catatan' => $validated['catatan'] ?? null,
                ]);

                foreach ($details as $detail) {
                    $detailPeminjaman = $peminjaman->detailPeminjaman()
                        ->whereKey($detail['detail_peminjaman_id'])
                        ->lockForUpdate()
                        ->first();

                    if (! $detailPeminjaman) {
                        throw ValidationException::withMessages([
                            'detail' => ['Detail barang tidak termasuk dalam pengajuan ini.'],
                        ]);
                    }

                    $jumlahSudahDiserahkan = $detailPeminjaman->detailSerahTerima()
                        ->sum('jumlah_diserahkan');

                    $jumlahBelumDiserahkan = $detailPeminjaman->jumlah - $jumlahSudahDiserahkan;

                    if ($detail['jumlah_diserahkan'] > $jumlahBelumDiserahkan) {
                        throw ValidationException::withMessages([
                            'detail' => ["Jumlah {$detailPeminjaman->barang->nama_barang} melebihi sisa yang belum diserahkan ({$jumlahBelumDiserahkan})."],
                        ]);
                    }

                    $barang = Barang::whereKey($detailPeminjaman->barang_id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($detail['jumlah_diserahkan'] > $barang->stok_tersedia) {
                        throw ValidationException::withMessages([
                            'detail' => ["Jumlah {$barang->nama_barang} melebihi stok tersedia ({$barang->stok_tersedia})."],
                        ]);
                    }

                    $serahTerima->detailSerahTerima()->create([
                        'detail_peminjaman_id' => $detailPeminjaman->id,
                        'jumlah_diserahkan' => $detail['jumlah_diserahkan'],
                    ]);

                    $barang->decrement('stok_tersedia', $detail['jumlah_diserahkan']);
                }

                $seluruhBarangSudahDiserahkan = $peminjaman->detailPeminjaman()
                    ->get()
                    ->every(function ($detailPeminjaman) {
                        $jumlahSudahDiserahkan = $detailPeminjaman->detailSerahTerima()
                            ->sum('jumlah_diserahkan');

                        return $jumlahSudahDiserahkan >= $detailPeminjaman->jumlah;
                    });

                if ($seluruhBarangSudahDiserahkan) {
                    $peminjaman->update(['status' => 'Diproses']);
                }
            });
        } catch (ValidationException $exception) {
            throw $exception;
        }

        return redirect()
            ->route('admin.peminjaman.show', $peminjaman)
            ->with('success', 'Serah terima barang berhasil dicatat dan stok telah diperbarui.');
    }

    private function processDecision(Request $request, Peminjaman $peminjaman, string $decision)
    {
        $validated = $request->validate([
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            DB::transaction(function () use ($peminjaman, $validated, $decision, $request) {
                $peminjaman = Peminjaman::whereKey($peminjaman->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($peminjaman->status !== 'Menunggu') {
                    throw new \RuntimeException('Pengajuan peminjaman ini sudah diproses.');
                }

                if ($decision === 'Disetujui') {
                    $adaKekuranganStok = false;
                    $detailPeminjaman = $peminjaman->detailPeminjaman()
                        ->orderBy('barang_id')
                        ->get();

                    foreach ($detailPeminjaman->groupBy('barang_id') as $barangId => $details) {
                        $barang = Barang::whereKey($barangId)
                            ->lockForUpdate()
                            ->firstOrFail();
                        $tanggalMulaiKebutuhan = $details->pluck('tanggal_pinjam')->unique();
                        $jumlahPuncakDiminta = $tanggalMulaiKebutuhan->max(function ($tanggal) use ($details) {
                            return $details
                                ->filter(fn ($detail) => $detail->tanggal_pinjam <= $tanggal && $detail->tanggal_kembali >= $tanggal)
                                ->sum('jumlah');
                        });

                        if ($jumlahPuncakDiminta > $barang->stok_tersedia) {
                            $adaKekuranganStok = true;
                        }
                    }

                    if ($adaKekuranganStok && blank($validated['catatan'] ?? null)) {
                        throw ValidationException::withMessages([
                            'catatan' => ['Catatan konfirmasi Staff wajib diisi karena ada barang yang stoknya belum mencukupi.'],
                        ]);
                    }
                }

                $peminjaman->persetujuanPeminjaman()->create([
                    'admin_id' => $request->user()->id,
                    'keputusan' => $decision,
                    'catatan' => $validated['catatan'] ?? null,
                    'diproses_at' => now(),
                ]);

                $peminjaman->update(['status' => $decision]);
            });
        } catch (\RuntimeException $exception) {
            return redirect()
                ->back()
                ->with('error', $exception->getMessage());
        }

        $message = $decision === 'Disetujui'
            ? 'Pengajuan peminjaman telah disetujui.'
            : 'Pengajuan peminjaman telah ditolak.';

        return redirect()
            ->route('admin.peminjaman.index')
            ->with('success', $message);
    }

    public function index(Request $request)
    {
        $peminjaman = Peminjaman::with('detailPeminjaman.barang')
            ->where('user_id', $request->user()->id)
            ->latest('tanggal_pengajuan')
            ->paginate(10);

        return view('staff.peminjaman.index', compact('peminjaman'));
    }

    public function create(Request $request)
    {
        $barang = Barang::with('kategori')
            ->where('stok_tersedia', '>', 0)
            ->orderBy('nama_barang')
            ->get();
        $keperluanOptions = self::COMMON_PURPOSES;
        $borrower = $request->user();

        return view('staff.peminjaman.create', compact('barang', 'keperluanOptions', 'borrower'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_pinjam' => ['nullable', 'date'],
            'tanggal_kembali' => ['nullable', 'date'],
            'keperluan' => ['nullable', 'string', 'max:1000'],
            'keperluan_preset' => ['nullable', Rule::in(self::COMMON_PURPOSES)],
            'keperluan_custom' => ['nullable', 'required_if:keperluan_preset,Lainnya', 'string', 'max:1000'],
            'barang' => ['required', 'array', 'min:1'],
            'barang.*.barang_id' => ['required', 'integer', 'exists:barang,id'],
            'barang.*.jumlah' => ['required', 'integer', 'min:1'],
            'barang.*.tanggal_pinjam' => ['nullable', 'date', 'after_or_equal:today'],
            'barang.*.tanggal_kembali' => ['nullable', 'date'],
        ], [
            'barang.required' => 'Tambahkan minimal satu barang.',
            'barang.min' => 'Tambahkan minimal satu barang.',
            'barang.*.barang_id.exists' => 'Barang yang dipilih tidak ditemukan.',
            'barang.*.jumlah.min' => 'Jumlah setiap barang harus minimal 1.',
            'keperluan_custom.required_if' => 'Isi keperluan lainnya.',
        ]);

        $keperluan = $validated['keperluan_preset'] ?? null;
        if ($keperluan === 'Lainnya') {
            $keperluan = $validated['keperluan_custom'] ?? null;
        } elseif ($keperluan === null) {
            $keperluan = $validated['keperluan'] ?? null;
        }

        if (blank($keperluan)) {
            throw ValidationException::withMessages([
                'keperluan_preset' => ['Pilih keperluan umum atau pilih Lainnya dan isi keterangannya.'],
            ]);
        }

        $details = collect($validated['barang'])->map(function (array $detail, int $index) use ($validated) {
            $detail['tanggal_pinjam'] = $detail['tanggal_pinjam'] ?? $validated['tanggal_pinjam'] ?? null;
            $detail['tanggal_kembali'] = $detail['tanggal_kembali'] ?? $validated['tanggal_kembali'] ?? null;

            if (blank($detail['tanggal_pinjam'])) {
                throw ValidationException::withMessages([
                    "barang.{$index}.tanggal_pinjam" => ['Tanggal pinjam wajib diisi untuk setiap barang.'],
                ]);
            }

            if (blank($detail['tanggal_kembali'])) {
                throw ValidationException::withMessages([
                    "barang.{$index}.tanggal_kembali" => ['Tanggal kembali wajib diisi untuk setiap barang.'],
                ]);
            }

            if (strtotime($detail['tanggal_pinjam']) < strtotime(today()->toDateString())) {
                throw ValidationException::withMessages([
                    "barang.{$index}.tanggal_pinjam" => ['Tanggal pinjam tidak boleh di masa lalu.'],
                ]);
            }

            if (strtotime($detail['tanggal_kembali']) < strtotime($detail['tanggal_pinjam'])) {
                throw ValidationException::withMessages([
                    "barang.{$index}.tanggal_kembali" => ['Tanggal kembali harus sama atau setelah tanggal pinjam.'],
                ]);
            }

            return $detail;
        });

        $scheduleKeys = [];
        foreach ($details as $index => $detail) {
            $scheduleKey = implode('|', [
                $detail['barang_id'],
                $detail['tanggal_pinjam'],
                $detail['tanggal_kembali'],
            ]);

            if (isset($scheduleKeys[$scheduleKey])) {
                throw ValidationException::withMessages([
                    "barang.{$index}.barang_id" => ['Barang dengan jadwal yang sama hanya boleh dicantumkan satu kali.'],
                ]);
            }

            $scheduleKeys[$scheduleKey] = true;
        }

        $details = $details->values();

        $tanggalPinjamHeader = $details->min('tanggal_pinjam');
        $tanggalKembaliHeader = $details->max('tanggal_kembali');

        DB::transaction(function () use ($details, $request, $keperluan, $tanggalPinjamHeader, $tanggalKembaliHeader) {
            foreach ($details->groupBy('barang_id') as $barangId => $barangDetails) {
                $barang = Barang::whereKey($barangId)
                    ->lockForUpdate()
                    ->firstOrFail();

                $tanggalMulaiKebutuhan = $barangDetails->pluck('tanggal_pinjam')->unique();
                $jumlahPuncakDiminta = $tanggalMulaiKebutuhan->max(function ($tanggal) use ($barangDetails) {
                    return $barangDetails
                        ->filter(fn (array $detail) => $detail['tanggal_pinjam'] <= $tanggal && $detail['tanggal_kembali'] >= $tanggal)
                        ->sum('jumlah');
                });

                if ($jumlahPuncakDiminta > $barang->stok_tersedia) {
                    throw ValidationException::withMessages([
                        'barang' => ["Jumlah {$barang->nama_barang} yang jadwalnya bersamaan melebihi stok tersedia ({$barang->stok_tersedia})."],
                    ]);
                }
            }

            $peminjaman = Peminjaman::create([
                'user_id' => $request->user()->id,
                'tanggal_pengajuan' => now(),
                'tanggal_pinjam' => $tanggalPinjamHeader,
                'tanggal_kembali' => $tanggalKembaliHeader,
                'keperluan' => $keperluan,
                'status' => 'Menunggu',
            ]);

            foreach ($details as $detail) {
                $peminjaman->detailPeminjaman()->create([
                    'barang_id' => $detail['barang_id'],
                    'jumlah' => $detail['jumlah'],
                    'tanggal_pinjam' => $detail['tanggal_pinjam'],
                    'tanggal_kembali' => $detail['tanggal_kembali'],
                ]);
            }
        });

        return redirect()
            ->route('staff.peminjaman.index')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim.');
    }
}
