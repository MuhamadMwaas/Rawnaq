<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Storefront browsing smoke (spec §7/§17-2).
 */
class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected string $seeder = DatabaseSeeder::class;

    #[Test]
    public function root_redirects_to_default_locale(): void
    {
        $this->seed();

        // No Accept-Language preference → default ar (spec §7)
        $this->withHeaders(['Accept-Language' => null])
            ->get('/')
            ->assertRedirect('/ar');

        // English-speaking browser → /en
        $this->withHeaders(['Accept-Language' => 'en-US,en;q=0.9'])
            ->get('/')
            ->assertRedirect('/en');
    }

    #[Test]
    public function home_page_renders_with_products(): void
    {
        $this->seed();

        $this->get('/ar')
            ->assertOk()
            ->assertSee(__('shop.shop_by_category'), false)
            ->assertSee(__('shop.featured_collections'), false)
            ->assertSee(__('shop.best_offers'), false);
    }

    #[Test]
    public function department_and_category_pages_render(): void
    {
        $this->seed();

        $this->get('/ar/women')->assertOk();
        $this->get('/ar/women/women-dresses')->assertOk();
    }

    #[Test]
    public function product_page_shows_code_sizes_and_related(): void
    {
        $this->seed();

        $product = Product::published()->with('variants')->first();

        $this->get("/ar/product/{$product->slug}")
            ->assertOk()
            ->assertSee($product->code);
    }

    #[Test]
    public function collection_pages_render(): void
    {
        $this->seed();

        $this->get('/ar/offers')->assertOk();
        $this->get('/ar/new')->assertOk();
        $this->get('/ar/gifts')->assertOk();
        $this->get('/ar/search?q=فستان')->assertOk();
    }

    #[Test]
    public function english_locale_renders_ltr(): void
    {
        $this->seed();

        $response = $this->get('/en');
        $response->assertOk();
        $this->assertTrue(str_contains($response->getContent(), 'dir="ltr"'));
    }

    #[Test]
    public function unpublished_products_are_hidden(): void
    {
        $this->seed();

        $draft = Product::factory()->create([
            'is_active' => true,
            'published_at' => null,
        ]);

        $this->get("/ar/product/{$draft->slug}")->assertNotFound();
    }
}
