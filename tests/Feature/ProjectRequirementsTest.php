<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ProjectRequirementsTest extends TestCase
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
            $table->integer('stok_total');
            $table->integer('stok_tersedia');
            $table->string('kondisi')->default('Baik');
        });

        Schema::create('ruangan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_ruangan')->unique();
            $table->string('nama_ruangan');
            $table->string('lokasi');
            $table->integer('kapasitas');
            $table->text('fasilitas')->nullable();
            $table->string('status');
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
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali');
        });

        Schema::create('reservasi_ruangan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->foreignId('ruangan_id');
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->text('keperluan');
            $table->string('status');
            $table->timestamp('created_at');
        });

        Schema::create('persetujuan_reservasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservasi_id');
            $table->foreignId('admin_id');
            $table->string('keputusan');
            $table->text('catatan')->nullable();
            $table->timestamp('diproses_at');
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('persetujuan_reservasi');
        Schema::dropIfExists('reservasi_ruangan');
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
            'email' => strtolower($roleName).'-'.uniqid().'@example.test',
            'password' => bcrypt('password'),
        ]);
    }

    private function createCategory(string $name = 'Elektronik'): int
    {
        return DB::table('kategori_barang')->insertGetId([
            'nama_kategori' => $name,
            'deskripsi' => 'Kategori untuk pengujian',
        ]);
    }

    private function createBarang(int $kategoriId, string $code, string $name): int
    {
        return DB::table('barang')->insertGetId([
            'kategori_id' => $kategoriId,
            'kode_barang' => $code,
            'nama_barang' => $name,
            'stok_total' => 10,
            'stok_tersedia' => 8,
            'kondisi' => 'Baik',
        ]);
    }

    public function test_guest_can_browse_public_catalogs_without_authentication(): void
    {
        $categoryId = $this->createCategory();
        $this->createBarang($categoryId, 'BRG-001', 'Laptop Demo');
        DB::table('ruangan')->insert([
            'kode_ruangan' => 'R-001',
            'nama_ruangan' => 'Ruang Demo',
            'lokasi' => 'Lantai 1',
            'kapasitas' => 10,
            'fasilitas' => 'Proyektor',
            'status' => 'Aktif',
        ]);

        $this->get(route('guest.dashboard'))->assertOk();
        $this->get(route('guest.barang'))->assertOk()->assertSee('Laptop Demo');
        $this->get(route('guest.ruangan'))->assertOk()->assertSee('Ruang Demo');
        $this->get(route('availability.ruangan'))->assertOk();
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->post('/guest/barang')->assertStatus(405);
    }

    public function test_authenticated_staff_identity_is_shown_on_the_loan_form(): void
    {
        $staff = $this->createUser('Staff');
        $categoryId = $this->createCategory();
        $this->createBarang($categoryId, 'BRG-001', 'Laptop Demo');

        $this->actingAs($staff)
            ->get(route('staff.peminjaman.create'))
            ->assertOk()
            ->assertSee($staff->nama)
            ->assertSee($staff->email)
            ->assertSee('Identitas dari akun Staff yang sedang login');
    }

    public function test_public_room_calendar_shows_free_time_without_private_reservation_data(): void
    {
        $staff = $this->createUser('Staff');
        $roomId = DB::table('ruangan')->insertGetId([
            'kode_ruangan' => 'R-001',
            'nama_ruangan' => 'Ruang Demo',
            'lokasi' => 'Lantai 1',
            'kapasitas' => 10,
            'fasilitas' => null,
            'status' => 'Aktif',
        ]);
        $selectedDate = today()->addDay()->toDateString();

        DB::table('reservasi_ruangan')->insert([
            [
                'user_id' => $staff->id,
                'ruangan_id' => $roomId,
                'tanggal' => $selectedDate,
                'jam_mulai' => '09:00',
                'jam_selesai' => '10:00',
                'keperluan' => 'Rapat rahasia',
                'status' => 'Menunggu',
                'created_at' => now(),
            ],
            [
                'user_id' => $staff->id,
                'ruangan_id' => $roomId,
                'tanggal' => $selectedDate,
                'jam_mulai' => '10:00',
                'jam_selesai' => '11:00',
                'keperluan' => 'Reservasi yang ditolak',
                'status' => 'Ditolak',
                'created_at' => now(),
            ],
        ]);

        $this->get(route('availability.ruangan', [
            'ruangan_id' => $roomId,
            'month' => substr($selectedDate, 0, 7),
            'tanggal' => $selectedDate,
        ]))
            ->assertOk()
            ->assertDontSee($staff->email)
            ->assertDontSee('Rapat rahasia')
            ->assertViewHas('selectedDay', fn ($day) => $day['free'] === [
                ['start' => '08:00', 'end' => '09:00'],
                ['start' => '10:00', 'end' => '17:00'],
            ]);

        $this->actingAs($staff)
            ->get(route('staff.reservasi.create', [
                'ruangan_id' => $roomId,
                'tanggal' => $selectedDate,
                'jam_mulai' => '08:00',
                'jam_selesai' => '09:00',
            ]))
            ->assertOk()
            ->assertSee('value="'.$selectedDate.'"', false)
            ->assertSee('value="08:00"', false)
            ->assertSee('value="09:00"', false);
    }

    public function test_master_lists_can_search_and_paginate_results(): void
    {
        $admin = $this->createUser('Admin');
        $categoryId = $this->createCategory();

        for ($index = 1; $index <= 12; $index++) {
            $this->createBarang($categoryId, sprintf('BRG-%03d', $index), sprintf('Laptop %02d', $index));
            DB::table('kategori_barang')->insert([
                'nama_kategori' => sprintf('Kategori %02d', $index),
                'deskripsi' => 'Kategori pengujian',
            ]);
            DB::table('ruangan')->insert([
                'kode_ruangan' => sprintf('R-%03d', $index),
                'nama_ruangan' => sprintf('Ruang %02d', $index),
                'lokasi' => sprintf('Lantai %d', $index),
                'kapasitas' => 10,
                'fasilitas' => null,
                'status' => 'Aktif',
            ]);
        }

        $this->actingAs($admin)
            ->get(route('barang.index', ['q' => 'Laptop 03']))
            ->assertOk()
            ->assertSee('Laptop 03')
            ->assertDontSee('Laptop 04');

        $this->get(route('barang.index'))
            ->assertOk()
            ->assertViewHas('barang', fn ($results) => $results->total() === 12 && $results->perPage() === 10);

        $this->get(route('kategori.index', ['q' => 'Kategori 03']))
            ->assertOk()
            ->assertSee('Kategori 03')
            ->assertDontSee('Kategori 04');

        $this->get(route('kategori.index'))
            ->assertOk()
            ->assertViewHas('kategori', fn ($results) => $results->total() === 13 && $results->perPage() === 10);

        $this->get(route('ruangan.index', ['q' => 'Ruang 03']))
            ->assertOk()
            ->assertSee('Ruang 03')
            ->assertDontSee('Ruang 04');

        $this->get(route('ruangan.index'))
            ->assertOk()
            ->assertViewHas('ruangan', fn ($results) => $results->total() === 12 && $results->perPage() === 10);

        $this->get(route('barang.show', DB::table('barang')->value('id')))
            ->assertOk()
            ->assertSee('Detail Barang');
        $this->get(route('kategori.show', DB::table('kategori_barang')->value('id')))
            ->assertOk()
            ->assertSee('Detail Kategori');
        $this->get(route('ruangan.show', DB::table('ruangan')->value('id')))
            ->assertOk()
            ->assertSee('Detail Ruangan');
    }

    public function test_category_in_use_is_not_deleted_and_admin_sees_a_clear_message(): void
    {
        $admin = $this->createUser('Admin');
        $categoryId = $this->createCategory();
        $this->createBarang($categoryId, 'BRG-001', 'Laptop Demo');

        $this->actingAs($admin)
            ->delete(route('kategori.destroy', $categoryId))
            ->assertRedirect(route('kategori.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('kategori_barang', ['id' => $categoryId]);
    }

    public function test_admin_inventory_report_aggregates_borrowing_demand(): void
    {
        $admin = $this->createUser('Admin');
        $staff = $this->createUser('Staff');
        $categoryId = $this->createCategory();
        $barangId = $this->createBarang($categoryId, 'BRG-001', 'Laptop Demo');
        $peminjamanId = DB::table('peminjaman')->insertGetId([
            'user_id' => $staff->id,
            'tanggal_pengajuan' => now(),
            'tanggal_pinjam' => today(),
            'tanggal_kembali' => today()->addDays(2),
            'keperluan' => 'Presentasi',
            'status' => 'Disetujui',
        ]);
        DB::table('detail_peminjaman')->insert([
            'peminjaman_id' => $peminjamanId,
            'barang_id' => $barangId,
            'jumlah' => 3,
            'tanggal_pinjam' => today(),
            'tanggal_kembali' => today()->addDays(2),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.laporan.inventaris'))
            ->assertOk()
            ->assertSee('Laptop Demo')
            ->assertSee('Elektronik')
            ->assertSee('3')
            ->assertViewHas('laporan', fn ($results) => $results->first()->jumlah_peminjaman === 1);
    }

    public function test_admin_dashboard_displays_live_inventory_and_transaction_monitoring(): void
    {
        $admin = $this->createUser('Admin');
        $staff = $this->createUser('Staff');
        $categoryId = $this->createCategory();
        $availableBarangId = $this->createBarang($categoryId, 'BRG-001', 'Laptop Demo');
        DB::table('barang')->insert([
            'kategori_id' => $categoryId,
            'kode_barang' => 'BRG-002',
            'nama_barang' => 'Printer Demo',
            'stok_total' => 5,
            'stok_tersedia' => 0,
            'kondisi' => 'Rusak Ringan',
        ]);
        $peminjamanId = DB::table('peminjaman')->insertGetId([
            'user_id' => $staff->id,
            'tanggal_pengajuan' => now(),
            'tanggal_pinjam' => today()->addDay(),
            'tanggal_kembali' => today()->addDays(2),
            'keperluan' => 'Presentasi',
            'status' => 'Menunggu',
        ]);
        DB::table('detail_peminjaman')->insert([
            'peminjaman_id' => $peminjamanId,
            'barang_id' => $availableBarangId,
            'jumlah' => 2,
            'tanggal_pinjam' => today()->addDay(),
            'tanggal_kembali' => today()->addDays(2),
        ]);
        $roomId = DB::table('ruangan')->insertGetId([
            'kode_ruangan' => 'R-001',
            'nama_ruangan' => 'Ruang Monitoring',
            'lokasi' => 'Lantai 1',
            'kapasitas' => 10,
            'fasilitas' => null,
            'status' => 'Aktif',
        ]);
        DB::table('reservasi_ruangan')->insert([
            'user_id' => $staff->id,
            'ruangan_id' => $roomId,
            'tanggal' => today()->addDay(),
            'jam_mulai' => '09:00',
            'jam_selesai' => '10:00',
            'keperluan' => 'Rapat',
            'status' => 'Menunggu',
            'created_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Ruang Monitoring')
            ->assertSee('Rusak Ringan')
            ->assertSee($staff->nama)
            ->assertViewHas('stats', fn (array $stats) => $stats['totalBarang'] === 2
                && $stats['totalUnit'] === 15
                && $stats['stokTersedia'] === 8
                && $stats['stokHabis'] === 1
                && $stats['peminjamanMenunggu'] === 1
                && $stats['reservasiMenunggu'] === 1)
            ->assertViewHas('latestPeminjaman', fn ($loans) => $loans->count() === 1
                && $loans->first()->detailPeminjaman->first()->barang->nama_barang === 'Laptop Demo')
            ->assertViewHas('latestReservasi', fn ($reservations) => $reservations->count() === 1
                && $reservations->first()->ruangan->nama_ruangan === 'Ruang Monitoring');
    }

    public function test_room_reservation_can_be_submitted_checked_for_conflicts_and_approved(): void
    {
        $staff = $this->createUser('Staff');
        $admin = $this->createUser('Admin');
        $roomId = DB::table('ruangan')->insertGetId([
            'kode_ruangan' => 'R-001',
            'nama_ruangan' => 'Ruang Demo',
            'lokasi' => 'Lantai 1',
            'kapasitas' => 10,
            'fasilitas' => null,
            'status' => 'Aktif',
        ]);
        $reservation = [
            'ruangan_id' => $roomId,
            'tanggal' => today()->addDay()->toDateString(),
            'jam_mulai' => '09:00',
            'jam_selesai' => '10:00',
            'keperluan' => 'Rapat',
        ];

        $this->actingAs($staff)
            ->post(route('staff.reservasi.store'), $reservation)
            ->assertRedirect(route('staff.reservasi.index'))
            ->assertSessionHasNoErrors();

        $reservationId = DB::table('reservasi_ruangan')->value('id');
        $this->assertDatabaseHas('reservasi_ruangan', [
            'id' => $reservationId,
            'user_id' => $staff->id,
            'status' => 'Menunggu',
        ]);

        $this->from(route('staff.reservasi.create'))
            ->post(route('staff.reservasi.store'), $reservation)
            ->assertSessionHasErrors('jam_mulai');

        $this->actingAs($admin)
            ->post(route('admin.reservasi.keputusan', $reservationId), [
                'keputusan' => 'Disetujui',
                'catatan' => 'Jadwal tersedia',
            ])
            ->assertRedirect(route('admin.reservasi.index'));

        $this->assertDatabaseHas('reservasi_ruangan', [
            'id' => $reservationId,
            'status' => 'Disetujui',
        ]);
        $this->assertDatabaseHas('persetujuan_reservasi', [
            'reservasi_id' => $reservationId,
            'admin_id' => $admin->id,
            'keputusan' => 'Disetujui',
        ]);
    }

    public function test_room_reservation_rejects_times_outside_published_opening_hours(): void
    {
        $staff = $this->createUser('Staff');
        $roomId = DB::table('ruangan')->insertGetId([
            'kode_ruangan' => 'R-001',
            'nama_ruangan' => 'Ruang Demo',
            'lokasi' => 'Lantai 1',
            'kapasitas' => 10,
            'fasilitas' => null,
            'status' => 'Aktif',
        ]);
        $request = [
            'ruangan_id' => $roomId,
            'tanggal' => today()->addDay()->toDateString(),
            'jam_mulai' => '07:30',
            'jam_selesai' => '08:30',
            'keperluan' => 'Rapat',
        ];

        $this->actingAs($staff)
            ->from(route('staff.reservasi.create'))
            ->post(route('staff.reservasi.store'), $request)
            ->assertRedirect(route('staff.reservasi.create'))
            ->assertSessionHasErrors('jam_mulai');

        $request['jam_mulai'] = '16:30';
        $request['jam_selesai'] = '17:30';

        $this->post(route('staff.reservasi.store'), $request)
            ->assertSessionHasErrors('jam_selesai');

        $this->assertDatabaseCount('reservasi_ruangan', 0);
    }

    public function test_room_calendar_and_submission_exclude_elapsed_times_today(): void
    {
        $this->travelTo(today()->setTime(14, 30));
        $staff = $this->createUser('Staff');
        $roomId = DB::table('ruangan')->insertGetId([
            'kode_ruangan' => 'R-001',
            'nama_ruangan' => 'Ruang Demo',
            'lokasi' => 'Lantai 1',
            'kapasitas' => 10,
            'fasilitas' => null,
            'status' => 'Aktif',
        ]);
        $date = today()->toDateString();

        $this->get(route('availability.ruangan', [
            'ruangan_id' => $roomId,
            'month' => today()->format('Y-m'),
            'tanggal' => $date,
        ]))
            ->assertOk()
            ->assertViewHas('selectedDay', fn ($day) => $day['free'] === [
                ['start' => '14:31', 'end' => '17:00'],
            ]);

        $this->actingAs($staff)
            ->from(route('staff.reservasi.create'))
            ->post(route('staff.reservasi.store'), [
                'ruangan_id' => $roomId,
                'tanggal' => $date,
                'jam_mulai' => '14:30',
                'jam_selesai' => '15:00',
                'keperluan' => 'Rapat',
            ])
            ->assertSessionHasErrors('jam_mulai');

        $this->assertDatabaseCount('reservasi_ruangan', 0);
    }
}
