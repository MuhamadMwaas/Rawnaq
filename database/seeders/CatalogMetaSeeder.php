<?php

namespace Database\Seeders;

use App\Models\Color;
use App\Models\Size;
use App\Models\Style;
use Illuminate\Database\Seeder;

class CatalogMetaSeeder extends Seeder
{
    public function run(): void
    {
        // Styles (spec §4, axis 3)
        $styles = [
            ['slug' => 'sport', 'name' => ['ar' => 'رياضي', 'en' => 'Sport']],
            ['slug' => 'modest', 'name' => ['ar' => 'محتشم', 'en' => 'Modest']],
            ['slug' => 'fashion', 'name' => ['ar' => 'موضة', 'en' => 'Fashion']],
            ['slug' => 'casual', 'name' => ['ar' => 'كاجوال', 'en' => 'Casual']],
            ['slug' => 'formal', 'name' => ['ar' => 'رسمي', 'en' => 'Formal']],
            ['slug' => 'classic', 'name' => ['ar' => 'كلاسيك', 'en' => 'Classic']],
        ];
        foreach ($styles as $i => $style) {
            Style::updateOrCreate(['slug' => $style['slug']], $style + ['is_active' => true]);
        }

        // Sizes (spec §5.1)
        $sizes = [
            ['group' => 'alpha', 'label' => 'S', 'sort_order' => 1],
            ['group' => 'alpha', 'label' => 'M', 'sort_order' => 2],
            ['group' => 'alpha', 'label' => 'L', 'sort_order' => 3],
            ['group' => 'alpha', 'label' => 'XL', 'sort_order' => 4],
            ['group' => 'alpha', 'label' => 'XXL', 'sort_order' => 5],
            ['group' => 'numeric', 'label' => '38', 'sort_order' => 1],
            ['group' => 'numeric', 'label' => '40', 'sort_order' => 2],
            ['group' => 'numeric', 'label' => '42', 'sort_order' => 3],
            ['group' => 'numeric', 'label' => '44', 'sort_order' => 4],
            ['group' => 'numeric', 'label' => '46', 'sort_order' => 5],
            ['group' => 'numeric', 'label' => '48', 'sort_order' => 6],
            ['group' => 'shoes', 'label' => '36', 'sort_order' => 1],
            ['group' => 'shoes', 'label' => '37', 'sort_order' => 2],
            ['group' => 'shoes', 'label' => '38', 'sort_order' => 3],
            ['group' => 'shoes', 'label' => '39', 'sort_order' => 4],
            ['group' => 'shoes', 'label' => '40', 'sort_order' => 5],
            ['group' => 'shoes', 'label' => '41', 'sort_order' => 6],
            ['group' => 'shoes', 'label' => '42', 'sort_order' => 7],
            // one_size label stays a neutral code; UI renders it translated.
            ['group' => 'one_size', 'label' => 'OS', 'sort_order' => 1],
        ];

        foreach ($sizes as $size) {
            Size::updateOrCreate($size);
        }

        // Colors with swatch hex + SKU codes (spec §6)
        $colors = [
            ['name' => ['ar' => 'أسود', 'en' => 'Black'], 'hex' => '#1A1A1A', 'code' => 'BLK'],
            ['name' => ['ar' => 'أبيض', 'en' => 'White'], 'hex' => '#FFFFFF', 'code' => 'WHT'],
            ['name' => ['ar' => 'بيج', 'en' => 'Beige'], 'hex' => '#D9C7B2', 'code' => 'BEI'],
            ['name' => ['ar' => 'بني', 'en' => 'Brown'], 'hex' => '#6B4F3A', 'code' => 'BRN'],
            ['name' => ['ar' => 'رمادي', 'en' => 'Gray'], 'hex' => '#8C8C8C', 'code' => 'GRY'],
            ['name' => ['ar' => 'كحلي', 'en' => 'Navy'], 'hex' => '#22304A', 'code' => 'NVY'],
            ['name' => ['ar' => 'أخضر زيتي', 'en' => 'Olive'], 'hex' => '#6E7B52', 'code' => 'OLV'],
            ['name' => ['ar' => 'زمردي', 'en' => 'Emerald'], 'hex' => '#2E6B5E', 'code' => 'EMR'],
            ['name' => ['ar' => 'خمري', 'en' => 'Burgundy'], 'hex' => '#6E2639', 'code' => 'BUR'],
            ['name' => ['ar' => 'وردي', 'en' => 'Pink'], 'hex' => '#E4A0A0', 'code' => 'PNK'],
        ];
        foreach ($colors as $i => $color) {
            Color::updateOrCreate(
                ['code' => $color['code']],
                $color + ['sort_order' => $i + 1],
            );
        }
    }
}
