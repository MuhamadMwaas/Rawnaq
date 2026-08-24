<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentsSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['slug' => 'women', 'name' => ['ar' => 'نسائي', 'en' => 'Women'], 'sort_order' => 1],
            ['slug' => 'men', 'name' => ['ar' => 'رجالي', 'en' => 'Men'], 'sort_order' => 2],
            ['slug' => 'accessories', 'name' => ['ar' => 'إكسسوارات', 'en' => 'Accessories'], 'sort_order' => 3],
        ];

        foreach ($departments as $department) {
            Department::updateOrCreate(['slug' => $department['slug']], $department);
        }
    }
}
