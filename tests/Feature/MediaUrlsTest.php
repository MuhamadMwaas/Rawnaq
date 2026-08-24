<?php

namespace Tests\Feature;

use App\Filament\Resources\Styles\Pages\ManageStyles;
use App\Support\Media;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Media URL helper + FilePond preview URLs (the /storage 403 family).
 */
class MediaUrlsTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Storage::disk('public')->delete('img/test-preview.svg');

        parent::tearDown();
    }

    #[Test]
    public function media_url_builds_public_url_from_relative_path(): void
    {
        Storage::disk('public')->put('img/test-preview.svg', '<svg/>');

        $url = Media::url('img/test-preview.svg');

        $this->assertSame('/storage/img/test-preview.svg', $url);

        // الرابط الناتج يجب أن يكون قابلاً للجلب فعلياً (جذر المشكلة الأصلية)
        $this->assertTrue(Storage::disk('public')->exists('img/test-preview.svg'));
    }

    #[Test]
    public function media_url_falls_back_when_path_empty(): void
    {
        $this->assertSame('/storage/img/gift-01.svg', Media::url(null, '/storage/img/gift-01.svg'));
        $this->assertSame(Media::DEFAULT_IMAGE, Media::url(null));
        $this->assertSame(Media::DEFAULT_IMAGE, Media::url(''));
    }

    #[Test]
    public function media_url_passes_through_absolute_paths(): void
    {
        $this->assertSame('/some/asset.png', Media::url('/some/asset.png'));
        $this->assertSame('https://cdn.example.com/x.png', Media::url('https://cdn.example.com/x.png'));
    }

    #[Test]
    public function normalize_strips_storage_prefix(): void
    {
        $this->assertSame('img/a.jpg', Media::normalize('/storage/img/a.jpg'));
        $this->assertSame('img/a.jpg', Media::normalize('img/a.jpg'));
        $this->assertSame(['img/a.jpg', 'img/b.jpg'], Media::normalize(['/storage/img/a.jpg', 'img/b.jpg']));
        $this->assertNull(Media::normalize(null));
    }

    /**
     * الحل المركزي لمعاينة FilePond: getUploadedFileUsing يجب أن يبني رابطاً
     * عاماً قابلاً للجلب من المسار النسبي المخزَّن — وإلا فشل fetch في
     * file-upload.js (المشكلة التي ظهرت في /admin/departments).
     */
    #[Test]
    public function file_upload_resolves_existing_files_to_fetchable_public_urls(): void
    {
        // AppServiceProvider يسجّل الحل عبر configureUsing — يُطبَّق تلقائياً
        Storage::disk('public')->put('img/test-preview.svg', '<svg/>');

        $page = new ManageStyles;

        $component = FileUpload::make('image')
            ->disk('public')
            ->visibility('public')
            ->container(Schema::make($page));

        $component->rawState(['img/test-preview.svg']);

        $files = $component->getUploadedFiles();

        $this->assertArrayHasKey(0, $files);
        $this->assertNotNull($files[0]);
        $this->assertSame('/storage/img/test-preview.svg', $files[0]['url']);
        $this->assertSame('test-preview.svg', $files[0]['name']);
    }
}
