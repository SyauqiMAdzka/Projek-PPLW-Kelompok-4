<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class FrontendPreviewTest extends TestCase
{
    public function test_auth_pages_load_and_developer_preview_routes_are_not_public(): void
    {
        config(['session.driver' => 'array']);
        $this->withoutVite();

        foreach (['/login', '/register'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('<span class="auth-brand-copy">', false)
                ->assertSee('<strong>OffseT</strong>', false)
                ->assertSee('<small>Office Asset Tracker</small>', false);
        }

        foreach (['/test-frontend', '/test', '/verification', '/preview/admin', '/preview/staff'] as $path) {
            $this->get($path)->assertNotFound();
        }
    }

    public function test_role_dashboards_reject_users_with_the_wrong_role(): void
    {
        $this->withoutVite();
        $this->createEmptyDashboardTables();

        $admin = new User;
        $admin->setRelation('role', new Role(['nama_role' => 'Admin']));

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();

        $staff = new User;
        $staff->setRelation('role', new Role(['nama_role' => 'Staff']));

        $this->actingAs($staff)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($staff)->get('/staff/dashboard')->assertOk();

        $guest = new User;
        $guest->setRelation('role', new Role(['nama_role' => 'Guest']));

        $this->actingAs($guest)->get('/staff/dashboard')->assertForbidden();
    }

    public function test_shared_layout_renders_navigation_for_each_role(): void
    {
        $this->withoutVite();
        $this->createEmptyDashboardTables();

        $admin = new User;
        $admin->setRelation('role', new Role(['nama_role' => 'Admin']));

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('OffseT')
            ->assertSee('id="sidebarMenuSearch"', false)
            ->assertSee('id="sidebarSearchEmpty"', false)
            ->assertSee(route('admin.laporan.inventaris'), false)
            ->assertDontSee(route('staff.peminjaman.index'), false);

        $staff = new User;
        $staff->setRelation('role', new Role(['nama_role' => 'Staff']));

        $this->actingAs($staff)
            ->get('/staff/dashboard')
            ->assertOk()
            ->assertSee('OffseT')
            ->assertSee('id="sidebarMenuSearch"', false)
            ->assertSee('id="sidebarSearchEmpty"', false)
            ->assertSee(route('staff.peminjaman.index'), false)
            ->assertSee('data-qr-value="'.rtrim((string) config('app.url'), '/').route('staff.peminjaman.create', [], false).'"', false)
            ->assertSee(route('availability.ruangan'), false)
            ->assertDontSee(route('admin.laporan.inventaris'), false);

        auth()->logout();

        $this->get('/guest/dashboard')
            ->assertOk()
            ->assertSee(route('guest.barang'), false)
            ->assertSee(route('guest.ruangan'), false)
            ->assertSee(route('availability.ruangan'), false)
            ->assertSee(route('login'), false)
            ->assertSee(route('register'), false);
    }

    private function createEmptyDashboardTables(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
        });

        Schema::create('barang', function (Blueprint $table) {
            $table->id();
            $table->integer('stok_total');
            $table->integer('stok_tersedia');
            $table->string('kondisi');
        });

        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->timestamp('tanggal_pengajuan');
            $table->string('status');
        });

        Schema::create('detail_peminjaman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peminjaman_id');
            $table->foreignId('barang_id');
        });

        Schema::create('ruangan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_ruangan');
        });

        Schema::create('reservasi_ruangan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->foreignId('ruangan_id');
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('status');
            $table->timestamp('created_at');
        });
    }
}
