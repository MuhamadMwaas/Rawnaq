<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@rawnaq.local'],
            ['name' => 'مدير رونق', 'password' => 'password'],
        );

        $admin->assignRole('SuperAdmin');

        $editor = User::updateOrCreate(
            ['email' => 'editor@rawnaq.local'],
            ['name' => 'محرر المحتوى', 'password' => 'password'],
        );

        $editor->assignRole('editor');

        $customer = User::updateOrCreate(
            ['email' => 'customer@rawnaq.local'],
            ['name' => 'عميل تجريبي', 'password' => 'password'],
        );
    }
}
