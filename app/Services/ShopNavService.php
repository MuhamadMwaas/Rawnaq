<?php

namespace App\Services;

use App\Models\Department;
use Illuminate\Support\Facades\Cache;

/**
 * Shared nav data for the shop layout: department → root-categories tree.
 * Cached as plain arrays — DB cache stores cannot reliably round-trip
 * Eloquent models.
 */
class ShopNavService
{
    /** @return array<int, array{slug: string, name: string, categories: array<int, array{slug: string, name: string}>}> */
    public function departments(): array
    {
        return Cache::remember('rawnaq.catalog.tree', now()->addHours(6), function () {
            return Department::query()
                ->active()
                ->ordered()
                ->with(['rootCategories' => fn ($q) => $q->active()])
                ->get()
                ->map(fn (Department $department) => [
                    'slug' => $department->slug,
                    'name' => $department->getTranslation('name', app()->getLocale(), false)
                        ?: $department->getTranslation('name', 'ar', false),
                    'categories' => $department->rootCategories->map(fn ($category) => [
                        'slug' => $category->slug,
                        'name' => $category->getTranslation('name', app()->getLocale(), false)
                            ?: $category->getTranslation('name', 'ar', false),
                    ])->all(),
                ])
                ->all();
        });
    }
}
