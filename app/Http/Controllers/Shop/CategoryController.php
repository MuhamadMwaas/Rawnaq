<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Department;
use App\Models\Product;
use App\Services\CatalogFilters;
use App\Services\ProductFilterService;
use Illuminate\Contracts\View\View;

class CategoryController extends Controller
{
    public function show(string $locale, string $departmentSlug, string $categorySlug): View
    {
        $department = Department::where('slug', $departmentSlug)->active()->firstOrFail();

        $category = Category::where('slug', $categorySlug)
            ->where('department_id', $department->id)
            ->active()
            ->firstOrFail();

        $params = request()->query();
        $filter = app(ProductFilterService::class);

        $query = Product::published()
            ->inCategories($category->descendantIds());

        $filter->apply($query, $params);
        $products = $filter->paginate($params, $query);

        return view('shop.category', [
            'department' => $department,
            'category' => $category,
            'products' => $products,
            'filters' => CatalogFilters::payload($department),
        ]);
    }
}
