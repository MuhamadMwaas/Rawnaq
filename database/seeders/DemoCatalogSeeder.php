<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Size;
use App\Models\Style;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * 40 demo products (spec §16) with variants, placeholder gallery images and
 * a spread of sale/featured/new flags so every storefront section has data.
 */
class DemoCatalogSeeder extends Seeder
{
    private const IMAGES = [
        'img/product-01.svg', 'img/product-02.svg', 'img/product-03.svg',
        'img/product-04.svg', 'img/product-05.svg', 'img/product-06.svg',
        'img/product-07.svg', 'img/product-08.svg',
    ];

    private const GIFT_IMAGES = ['img/gift-01.svg', 'img/gift-02.svg'];

    public function run(): void
    {
        $colors = Color::orderBy('sort_order')->get();
        $sizes = Size::all();
        $styles = Style::all();

        $plans = [
            // department => [categoryCode => count]
            'women' => ['DR' => 6, 'BL' => 4, 'PT' => 3, 'JK' => 2, 'AB' => 4, 'SP' => 3, 'ST' => 2],
            'men' => ['SH' => 4, 'TS' => 4, 'PN' => 3, 'JK' => 2, 'SU' => 1, 'SS' => 2],
            'accessories' => ['BG' => 3, 'BT' => 2, 'SC' => 2, 'JW' => 2, 'WT' => 2, 'GF' => 2],
        ];

        foreach ($plans as $departmentSlug => $categories) {
            foreach ($categories as $categoryCode => $count) {
                $category = Category::where('code', $categoryCode)
                    ->whereHas('department', fn ($q) => $q->where('slug', $departmentSlug))
                    ->first();

                if (! $category) {
                    continue;
                }

                for ($i = 1; $i <= $count; $i++) {
                    $this->createProduct($category, $colors, $sizes, $styles);
                }
            }
        }
    }

    protected function createProduct(Category $category, $colors, $sizes, $styles): void
    {
        static $seq = [];

        $isAccessory = in_array($category->code, ['BG', 'BT', 'SC', 'JW', 'WT', 'GF'], true);
        $prefix = strtoupper(substr(optional($category->department)->slug ?? 'x', 0, 1)).$category->code;
        $seq[$prefix] = ($seq[$prefix] ?? 0) + 1;

        $names = [
            'women' => [
                ['ar' => 'فستان سهرة أنيق', 'en' => 'Elegant evening dress'],
                ['ar' => 'بلوزة كاجوال قطنية', 'en' => 'Casual cotton blouse'],
                ['ar' => 'عباية كلاسيك مطرزة', 'en' => 'Classic embroidered abaya'],
                ['ar' => 'طقم رياضي مريح', 'en' => 'Comfortable sport set'],
                ['ar' => 'تنورة ميدي عملية', 'en' => 'Practical midi skirt'],
            ],
            'men' => [
                ['ar' => 'قميص قطني رسمي', 'en' => 'Formal cotton shirt'],
                ['ar' => 'تي شيرت رياضي', 'en' => 'Sport t-shirt'],
                ['ar' => 'جاكيت شتوي عملي', 'en' => 'Practical winter jacket'],
                ['ar' => 'بنطلون جينز كلاسيك', 'en' => 'Classic jeans'],
            ],
            'accessories' => [
                ['ar' => 'حقيبة يد جلدية', 'en' => 'Leather handbag'],
                ['ar' => 'حزام جلد فاخر', 'en' => 'Premium leather belt'],
                ['ar' => 'وشحة ناعمة', 'en' => 'Soft scarf'],
                ['ar' => 'ساعة أنيقة', 'en' => 'Elegant watch'],
                ['ar' => 'هدية مميزة', 'en' => 'Special gift'],
            ],
        ];

        $pool = $names[$category->department->slug] ?? $names['accessories'];
        $name = $pool[array_rand($pool)];
        $price = $isAccessory ? rand(45, 350) * 1000 : rand(120, 900) * 1000;
        $onSale = rand(1, 100) <= 30;

        $product = Product::create([
            'department_id' => $category->department_id,
            'category_id' => $category->id,
            'slug' => Str::slug($name['en']).'-'.strtolower($prefix).'-'.sprintf('%04d', $seq[$prefix]),
            'name' => $name,
            'short_description' => [
                'ar' => 'قطعة منتقاة بعناية من تشكيلة رونق الجديدة.',
                'en' => 'A carefully picked piece from the new RAWNAQ drop.',
            ],
            'description' => [
                'ar' => 'تصميم عصري بخامة مريحة تناسب الاستخدام اليومي والمناسبات. متوفرة بعدة مقاسات وألوان.',
                'en' => 'A modern cut in comfortable fabric for daily wear and occasions. Available in several sizes and colors.',
            ],
            'material' => ['ar' => 'قطن 95%، إيلاستان 5%', 'en' => '95% cotton, 5% elastane'],
            'care_instructions' => ['ar' => 'غسيل آلي على 30 درجة.', 'en' => 'Machine wash at 30°C.'],
            'price' => $price,
            'sale_price' => $onSale ? (int) round($price * 0.75 / 1000) * 1000 : null,
            'sale_starts_at' => $onSale ? now()->subDays(2) : null,
            'sale_ends_at' => $onSale ? now()->addDays(rand(7, 21)) : null,
            'stock_tracking' => ! $isAccessory || rand(1, 100) <= 70,
            'is_featured' => rand(1, 100) <= 25,
            'is_active' => true,
            'published_at' => now()->subDays(rand(0, 60)),
        ]);

        // Styles: 1–2 per product
        $styleIds = $styles->random(min(2, max(1, rand(1, 2))))->pluck('id');
        $product->styles()->sync($styleIds);

        // Variants: sizes × a couple of colors
        if (! $isAccessory) {
            $sizePool = $sizes->where('group', 'alpha')->values();
        } elseif ($category->code === 'WT') {
            $sizePool = $sizes->where('group', 'one_size')->values();
        } else {
            $sizePool = collect([$sizes->firstWhere('group', 'one_size')])->filter();
        }

        $colorPool = $colors->random(rand(2, 3));

        foreach ($sizePool as $size) {
            foreach ($colorPool as $color) {
                ProductVariant::create([
                    'product_id' => $product->id,
                    'size_id' => $size->id,
                    'color_id' => $color->id,
                    'stock_quantity' => rand(0, 12),
                    'is_active' => true,
                ]);
            }
        }

        // Gallery: primary + one alt image
        $images = $isAccessory ? self::GIFT_IMAGES : self::IMAGES;
        $primary = $images[array_rand($images)];

        $product->files()->create([
            'instance_type' => Product::class,
            'instance_id' => $product->id,
            'name' => basename($primary),
            'path' => $primary,
            'disk' => 'public',
            'type' => 'image',
            'group' => 'images',
            'extension' => 'svg',
            'sort_order' => 0,
            'is_primary' => true,
            'alt' => $name,
        ]);

        do {
            $alt = $images[array_rand($images)];
        } while ($alt === $primary && count($images) > 1);

        $product->files()->create([
            'instance_type' => Product::class,
            'instance_id' => $product->id,
            'name' => basename($alt),
            'path' => $alt,
            'disk' => 'public',
            'type' => 'image',
            'group' => 'images',
            'extension' => 'svg',
            'sort_order' => 1,
            'is_primary' => false,
            'alt' => $name,
        ]);
    }
}
