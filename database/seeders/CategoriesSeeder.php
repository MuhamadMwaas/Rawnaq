<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Department;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategoriesSeeder extends Seeder
{
    /**
     * The exact tree from spec §4. `code` is the two-letter prefix used in
     * product codes (WDR-0142) — must stay unique per department letter.
     */
    public function run(): void
    {
        $tree = [
            'women' => [
                ['ar' => 'فساتين', 'en' => 'Dresses', 'code' => 'DR'],
                ['ar' => 'بلوزات وقمصان', 'en' => 'Blouses & Shirts', 'code' => 'BL'],
                ['ar' => 'بناطيل وتنانير', 'en' => 'Pants & Skirts', 'code' => 'PT'],
                ['ar' => 'جاكيتات ومعاطف', 'en' => 'Jackets & Coats', 'code' => 'JK'],
                ['ar' => 'عبايات ومحتشم', 'en' => 'Abayas & Modest', 'code' => 'AB'],
                ['ar' => 'ملابس رياضية', 'en' => 'Sportswear', 'code' => 'SP'],
                ['ar' => 'أطقم', 'en' => 'Sets', 'code' => 'ST'],
            ],
            'men' => [
                ['ar' => 'قمصان', 'en' => 'Shirts', 'code' => 'SH'],
                ['ar' => 'تي شيرت وبولو', 'en' => 'T-Shirts & Polo', 'code' => 'TS'],
                ['ar' => 'بناطيل وجينز', 'en' => 'Pants & Jeans', 'code' => 'PN'],
                ['ar' => 'جاكيتات ومعاطف', 'en' => 'Jackets & Coats', 'code' => 'JK'],
                ['ar' => 'بدلات ورسمي', 'en' => 'Suits & Formal', 'code' => 'SU'],
                ['ar' => 'ملابس رياضية', 'en' => 'Sportswear', 'code' => 'SS'],
                ['ar' => 'أطقم', 'en' => 'Sets', 'code' => 'MS'],
            ],
            'accessories' => [
                ['ar' => 'حقائب', 'en' => 'Bags', 'code' => 'BG'],
                ['ar' => 'أحزمة', 'en' => 'Belts', 'code' => 'BT'],
                ['ar' => 'أوشحة وحجابات', 'en' => 'Scarves & Hijabs', 'code' => 'SC'],
                ['ar' => 'مجوهرات', 'en' => 'Jewelry', 'code' => 'JW'],
                ['ar' => 'ساعات', 'en' => 'Watches', 'code' => 'WT'],
                ['ar' => 'هدايا', 'en' => 'Gifts', 'code' => 'GF'],
            ],
        ];

        foreach ($tree as $departmentSlug => $categories) {
            $department = Department::where('slug', $departmentSlug)->firstOrFail();

            foreach ($categories as $i => $data) {
                Category::updateOrCreate(
                    [
                        'department_id' => $department->id,
                        'slug' => $departmentSlug.'-'.(Str::slug($data['en']) ?: $data['code']),
                    ],
                    [
                        'parent_id' => null,
                        'code' => $data['code'],
                        'name' => $data,
                        'sort_order' => $i + 1,
                        'is_active' => true,
                    ],
                );
            }
        }
    }
}
