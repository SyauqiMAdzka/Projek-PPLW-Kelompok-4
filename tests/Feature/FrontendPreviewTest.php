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
}
