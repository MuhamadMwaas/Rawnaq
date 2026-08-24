<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class DepartmentController extends Controller
{
    public function show(string $locale, string $departmentSlug): View
    {
        $department = Department::where('slug', $departmentSlug)->active()->firstOrFail();

        $products = Product::published()
            ->where('department_id', $department->id)
            ->with(['images', 'activeVariants.size'])
            ->orderByDesc('views_count')
            ->limit(8)
            ->get();

        return view('shop.department', [
            'department' => $department,
            'categories' => $department->rootCategories,
            'trending' => $products,
        ]);
    }
}
