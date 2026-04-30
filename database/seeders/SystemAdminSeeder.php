<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class SystemAdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = new User([
            'name'     => 'System Admin',
            'email'    => 'admin@qrpos.test',
            'password' => bcrypt('password'),
            'role'     => 'system_admin',
        ]);
        $admin->save();
    }
}

