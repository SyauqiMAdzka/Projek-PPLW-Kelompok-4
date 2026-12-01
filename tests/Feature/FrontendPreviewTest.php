<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Tests\TestCase;

class FrontendPreviewTest extends TestCase
{
    public function test_frontend_preview_pages_load_without_database_sessions(): void
    {
        config(['session.driver' => 'array']);
        $this->withoutVite();

        foreach (['/test-frontend', '/test', '/verification', '/login', '/register'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_preview_dashboard_routes_reject_users_with_the_wrong_role(): void
    {
        $this->withoutVite();

        $admin = new User;
        $admin->setRelation('role', new Role(['nama_role' => 'Admin']));

        $this->actingAs($admin)->get('/preview/admin')->assertOk();

        $staff = new User;
        $staff->setRelation('role', new Role(['nama_role' => 'Staff']));

        $this->actingAs($staff)->get('/preview/admin')->assertForbidden();
        $this->actingAs($staff)->get('/preview/staff')->assertOk();

        $guest = new User;
        $guest->setRelation('role', new Role(['nama_role' => 'Guest']));

        $this->actingAs($guest)->get('/preview/staff')->assertForbidden();
    }

    public function test_shared_layout_renders_navigation_for_each_role(): void
    {
        $this->withoutVite();

        $admin = new User;
        $admin->setRelation('role', new Role(['nama_role' => 'Admin']));

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee(route('admin.laporan.inventaris'), false)
            ->assertDontSee(route('staff.peminjaman.index'), false);

        $staff = new User;
        $staff->setRelation('role', new Role(['nama_role' => 'Staff']));

        $this->actingAs($staff)
            ->get('/staff/dashboard')
            ->assertOk()
            ->assertSee(route('staff.peminjaman.index'), false)
            ->assertDontSee(route('admin.laporan.inventaris'), false);

        auth()->logout();

        $this->get('/guest/dashboard')
            ->assertOk()
            ->assertSee(route('guest.barang'), false)
            ->assertSee(route('guest.ruangan'), false)
            ->assertSee(route('login'), false)
            ->assertSee(route('register'), false);
    }
}
