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

        return view('admin.peminjaman.show', compact('peminjaman'));
    }

    public function pengembalian(Request $request, Peminjaman $peminjaman)
    {
        $validated = $request->validate([
            'catatan' => ['nullable', 'string', 'max:1000'],
            'detail' => ['required', 'array', 'min:1'],
            'detail.*.detail_serah_terima_id' => ['required', 'integer', 'distinct'],
            'detail.*.jumlah_dikembalikan' => ['nullable', 'integer', 'min:1'],
            'detail.*.kondisi_kembali' => [
                'nullable',
                Rule::in(['Baik', 'Rusak Ringan', 'Rusak Berat', 'Hilang']),
            ],
        ], [
            'detail.required' => 'Pilih minimal satu barang yang dikembalikan.',
            'detail.*.detail_serah_terima_id.distinct' => 'Setiap detail serah terima hanya boleh dicatat satu kali.',
            'detail.*.jumlah_dikembalikan.min' => 'Jumlah yang dikembalikan harus minimal 1.',
        ]);

        $details = collect($validated['detail'])
            ->filter(fn (array $detail) => filled($detail['jumlah_dikembalikan'] ?? null));

        if ($details->isEmpty()) {
            throw ValidationException::withMessages([
                'detail' => ['Isi jumlah dan kondisi untuk minimal satu barang yang dikembalikan.'],
            ]);
        }

        foreach ($details as $detail) {
            if (blank($detail['kondisi_kembali'] ?? null)) {
                throw ValidationException::withMessages([
                    'detail' => ['Kondisi wajib dipilih untuk setiap barang yang dikembalikan.'],
                ]);
            }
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
                $jumlahDikembalikan = (int) $detail['jumlah_dikembalikan'];

                if ($jumlahDikembalikan > $jumlahBelumDikembalikan) {
                    throw ValidationException::withMessages([
                        'detail' => ['Jumlah yang dikembalikan melebihi sisa jumlah yang telah diserahkan.'],
                    ]);
                }

                $barang = Barang::whereKey($detailSerahTerima->detailPeminjaman->barang_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $detail['kondisi_kembali'] === 'Baik'
                    && $barang->stok_tersedia + $jumlahDikembalikan > $barang->stok_total
                ) {
                    throw ValidationException::withMessages([
                        'detail' => ["Stok tersedia {$barang->nama_barang} akan melebihi stok total."],
                    ]);
                }

                $preparedDetails[] = [
                    'detail_serah_terima' => $detailSerahTerima,
                    'barang' => $barang,
                    'jumlah_dikembalikan' => $jumlahDikembalikan,
                    'kondisi_kembali' => $detail['kondisi_kembali'],
                ];
            }

            $pengembalian = Pengembalian::create([
                'peminjaman_id' => $peminjaman->id,
                'admin_id' => $request->user()->id,
                'tanggal_pengembalian' => now(),
                'catatan' => $validated['catatan'] ?? null,
            ]);

            foreach ($preparedDetails as $detail) {
                $pengembalian->detailPengembalian()->create([
                    'detail_serah_terima_id' => $detail['detail_serah_terima']->id,
                    'jumlah_dikembalikan' => $detail['jumlah_dikembalikan'],
                    'kondisi_kembali' => $detail['kondisi_kembali'],
                ]);

                if ($detail['kondisi_kembali'] === 'Baik') {
                    $detail['barang']->increment('stok_tersedia', $detail['jumlah_dikembalikan']);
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
            'detail.*.jumlah_diserahkan' => ['required', 'integer', 'min:1'],
        ], [
            'detail.required' => 'Tambahkan minimal satu barang yang diserahkan.',
            'detail.*.detail_peminjaman_id.distinct' => 'Setiap detail barang hanya boleh dicatat satu kali.',
            'detail.*.jumlah_diserahkan.min' => 'Jumlah yang diserahkan harus minimal 1.',
        ]);

        try {
            DB::transaction(function () use ($peminjaman, $validated, $request) {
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

                foreach ($validated['detail'] as $detail) {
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

    public function create()
    {
        $barang = Barang::with('kategori')
            ->where('stok_tersedia', '>', 0)
            ->orderBy('nama_barang')
            ->get();

        return view('staff.peminjaman.create', compact('barang'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_pinjam' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_kembali' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'keperluan' => ['required', 'string', 'max:1000'],
            'barang' => ['required', 'array', 'min:1'],
            'barang.*.barang_id' => ['required', 'integer', 'distinct', 'exists:barang,id'],
            'barang.*.jumlah' => ['required', 'integer', 'min:1'],
        ], [
            'barang.required' => 'Tambahkan minimal satu barang.',
            'barang.min' => 'Tambahkan minimal satu barang.',
            'barang.*.barang_id.distinct' => 'Setiap barang hanya boleh dipilih satu kali.',
            'barang.*.barang_id.exists' => 'Barang yang dipilih tidak ditemukan.',
            'barang.*.jumlah.min' => 'Jumlah setiap barang harus minimal 1.',
        ]);

        try {
            DB::transaction(function () use ($validated, $request) {
                foreach ($validated['barang'] as $detail) {
                    $barang = Barang::whereKey($detail['barang_id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($detail['jumlah'] > $barang->stok_tersedia) {
                        throw ValidationException::withMessages([
                            'barang' => ["Jumlah {$barang->nama_barang} melebihi stok tersedia ({$barang->stok_tersedia})."],
                        ]);
                    }
                }

                $peminjaman = Peminjaman::create([
                    'user_id' => $request->user()->id,
                    'tanggal_pengajuan' => now(),
                    'tanggal_pinjam' => $validated['tanggal_pinjam'],
                    'tanggal_kembali' => $validated['tanggal_kembali'],
                    'keperluan' => $validated['keperluan'],
                    'status' => 'Menunggu',
                ]);

                foreach ($validated['barang'] as $detail) {
                    $peminjaman->detailPeminjaman()->create([
                        'barang_id' => $detail['barang_id'],
                        'jumlah' => $detail['jumlah'],
                    ]);
                }
            });
        } catch (ValidationException $exception) {
            throw $exception;
        }

        return redirect()
            ->route('staff.peminjaman.index')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim.');
    }
}
