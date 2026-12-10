<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\PersetujuanPeminjaman;
use App\Models\Role;
use App\Models\SerahTerima;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PeminjamanSubmissionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('nama_role');
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id');
            $table->string('nama');
            $table->string('email')->unique();
            $table->string('password');
            $table->timestamps();
        });

        Schema::create('kategori_barang', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori');
            $table->text('deskripsi')->nullable();
        });

        Schema::create('barang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id');
            $table->string('kode_barang')->unique();
            $table->string('nama_barang');
            $table->integer('stok_total')->default(0);
            $table->integer('stok_tersedia')->default(0);
            $table->string('kondisi')->default('Baik');
        });

        Schema::create('ruangan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_ruangan')->unique();
            $table->string('nama_ruangan');
            $table->string('lokasi');
            $table->integer('kapasitas');
            $table->text('fasilitas')->nullable();
            $table->string('status')->default('Aktif');
        });

        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->timestamp('tanggal_pengajuan');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali');
            $table->text('keperluan');
            $table->string('status');
        });

        Schema::create('detail_peminjaman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peminjaman_id');
            $table->foreignId('barang_id');
            $table->integer('jumlah');
            $table->date('tanggal_pinjam')->nullable();
            $table->date('tanggal_kembali')->nullable();
            $table->unique(['peminjaman_id', 'barang_id', 'tanggal_pinjam', 'tanggal_kembali']);
        });

        Schema::create('persetujuan_peminjaman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peminjaman_id');
            $table->foreignId('admin_id');
            $table->string('keputusan');
            $table->text('catatan')->nullable();
            $table->timestamp('diproses_at');
        });

        Schema::create('serah_terima', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peminjaman_id');
            $table->foreignId('admin_id');
            $table->timestamp('tanggal_serah');
            $table->text('catatan')->nullable();
        });

        Schema::create('detail_serah_terima', function (Blueprint $table) {
            $table->id();
            $table->foreignId('serah_terima_id');
            $table->foreignId('detail_peminjaman_id');
            $table->integer('jumlah_diserahkan');
        });

        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peminjaman_id');
            $table->foreignId('admin_id');
            $table->timestamp('tanggal_pengembalian');
            $table->text('catatan')->nullable();
        });

        Schema::create('detail_pengembalian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengembalian_id');
            $table->foreignId('detail_serah_terima_id');
            $table->integer('jumlah_dikembalikan');
            $table->string('kondisi_kembali');
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('detail_pengembalian');
        Schema::dropIfExists('pengembalian');
        Schema::dropIfExists('detail_serah_terima');
        Schema::dropIfExists('serah_terima');
        Schema::dropIfExists('persetujuan_peminjaman');
        Schema::dropIfExists('detail_peminjaman');
        Schema::dropIfExists('peminjaman');
        Schema::dropIfExists('ruangan');
        Schema::dropIfExists('barang');
        Schema::dropIfExists('kategori_barang');
        Schema::dropIfExists('users');
        Schema::dropIfExists('roles');

        parent::tearDown();
    }

    private function createUser(string $roleName): User
    {
        $role = Role::create(['nama_role' => $roleName]);

        return User::create([
            'role_id' => $role->id,
            'nama' => $roleName,
            'email' => strtolower($roleName).'@example.test',
            'password' => bcrypt('password'),
        ]);
    }

    private function createBarang(int $stock = 5): Barang
    {
        $kategoriId = DB::table('kategori_barang')->insertGetId([
            'nama_kategori' => 'Peralatan',
            'deskripsi' => null,
        ]);

        return Barang::create([
            'kategori_id' => $kategoriId,
            'kode_barang' => 'BRG-'.uniqid(),
            'nama_barang' => 'Laptop',
            'stok_total' => $stock,
            'stok_tersedia' => $stock,
            'kondisi' => 'Baik',
        ]);
    }

    private function createDiprosesPeminjaman(User $staff, User $admin, Barang $barang, int $jumlah): array
    {
        $peminjaman = Peminjaman::create([
            'user_id' => $staff->id,
            'tanggal_pengajuan' => now(),
            'tanggal_pinjam' => now()->subDays(2)->toDateString(),
            'tanggal_kembali' => now()->addDay()->toDateString(),
            'keperluan' => 'Untuk rapat',
            'status' => 'Diproses',
        ]);
        $detailPeminjaman = $peminjaman->detailPeminjaman()->create([
            'barang_id' => $barang->id,
            'jumlah' => $jumlah,
        ]);
        $serahTerima = SerahTerima::create([
            'peminjaman_id' => $peminjaman->id,
            'admin_id' => $admin->id,
            'tanggal_serah' => now()->subDay(),
            'catatan' => null,
        ]);
        $detailSerahTerima = $serahTerima->detailSerahTerima()->create([
            'detail_peminjaman_id' => $detailPeminjaman->id,
            'jumlah_diserahkan' => $jumlah,
        ]);

        return [$peminjaman, $detailSerahTerima];
    }

    public function test_staff_can_submit_one_header_with_multiple_details(): void
    {
        $staff = $this->createUser('Staff');
        $barangA = $this->createBarang(5);
        $barangB = $this->createBarang(3);

        $response = $this->actingAs($staff)->post(route('staff.peminjaman.store'), [
            'tanggal_pinjam' => now()->addDay()->toDateString(),
            'tanggal_kembali' => now()->addDays(3)->toDateString(),
            'keperluan' => 'Untuk rapat kerja',
            'barang' => [
                ['barang_id' => $barangA->id, 'jumlah' => 2],
                ['barang_id' => $barangB->id, 'jumlah' => 1],
            ],
        ]);

        $response->assertRedirect(route('staff.peminjaman.index'));
        $response->assertSessionHas('success');

        $page = $this->get(route('staff.peminjaman.index'))
            ->assertOk()
            ->assertSeeText('Pengajuan peminjaman berhasil dikirim.');
        $this->assertSame(
            1,
            substr_count($page->getContent(), 'Pengajuan peminjaman berhasil dikirim.')
        );

        $peminjaman = Peminjaman::with('detailPeminjaman')->firstOrFail();

        $this->assertSame($staff->id, $peminjaman->user_id);
        $this->assertSame('Menunggu', $peminjaman->status);
        $this->assertNotNull($peminjaman->tanggal_pengajuan);
        $this->assertCount(2, $peminjaman->detailPeminjaman);
        $this->assertSame(5, $barangA->fresh()->stok_tersedia);
        $this->assertSame(3, $barangB->fresh()->stok_tersedia);
    }

    public function test_admin_cannot_submit_staff_peminjaman(): void
    {
        $admin = $this->createUser('Admin');

        $response = $this->actingAs($admin)->get(route('staff.peminjaman.create'));

        $response->assertForbidden();
    }

    public function test_duplicate_barang_and_invalid_stock_are_rejected(): void
    {
        $staff = $this->createUser('Staff');
        $barang = $this->createBarang(2);

        $duplicateResponse = $this->actingAs($staff)->post(route('staff.peminjaman.store'), [
            'tanggal_pinjam' => now()->addDay()->toDateString(),
            'tanggal_kembali' => now()->addDays(2)->toDateString(),
            'keperluan' => 'Untuk rapat',
            'barang' => [
                ['barang_id' => $barang->id, 'jumlah' => 1],
                ['barang_id' => $barang->id, 'jumlah' => 1],
            ],
        ]);

        $duplicateResponse->assertSessionHasErrors('barang.1.barang_id');
        $this->assertSame(0, Peminjaman::count());

        $stockResponse = $this->actingAs($staff)->post(route('staff.peminjaman.store'), [
            'tanggal_pinjam' => now()->addDay()->toDateString(),
            'tanggal_kembali' => now()->addDays(2)->toDateString(),
            'keperluan' => 'Untuk rapat',
            'barang' => [
                ['barang_id' => $barang->id, 'jumlah' => 3],
            ],
        ]);

        $stockResponse->assertSessionHasErrors('barang');
        $this->assertSame(0, Peminjaman::count());
        $this->assertSame(2, $barang->fresh()->stok_tersedia);
    }

    public function test_required_fields_and_date_range_are_validated(): void
    {
        $staff = $this->createUser('Staff');
        $barang = $this->createBarang();

        $response = $this->actingAs($staff)->post(route('staff.peminjaman.store'), [
            'keperluan_preset' => 'Lainnya',
            'keperluan_custom' => 'Keperluan acara magang',
            'barang' => [[
                'barang_id' => $barang->id,
                'jumlah' => 1,
                'tanggal_pinjam' => now()->addDays(5)->toDateString(),
                'tanggal_kembali' => now()->addDay()->toDateString(),
            ]],
        ]);

        $response->assertSessionHasErrors('barang.0.tanggal_kembali');
        $this->assertSame(0, Peminjaman::count());

        $missingPurpose = $this->actingAs($staff)->post(route('staff.peminjaman.store'), [
            'barang' => [[
                'barang_id' => $barang->id,
                'jumlah' => 1,
                'tanggal_pinjam' => now()->addDay()->toDateString(),
                'tanggal_kembali' => now()->addDays(2)->toDateString(),
            ]],
        ]);
        $missingPurpose->assertSessionHasErrors('keperluan_preset');
        $this->assertSame(0, Peminjaman::count());
    }

    public function test_admin_can_approve_a_waiting_peminjaman_atomically(): void
    {
        $admin = $this->createUser('Admin');
        $staff = $this->createUser('Staff');
        $barang = $this->createBarang(5);

        $peminjaman = Peminjaman::create([
            'user_id' => $staff->id,
            'tanggal_pengajuan' => now(),
            'tanggal_pinjam' => now()->addDay()->toDateString(),
            'tanggal_kembali' => now()->addDays(3)->toDateString(),
            'keperluan' => 'Untuk rapat',
            'status' => 'Menunggu',
        ]);
        $peminjaman->detailPeminjaman()->create([
            'barang_id' => $barang->id,
            'jumlah' => 2,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.peminjaman.approve', $peminjaman), [
            'catatan' => 'Disetujui untuk kegiatan kantor.',
        ]);

        $response->assertRedirect(route('admin.peminjaman.index'));
        $this->assertSame('Disetujui', $peminjaman->fresh()->status);
        $this->assertSame(5, $barang->fresh()->stok_tersedia);

        $persetujuan = PersetujuanPeminjaman::firstOrFail();
        $this->assertSame($peminjaman->id, $persetujuan->peminjaman_id);
        $this->assertSame($admin->id, $persetujuan->admin_id);
        $this->assertSame('Disetujui', $persetujuan->keputusan);
        $this->assertSame('Disetujui untuk kegiatan kantor.', $persetujuan->catatan);
    }

    public function test_admin_can_reject_a_waiting_peminjaman(): void
    {
        $admin = $this->createUser('Admin');
        $staff = $this->createUser('Staff');
        $barang = $this->createBarang(5);

        $peminjaman = Peminjaman::create([
            'user_id' => $staff->id,
            'tanggal_pengajuan' => now(),
            'tanggal_pinjam' => now()->addDay()->toDateString(),
            'tanggal_kembali' => now()->addDays(3)->toDateString(),
            'keperluan' => 'Untuk rapat',
            'status' => 'Menunggu',
        ]);
        $peminjaman->detailPeminjaman()->create([
            'barang_id' => $barang->id,
            'jumlah' => 2,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.peminjaman.reject', $peminjaman), [
            'catatan' => 'Kegiatan dibatalkan.',
        ]);

        $response->assertRedirect(route('admin.peminjaman.index'));
        $this->assertSame('Ditolak', $peminjaman->fresh()->status);
        $this->assertSame(5, $barang->fresh()->stok_tersedia);
        $this->assertSame('Ditolak', PersetujuanPeminjaman::firstOrFail()->keputusan);
    }

    public function test_only_waiting_peminjaman_can_be_processed_once(): void
    {
        $admin = $this->createUser('Admin');
        $staff = $this->createUser('Staff');
        $peminjaman = Peminjaman::create([
            'user_id' => $staff->id,
            'tanggal_pengajuan' => now(),
            'tanggal_pinjam' => now()->addDay()->toDateString(),
            'tanggal_kembali' => now()->addDays(3)->toDateString(),
            'keperluan' => 'Untuk rapat',
            'status' => 'Menunggu',
        ]);

        $this->actingAs($admin)->post(route('admin.peminjaman.approve', $peminjaman));

        $secondResponse = $this->actingAs($admin)->post(route('admin.peminjaman.reject', $peminjaman));

        $secondResponse->assertRedirect();
        $secondResponse->assertSessionHas('error');
        $this->assertSame('Disetujui', $peminjaman->fresh()->status);
        $this->assertSame(1, PersetujuanPeminjaman::count());
    }

    public function test_staff_cannot_access_or_process_admin_peminjaman(): void
    {
        $staff = $this->createUser('Staff');
        $peminjaman = Peminjaman::create([
            'user_id' => $staff->id,
            'tanggal_pengajuan' => now(),
            'tanggal_pinjam' => now()->addDay()->toDateString(),
            'tanggal_kembali' => now()->addDays(3)->toDateString(),
            'keperluan' => 'Untuk rapat',
            'status' => 'Menunggu',
        ]);

        $this->actingAs($staff)
            ->get(route('admin.peminjaman.index'))
            ->assertForbidden();

        $this->actingAs($staff)
            ->post(route('admin.peminjaman.approve', $peminjaman))
            ->assertForbidden();
    }

    public function test_admin_can_do_partial_serah_terima_and_stock_is_decremented(): void
    {
        $admin = $this->createUser('Admin');
        $staff = $this->createUser('Staff');
        $barang = $this->createBarang(5);

        $peminjaman = Peminjaman::create([
            'user_id' => $staff->id,
            'tanggal_pengajuan' => now(),
            'tanggal_pinjam' => now()->addDay()->toDateString(),
            'tanggal_kembali' => now()->addDays(3)->toDateString(),
            'keperluan' => 'Untuk rapat',
            'status' => 'Disetujui',
        ]);
        $detail = $peminjaman->detailPeminjaman()->create([
            'barang_id' => $barang->id,
            'jumlah' => 2,
        ]);

        $response = $this->actingAs($admin)->post(
            route('admin.peminjaman.serah-terima', $peminjaman),
            [
                'catatan' => 'Barang diserahkan sebagian.',
                'detail' => [[
                    'detail_peminjaman_id' => $detail->id,
                    'jumlah_diserahkan' => 1,
                ]],
            ]
        );

        $response->assertRedirect(route('admin.peminjaman.show', $peminjaman));
        $this->assertSame('Disetujui', $peminjaman->fresh()->status);
        $this->assertSame(4, $barang->fresh()->stok_tersedia);
        $this->assertDatabaseHas('detail_serah_terima', [
            'detail_peminjaman_id' => $detail->id,
            'jumlah_diserahkan' => 1,
        ]);

        $completeResponse = $this->actingAs($admin)->post(
            route('admin.peminjaman.serah-terima', $peminjaman),
            [
                'detail' => [[
                    'detail_peminjaman_id' => $detail->id,
                    'jumlah_diserahkan' => 1,
                ]],
            ]
        );

        $completeResponse->assertSessionHasNoErrors();
        $this->assertSame('Diproses', $peminjaman->fresh()->status);
        $this->assertSame(3, $barang->fresh()->stok_tersedia);
    }

    public function test_serah_terima_cannot_exceed_requested_or_available_stock(): void
    {
        $admin = $this->createUser('Admin');
        $staff = $this->createUser('Staff');
        $barang = $this->createBarang(2);

        $peminjaman = Peminjaman::create([
            'user_id' => $staff->id,
            'tanggal_pengajuan' => now(),
            'tanggal_pinjam' => now()->addDay()->toDateString(),
            'tanggal_kembali' => now()->addDays(3)->toDateString(),
            'keperluan' => 'Untuk rapat',
            'status' => 'Disetujui',
        ]);
        $detail = $peminjaman->detailPeminjaman()->create([
            'barang_id' => $barang->id,
            'jumlah' => 1,
        ]);

        $response = $this->actingAs($admin)->post(
            route('admin.peminjaman.serah-terima', $peminjaman),
            [
                'detail' => [[
                    'detail_peminjaman_id' => $detail->id,
                    'jumlah_diserahkan' => 2,
                ]],
            ]
        );

        $response->assertSessionHasErrors('detail');
        $this->assertSame('Disetujui', $peminjaman->fresh()->status);
        $this->assertSame(2, $barang->fresh()->stok_tersedia);
        $this->assertSame(0, DB::table('detail_serah_terima')->count());
    }

    public function test_staff_cannot_process_serah_terima(): void
    {
        $staff = $this->createUser('Staff');
        $barang = $this->createBarang(2);

        $peminjaman = Peminjaman::create([
            'user_id' => $staff->id,
            'tanggal_pengajuan' => now(),
            'tanggal_pinjam' => now()->addDay()->toDateString(),
            'tanggal_kembali' => now()->addDays(3)->toDateString(),
            'keperluan' => 'Untuk rapat',
            'status' => 'Disetujui',
        ]);
        $detail = $peminjaman->detailPeminjaman()->create([
            'barang_id' => $barang->id,
            'jumlah' => 1,
        ]);

        $response = $this->actingAs($staff)->post(
            route('admin.peminjaman.serah-terima', $peminjaman),
            [
                'detail' => [[
                    'detail_peminjaman_id' => $detail->id,
                    'jumlah_diserahkan' => 1,
                ]],
            ]
        );

        $response->assertForbidden();
        $this->assertSame(2, $barang->fresh()->stok_tersedia);
    }

    public function test_admin_can_record_partial_returns_and_only_good_items_restore_stock(): void
    {
        $staff = $this->createUser('Staff');
        $admin = $this->createUser('Admin');
        $barang = $this->createBarang(10);
        $barang->update(['stok_tersedia' => 7]);
        [$peminjaman, $detailSerahTerima] = $this->createDiprosesPeminjaman(
            $staff,
            $admin,
            $barang,
            3
        );

        $this->actingAs($admin)
            ->get(route('admin.peminjaman.show', $peminjaman))
            ->assertOk();

        $partialResponse = $this->actingAs($admin)->post(
            route('admin.peminjaman.pengembalian', $peminjaman),
            [
                'catatan' => 'Satu barang kembali dalam kondisi baik.',
                'detail' => [[
                    'detail_serah_terima_id' => $detailSerahTerima->id,
                    'jumlah_baik' => 1,
                ]],
            ]
        );

        $partialResponse->assertRedirect(route('admin.peminjaman.show', $peminjaman));
        $this->assertSame('Diproses', $peminjaman->fresh()->status);
        $this->assertSame(8, $barang->fresh()->stok_tersedia);
        $this->assertDatabaseHas('detail_pengembalian', [
            'detail_serah_terima_id' => $detailSerahTerima->id,
            'jumlah_dikembalikan' => 1,
            'kondisi_kembali' => 'Baik',
        ]);

        $finalResponse = $this->actingAs($admin)->post(
            route('admin.peminjaman.pengembalian', $peminjaman),
            [
                'detail' => [[
                    'detail_serah_terima_id' => $detailSerahTerima->id,
                    'jumlah_baik' => 1,
                    'jumlah_rusak_ringan' => 1,
                ]],
            ]
        );

        $finalResponse->assertSessionHasNoErrors();
        $this->assertSame('Selesai', $peminjaman->fresh()->status);
        $this->assertSame(9, $barang->fresh()->stok_tersedia);
        $this->assertSame(2, DB::table('pengembalian')->count());
        $this->assertSame(3, DB::table('detail_pengembalian')->count());
    }

    public function test_return_cannot_exceed_delivered_quantity_and_rolls_back_atomically(): void
    {
        $staff = $this->createUser('Staff');
        $admin = $this->createUser('Admin');
        $barang = $this->createBarang(10);
        $barang->update(['stok_tersedia' => 7]);
        [$peminjaman, $detailSerahTerima] = $this->createDiprosesPeminjaman(
            $staff,
            $admin,
            $barang,
            3
        );

        $response = $this->actingAs($admin)->post(
            route('admin.peminjaman.pengembalian', $peminjaman),
            [
                'detail' => [[
                    'detail_serah_terima_id' => $detailSerahTerima->id,
                    'jumlah_baik' => 4,
                ]],
            ]
        );

        $response->assertSessionHasErrors('detail');
        $this->assertSame('Diproses', $peminjaman->fresh()->status);
        $this->assertSame(7, $barang->fresh()->stok_tersedia);
        $this->assertSame(0, DB::table('pengembalian')->count());
        $this->assertSame(0, DB::table('detail_pengembalian')->count());
    }

    public function test_return_requires_a_valid_condition_and_admin_role(): void
    {
        $staff = $this->createUser('Staff');
        $admin = $this->createUser('Admin');
        $barang = $this->createBarang(10);
        $barang->update(['stok_tersedia' => 9]);
        [$peminjaman, $detailSerahTerima] = $this->createDiprosesPeminjaman(
            $staff,
            $admin,
            $barang,
            1
        );

        $invalidCondition = $this->actingAs($admin)->post(
            route('admin.peminjaman.pengembalian', $peminjaman),
            [
                'detail' => [[
                    'detail_serah_terima_id' => $detailSerahTerima->id,
                    'jumlah_baik' => 0,
                    'jumlah_rusak_ringan' => 0,
                    'jumlah_rusak_berat' => 0,
                    'jumlah_hilang' => 0,
                ]],
            ]
        );
        $invalidCondition->assertSessionHasErrors('detail');
        $this->assertSame(0, DB::table('pengembalian')->count());

        $forbidden = $this->actingAs($staff)->post(
            route('admin.peminjaman.pengembalian', $peminjaman),
            [
                'detail' => [[
                    'detail_serah_terima_id' => $detailSerahTerima->id,
                    'jumlah_baik' => 1,
                ]],
            ]
        );

        $forbidden->assertForbidden();
        $this->assertSame(9, $barang->fresh()->stok_tersedia);
    }

    public function test_staff_can_request_same_item_for_different_periods(): void
    {
        $staff = $this->createUser('Staff');
        $barang = $this->createBarang(2);
        $firstStart = now()->addDay()->toDateString();
        $firstEnd = now()->addDays(2)->toDateString();
        $secondStart = now()->addDays(4)->toDateString();
        $secondEnd = now()->addDays(5)->toDateString();

        $response = $this->actingAs($staff)->post(route('staff.peminjaman.store'), [
            'keperluan_preset' => 'Lainnya',
            'keperluan_custom' => 'Keperluan acara magang',
            'barang' => [
                [
                    'barang_id' => $barang->id,
                    'jumlah' => 1,
                    'tanggal_pinjam' => $firstStart,
                    'tanggal_kembali' => $firstEnd,
                ],
                [
                    'barang_id' => $barang->id,
                    'jumlah' => 1,
                    'tanggal_pinjam' => $secondStart,
                    'tanggal_kembali' => $secondEnd,
                ],
            ],
        ]);

        $response->assertRedirect(route('staff.peminjaman.index'));
        $peminjaman = Peminjaman::with('detailPeminjaman')->firstOrFail();
        $this->assertSame('Keperluan acara magang', $peminjaman->keperluan);
        $this->assertSame($firstStart, $peminjaman->tanggal_pinjam);
        $this->assertSame($secondEnd, $peminjaman->tanggal_kembali);
        $this->assertCount(2, $peminjaman->detailPeminjaman);
        $this->assertSame(
            [$firstStart, $secondStart],
            $peminjaman->detailPeminjaman->pluck('tanggal_pinjam')->all()
        );
    }

    public function test_t1_rejects_overlapping_item_schedules_above_available_stock(): void
    {
        $staff = $this->createUser('Staff');
        $barang = $this->createBarang(3);

        $response = $this->actingAs($staff)->post(route('staff.peminjaman.store'), [
            'keperluan_preset' => 'Kegiatan operasional',
            'barang' => [
                [
                    'barang_id' => $barang->id,
                    'jumlah' => 2,
                    'tanggal_pinjam' => now()->addDay()->toDateString(),
                    'tanggal_kembali' => now()->addDays(4)->toDateString(),
                ],
                [
                    'barang_id' => $barang->id,
                    'jumlah' => 2,
                    'tanggal_pinjam' => now()->addDays(2)->toDateString(),
                    'tanggal_kembali' => now()->addDays(5)->toDateString(),
                ],
            ],
        ]);

        $response->assertSessionHasErrors('barang');
        $this->assertSame(0, Peminjaman::count());
    }

    public function test_t2_requires_and_shows_staff_confirmation_note_when_stock_is_short(): void
    {
        $admin = $this->createUser('Admin');
        $staff = $this->createUser('Staff');
        $barang = $this->createBarang(2);
        $peminjaman = Peminjaman::create([
            'user_id' => $staff->id,
            'tanggal_pengajuan' => now(),
            'tanggal_pinjam' => now()->addDay()->toDateString(),
            'tanggal_kembali' => now()->addDays(3)->toDateString(),
            'keperluan' => 'Rapat',
            'status' => 'Menunggu',
        ]);
        $peminjaman->detailPeminjaman()->create([
            'barang_id' => $barang->id,
            'jumlah' => 3,
            'tanggal_pinjam' => now()->addDay()->toDateString(),
            'tanggal_kembali' => now()->addDays(3)->toDateString(),
        ]);

        $missingNote = $this->actingAs($admin)
            ->post(route('admin.peminjaman.approve', $peminjaman));
        $missingNote->assertSessionHasErrors('catatan');
        $this->assertSame('Menunggu', $peminjaman->fresh()->status);

        $note = 'Sudah dikonfirmasi dengan Staff; 1 unit menyusul saat tersedia.';
        $approved = $this->actingAs($admin)->post(
            route('admin.peminjaman.approve', $peminjaman),
            ['catatan' => $note]
        );
        $approved->assertRedirect(route('admin.peminjaman.index'));
        $this->assertSame('Disetujui', $peminjaman->fresh()->status);

        $this->actingAs($staff)
            ->get(route('staff.peminjaman.show', $peminjaman))
            ->assertOk()
            ->assertSee($note);
    }

    public function test_t3_allows_submitting_only_one_of_several_pending_items(): void
    {
        $admin = $this->createUser('Admin');
        $staff = $this->createUser('Staff');
        $barangA = $this->createBarang(5);
        $barangB = $this->createBarang(5);
        $peminjaman = Peminjaman::create([
            'user_id' => $staff->id,
            'tanggal_pengajuan' => now(),
            'tanggal_pinjam' => now()->addDay()->toDateString(),
            'tanggal_kembali' => now()->addDays(3)->toDateString(),
            'keperluan' => 'Rapat',
            'status' => 'Disetujui',
        ]);
        $detailA = $peminjaman->detailPeminjaman()->create([
            'barang_id' => $barangA->id,
            'jumlah' => 1,
            'tanggal_pinjam' => now()->addDay()->toDateString(),
            'tanggal_kembali' => now()->addDays(3)->toDateString(),
        ]);
        $detailB = $peminjaman->detailPeminjaman()->create([
            'barang_id' => $barangB->id,
            'jumlah' => 1,
            'tanggal_pinjam' => now()->addDays(2)->toDateString(),
            'tanggal_kembali' => now()->addDays(4)->toDateString(),
        ]);

        $response = $this->actingAs($admin)->post(
            route('admin.peminjaman.serah-terima', $peminjaman),
            [
                'detail' => [
                    ['detail_peminjaman_id' => $detailA->id, 'jumlah_diserahkan' => 1],
                    ['detail_peminjaman_id' => $detailB->id, 'jumlah_diserahkan' => null],
                ],
            ]
        );

        $response->assertSessionHasNoErrors();
        $this->assertSame('Disetujui', $peminjaman->fresh()->status);
        $this->assertSame(4, $barangA->fresh()->stok_tersedia);
        $this->assertSame(5, $barangB->fresh()->stok_tersedia);
        $this->assertSame(1, DB::table('detail_serah_terima')->count());
    }

    public function test_guest_can_register_with_read_only_role_and_browse_catalogs(): void
    {
        $adminRole = Role::create(['nama_role' => 'Admin']);

        $registration = $this->post(route('register.process'), [
            'nama' => 'Tamu Magang',
            'email' => 'intern@example.test',
            'password' => 'guest-password',
            'password_confirmation' => 'guest-password',
            'role_id' => $adminRole->id,
        ]);

        $registration->assertRedirect(route('guest.dashboard'));
        $this->assertAuthenticated();
        $this->assertSame('Guest', Auth::user()->role->nama_role);

        $barang = $this->createBarang(4);
        DB::table('ruangan')->insert([
            'kode_ruangan' => 'R-01',
            'nama_ruangan' => 'Ruang Tamu',
            'lokasi' => 'Lantai 1',
            'kapasitas' => 10,
            'fasilitas' => 'Kursi',
            'status' => 'Aktif',
        ]);

        $this->get(route('guest.barang'))->assertOk()->assertSee($barang->nama_barang);
        $this->get(route('guest.ruangan'))->assertOk()->assertSee('Ruang Tamu');
        $this->get(route('admin.peminjaman.index'))->assertForbidden();
        $this->get(route('staff.peminjaman.index'))->assertForbidden();
    }
}
