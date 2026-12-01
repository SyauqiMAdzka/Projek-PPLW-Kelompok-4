<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run()
    {
        Role::updateOrCreate(['nama_role' => 'Admin']);
        Role::updateOrCreate(['nama_role' => 'Staff']);
        Role::updateOrCreate(['nama_role' => 'Guest']);
    }
}
