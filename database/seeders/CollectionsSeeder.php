<?php

namespace Database\Seeders;

use App\Models\Collection;
use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Marketing collections (spec §4): offers / gifts / new-arrivals /
 * best-sellers. Automatic ones carry rules JSON; the gifts one is manual
 * (curated) and the storefront also unions the "gifts" category into /gifts.
 */
class CollectionsSeeder extends Seeder
{
    public function run(): void
    {
        $collections = [
            [
                'slug' => 'offers',
                'name' => ['ar' => 'العروضات', 'en' => 'Offers'],
                'description' => ['ar' => 'قطع مختارة بأسعار أقل.', 'en' => 'Picked pieces at lower prices.'],
                'type' => 'automatic',
                'rules' => ['kind' => 'offers'],
                'sort_order' => 1,
            ],
            [
                'slug' => 'new-arrivals',
                'name' => ['ar' => 'وصل حديثاً', 'en' => 'New arrivals'],
                'description' => ['ar' => 'أحدث القطع في رونق.', 'en' => 'The latest pieces at RAWNAQ.'],
                'type' => 'automatic',
                'rules' => ['kind' => 'new_arrivals'],
                'sort_order' => 2,
            ],
            [
                'slug' => 'best-sellers',
                'name' => ['ar' => 'الأكثر مبيعاً', 'en' => 'Best sellers'],
                'description' => ['ar' => 'ما يحبه زبائن رونق أكثر.', 'en' => 'What RAWNAQ customers love most.'],
                'type' => 'automatic',
                'rules' => ['kind' => 'best_sellers'],
                'sort_order' => 3,
            ],
            [
                'slug' => 'gifts',
                'name' => ['ar' => 'هدايا مختارة', 'en' => 'Curated gifts'],
                'description' => ['ar' => 'لمسات صغيرة تفرّح من تحب.', 'en' => 'Small touches that make people happy.'],
                'type' => 'manual',
                'rules' => null,
                'sort_order' => 4,
            ],
        ];

        foreach ($collections as $collection) {
            Collection::updateOrCreate(['slug' => $collection['slug']], $collection + ['is_active' => true]);
        }

        // Manually curate the gifts collection from gift-ish products.
        $gifts = Collection::where('slug', 'gifts')->first();
        $productIds = Product::query()
            ->published()
            ->whereHas('category', fn ($q) => $q->whereIn('code', ['GF', 'JW', 'SC']))
            ->limit(12)
            ->pluck('id');

        $gifts->products()->sync(
            $productIds->mapWithKeys(fn ($id, $i) => [$id => ['sort_order' => $i]])->all()
        );
    }
}
