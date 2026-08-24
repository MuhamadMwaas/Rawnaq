<?php

namespace Tests\Feature;

use App\Actions\Products\SyncProductGallery;
use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Gallery sync must never wipe physical files that other File rows share
 * (demo assets are reused across products) — rows go, shared files stay.
 */
class ProductGallerySyncTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected string $seeder = DatabaseSeeder::class;

    protected function tearDown(): void
    {
        Storage::disk('public')->delete('img/test-unique.svg');

        parent::tearDown();
    }

    #[Test]
    public function sync_replaces_rows_and_never_deletes_shared_physical_files(): void
    {
        $product = Product::published()->with('images')->first();

        // صف بمسار مشترك (كصور الزرع) + صف بمسار فريد بملف فيزيائي خاص
        $sharedPath = DB::table('files')->value('path');
        $uniquePath = 'img/test-unique.svg';
        Storage::disk('public')->put($uniquePath, '<svg/>');

        $product->images()->create([
            'name' => 'shared', 'path' => $sharedPath, 'disk' => 'public',
            'type' => 'image', 'group' => 'images', 'sort_order' => 5,
        ]);
        $uniqueRow = $product->images()->create([
            'name' => 'unique', 'path' => $uniquePath, 'disk' => 'public',
            'type' => 'image', 'group' => 'images', 'sort_order' => 6,
        ]);

        // استبدل المعرض كله بصورة جديدة مرفوعة
        app(SyncProductGallery::class)->execute($product, ['img/products/new-upload.jpg']);

        // صف جديد primary ✓
        $newRow = $product->images()->where('path', 'img/products/new-upload.jpg')->first();
        $this->assertNotNull($newRow);
        $this->assertTrue((bool) $newRow->is_primary);

        // الصفوف القديمة ذهبت ✓
        $this->assertNull($product->images()->find($uniqueRow->id));
        $this->assertDatabaseMissing('files', [
            'fileable_id' => $product->id, 'path' => $sharedPath, 'group' => 'images',
        ]);

        // الملف الفيزيائي الفريد حُذف، لكن **المشترك باقي** ✓
        $this->assertFalse(Storage::disk('public')->exists($uniquePath));
        $this->assertTrue(Storage::disk('public')->exists($sharedPath));
        $this->assertGreaterThan(0, DB::table('files')->where('path', $sharedPath)->count());
    }
}
