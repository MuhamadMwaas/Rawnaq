<?php

namespace App\Actions\Products;

use App\Models\Category;
use App\Models\Department;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Generates the human-readable product code (spec §6):
 *   {department letter}{category 2-letter code}-{4-digit per-category sequence}
 * e.g. WDR-0142, MSH-0031, ABG-0007. Codes are immutable once created.
 */
class GenerateProductCode
{
    public function execute(Product $product): string
    {
        if (filled($product->code)) {
            return $product->code;
        }

        $category = Category::find($product->category_id);
        $department = $category?->department_id ? Department::find($category->department_id) : null;

        $prefix = ($department?->codePrefix() ?? 'X').strtoupper($category->code ?? 'XX');

        return Cache::lock("product-code:{$prefix}", 10)->block(5, function () use ($prefix) {
            // Sequence is per category-prefix so numbers stay short and readable.
            $last = DB::table('products')
                ->where('code', 'LIKE', $prefix.'-%')
                ->selectRaw('MAX(CAST(SUBSTR(code, '.(strlen($prefix) + 2).') AS INTEGER)) AS seq')
                ->value('seq');

            return sprintf('%s-%04d', $prefix, ((int) $last) + 1);
        });
    }
}
