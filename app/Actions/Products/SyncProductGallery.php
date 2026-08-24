<?php

namespace App\Actions\Products;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

/**
 * يزامن معرض صور المنتج مع صفوف جدول files (المحرّك polymorphic الخاص بالمشروع).
 *
 * قواعد:
 *  - أول صورة = is_primary، والباقي حسب الترتيب.
 *  - الصفوف التي خرجت من المعرض تُحذف؛ لكن **الملف الفيزيائي يُحذف فقط إذا
 *    لم يشاركه أي صف files آخر** — الصور التجريبية المشتركة بين منتجات لا
 *    يجوز أن يمحوها تعديل منتج واحد.
 */
class SyncProductGallery
{
    public function execute(Product $product, array $paths): void
    {
        $existing = $product->images()->pluck('path', 'id')->all();
        $keepPaths = [];

        foreach (array_values($paths) as $i => $path) {
            $keepPaths[] = $path;

            if (! in_array($path, $existing, true)) {
                $product->files()->create([
                    'name' => basename($path),
                    'path' => $path,
                    'disk' => 'public',
                    'type' => 'image',
                    'group' => 'images',
                    'extension' => pathinfo($path, PATHINFO_EXTENSION),
                    'sort_order' => $i,
                    'is_primary' => $i === 0,
                ]);
            } else {
                $product->images()
                    ->where('path', $path)
                    ->update(['sort_order' => $i, 'is_primary' => $i === 0]);
            }
        }

        $removed = $product->images()->whereNotIn('path', $keepPaths)->get();

        foreach ($removed as $file) {
            // مسار مشترك مع صفوف أخرى (صور تجريبية/أصول مشتركة) → احذف الصف فقط
            $shared = DB::table('files')
                ->where('path', $file->path)
                ->where('disk', $file->disk)
                ->where('id', '!=', $file->id)
                ->exists();

            $shared ? $file->deleteQuietly() : $file->delete();
        }
    }
}
