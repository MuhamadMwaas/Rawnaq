<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Color;
use App\Models\Department;
use App\Models\Size;
use App\Models\Style;

/**
 * Builds the filter sidebar payload for list pages (spec §7): categories of
 * the department + global styles/sizes/colors. Counts are intentionally
 * omitted in v1 (LIKE search + indexes only).
 */
class CatalogFilters
{
    public static function payload(?Department $department = null): array
    {
        return [
            'categories' => Category::query()
                ->active()
                ->when($department, fn ($q) => $q->where('department_id', $department->id))
                ->roots()
                ->orderBy('sort_order')
                ->get(['id', 'slug', 'name']),
            'styles' => Style::active()->orderBy('id')->get(),
            'sizes' => Size::query()->ordered()->get(),
            'colors' => Color::orderBy('sort_order')->get(),
        ];
    }
}
