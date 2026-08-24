<?php

namespace Tests\Feature;

use App\Filament\Resources\Banners\BannerResource;
use App\Filament\Resources\Banners\Pages\ManageBanners;
use App\Filament\Resources\Brands\BrandResource;
use App\Filament\Resources\Brands\Pages\ManageBrands;
use App\Filament\Resources\Categories\CategoryResource;
use App\Filament\Resources\Collections\CollectionResource;
use App\Filament\Resources\Collections\Pages\EditCollection;
use App\Filament\Resources\Collections\RelationManagers\ProductsRelationManager;
use App\Filament\Resources\Colors\ColorResource;
use App\Filament\Resources\Colors\Pages\ManageColors;
use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Resources\Departments\DepartmentResource;
use App\Filament\Resources\Departments\Pages\ManageDepartments;
use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Pages\PageResource;
use App\Filament\Resources\Pages\Pages\ManagePages;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\Sizes\Pages\ManageSizes;
use App\Filament\Resources\Sizes\SizeResource;
use App\Filament\Resources\Styles\Pages\ManageStyles;
use App\Filament\Resources\Styles\StyleResource;
use App\Filament\Resources\Users\UserResource;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Admin panel access control + resource rendering (spec §10, §5.6).
 */
class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected string $seeder = DatabaseSeeder::class;

    public static function resourceClasses(): array
    {
        return [
            [ProductResource::class],
            [CategoryResource::class],
            [DepartmentResource::class],
            [StyleResource::class],
            [SizeResource::class],
            [ColorResource::class],
            [BrandResource::class],
            [CollectionResource::class],
            [OrderResource::class],
            [BannerResource::class],
            [PageResource::class],
            [ContactMessageResource::class],
        ];
    }

    #[Test]
    public function guests_cannot_access_panel(): void
    {
        $this->get('/admin')->assertRedirect();
    }

    #[Test]
    public function customers_cannot_access_panel(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)->get('/admin')->assertForbidden();
    }

    #[Test]
    public function super_admin_reaches_dashboard(): void
    {
        $admin = User::where('email', 'admin@rawnaq.local')->first();

        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    #[Test]
    #[DataProvider('resourceClasses')]
    public function super_admin_can_list_every_resource(string $resourceClass): void
    {
        $admin = User::where('email', 'admin@rawnaq.local')->first();

        $this->actingAs($admin)
            ->get($resourceClass::getUrl('index'))
            ->assertOk();
    }

    /**
     * Create + Edit pages of the multi-page resources render their FULL form
     * trees — this catches missing Filament methods (e.g. a nonexistent
     * ->translatable()) that only explode when a real form renders.
     */
    #[Test]
    public function create_and_edit_pages_render_for_key_resources(): void
    {
        $admin = User::where('email', 'admin@rawnaq.local')->first();
        $this->actingAs($admin);

        // Products (tabs + translatable fields + repeater + uploads) — the
        // heaviest form in the panel.
        $product = Product::published()->first();
        $this->get(ProductResource::getUrl('create'))->assertOk();
        $this->get(ProductResource::getUrl('edit', ['record' => $product]))->assertOk();

        // Categories (translatable tree fields).
        $category = Category::first();
        $this->get(CategoryResource::getUrl('create'))->assertOk();
        $this->get(CategoryResource::getUrl('edit', ['record' => $category]))->assertOk();

        // Collections (manual/automatic rules).
        $collection = Collection::first();
        $this->get(CollectionResource::getUrl('create'))->assertOk();
        $this->get(CollectionResource::getUrl('edit', ['record' => $collection]))->assertOk();

        // Users (roles management, SuperAdmin-only fieldset).
        $this->get(UserResource::getUrl('create'))->assertOk();
        $this->get(UserResource::getUrl('edit', ['record' => $admin]))->assertOk();

        // Orders view page (infolist with snapshot items).
        $order = Order::factory()->create();
        $this->get(OrderResource::getUrl('view', ['record' => $order]))->assertOk();
    }

    /**
     * Regression: searchable(query:) closures receive container-injected
     * parameters named $search/$query — any other name (e.g. $s) explodes
     * with a BindingResolutionException only when a search actually runs.
     */
    #[Test]
    public function products_table_search_resolves_searchable_query(): void
    {
        $admin = User::where('email', 'admin@rawnaq.local')->first();
        $this->actingAs($admin);

        $product = Product::factory()->create([
            'name' => ['ar' => 'بنطلون جينز كلاسيك', 'en' => 'Classic jeans'],
        ]);

        Livewire::test(ListProducts::class)
            ->searchTable('بنطلون جينز')
            ->assertSuccessful()
            ->assertCanSeeTableRecords([$product]);
    }

    /** The ViewAction modal renders the dedicated infolist (not the edit form). */
    #[Test]
    public function product_view_action_renders_infolist(): void
    {
        $admin = User::where('email', 'admin@rawnaq.local')->first();
        $this->actingAs($admin);

        $product = Product::published()->first();

        $component = Livewire::test(ListProducts::class)
            ->callAction(TestAction::make('view')->table($product))
            ->assertSuccessful();

        $rendered = view('filament.products.product-details', [
            'getRecord' => fn () => $product,
        ])->render();

        $this->assertStringContainsString('xl:grid-cols-4', $rendered);
        $this->assertStringContainsString($product->code, $rendered);
    }

    /**
     * Simple resources keep their forms inside header-action modals; opening
     * the Create modal evaluates the same form tree end-to-end.
     */
    #[Test]
    #[DataProvider('managePageComponents')]
    public function simple_resource_create_modals_open(string $pageComponent): void
    {
        $admin = User::where('email', 'admin@rawnaq.local')->first();
        $this->actingAs($admin);

        Livewire::test($pageComponent)
            ->callAction('create')
            ->assertSuccessful();
    }

    public static function managePageComponents(): array
    {
        return [
            [ManageStyles::class],
            [ManageSizes::class],
            [ManageColors::class],
            [ManageBrands::class],
            [ManageDepartments::class],
            [ManageBanners::class],
            [ManagePages::class],
        ];
    }

    /**
     * Relation Managers تُحمَّل lazy عبر Livewire بعد فتح صفحة التعديل —
     * اختبار GET العادي لا يقيّمها. نركبها مباشرة لالتقاط أخطاء التعريف.
     */
    #[Test]
    public function collection_products_relation_manager_mounts(): void
    {
        $admin = User::where('email', 'admin@rawnaq.local')->first();
        $this->actingAs($admin);

        $collection = Collection::first();

        Livewire::test(ProductsRelationManager::class, [
            'ownerRecord' => $collection,
            'pageClass' => EditCollection::class,
        ])->assertSuccessful();
    }

    #[Test]
    public function editor_cannot_open_user_management(): void
    {
        $editor = User::where('email', 'editor@rawnaq.local')->first();

        $this->actingAs($editor)
            ->get(UserResource::getUrl('index'))
            ->assertForbidden();
    }
}
