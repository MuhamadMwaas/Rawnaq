<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SettingsSeeder::class,
            DepartmentsSeeder::class,
            CategoriesSeeder::class,
            CatalogMetaSeeder::class,
            RolesAndPermissionsSeeder::class,
            AdminUserSeeder::class,
            PagesSeeder::class,
            DemoCatalogSeeder::class,
            CollectionsSeeder::class,
        ]);
    }
}
