<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Spatie\Translatable\HasTranslations;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    use HasSlug;
    use HasTranslations;
    use SoftDeletes;

    protected $fillable = [
        'code', 'department_id', 'category_id', 'brand_id', 'slug',
        'name', 'short_description', 'description', 'material', 'care_instructions',
        'price', 'sale_price', 'sale_starts_at', 'sale_ends_at', 'cost_price',
        'stock_tracking', 'is_featured', 'is_active', 'published_at',
        'meta_title', 'meta_description',
    ];

    /** @var array<int, string> */
    public array $translatable = [
        'name', 'short_description', 'description', 'material',
        'care_instructions', 'meta_title', 'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'sale_starts_at' => 'datetime',
            'sale_ends_at' => 'datetime',
            'published_at' => 'datetime',
            'stock_tracking' => 'boolean',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Slug is generated once at creation from the Arabic name and then stays
     * stable forever (spec §14) — never regenerated on name edits.
     */
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::createWithLocales(['ar'])
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function styles(): BelongsToMany
    {
        return $this->belongsToMany(Style::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('id');
    }

    public function activeVariants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->where('is_active', true)->orderBy('id');
    }

    public function collections(): BelongsToMany
    {
        return $this->belongsToMany(Collection::class);
    }

    public function files(): MorphMany
    {
        return $this->morphMany(File::class, 'fileable', 'instance_type', 'instance_id');
    }

    /** Gallery images ordered by sort_order with primary first. */
    public function images(): MorphMany
    {
        return $this->morphMany(File::class, 'fileable', 'instance_type', 'instance_id')
            ->where('group', 'images')
            ->orderByDesc('is_primary')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Business logic
    |--------------------------------------------------------------------------
    */

    /** Effective selling price: sale price when inside its window (spec §5.1). */
    public function effectivePrice(): string
    {
        if ($this->isOnSale()) {
            return (string) $this->sale_price;
        }

        return (string) $this->price;
    }

    public function isOnSale(): bool
    {
        if ($this->sale_price === null) {
            return false;
        }
        if ($this->sale_starts_at && $this->sale_starts_at->isFuture()) {
            return false;
        }
        if ($this->sale_ends_at && $this->sale_ends_at->isPast()) {
            return false;
        }

        return true;
    }

    public function discountPercent(): int
    {
        if (! $this->isOnSale() || (float) $this->price <= 0) {
            return 0;
        }

        return (int) round((1 - ((float) $this->sale_price / (float) $this->price)) * 100);
    }

    /** Total sellable stock across active variants; null when tracking disabled. */
    public function totalStock(): ?int
    {
        if (! $this->relationLoaded('variants')) {
            $this->load('variants');
        }

        if (! $this->stock_tracking) {
            return null;
        }

        return (int) $this->variants->where('is_active', true)->sum('stock_quantity');
    }

    public function isInStock(): bool
    {
        if (! $this->stock_tracking) {
            return true;
        }

        return $this->totalStock() > 0;
    }

    public function isNewArrival(): bool
    {
        return $this->published_at !== null && $this->published_at->gte(now()->subDays(30));
    }

    public function primaryImage(): ?File
    {
        if ($this->relationLoaded('images')) {
            return $this->images->first();
        }

        return $this->images()->first();
    }

    public function incrementViews(): void
    {
        static::withoutTimestamps(fn () => $this->increment('views_count'));
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    /** Visible on the storefront: active + already published. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeOnSale(Builder $query): Builder
    {
        return $query->whereNotNull('sale_price')
            ->where(function (Builder $q) {
                $q->whereNull('sale_starts_at')->orWhere('sale_starts_at', '<=', now());
            })
            ->where(function (Builder $q) {
                $q->whereNull('sale_ends_at')->orWhere('sale_ends_at', '>=', now());
            });
    }

    /** New arrivals: published within the last 30 days (spec §4). */
    public function scopeNewArrivals(Builder $query): Builder
    {
        return $query->whereBetween('published_at', [now()->subDays(30), now()]);
    }

    public function scopeInCategories(Builder $query, array $categoryIds): Builder
    {
        return $query->whereIn('category_id', $categoryIds);
    }

    public function scopeInStyles(Builder $query, array $styleIds): Builder
    {
        return $query->whereHas('styles', fn (Builder $q) => $q->whereIn('styles.id', $styleIds));
    }

    public function scopeWithSizes(Builder $query, array $sizeIds): Builder
    {
        return $query->whereHas('variants', fn (Builder $q) => $q->whereIn('size_id', $sizeIds));
    }

    public function scopeWithColors(Builder $query, array $colorIds): Builder
    {
        return $query->whereHas('variants', fn (Builder $q) => $q->whereIn('color_id', $colorIds));
    }

    public function scopePriceBetween(Builder $query, float $min, float $max): Builder
    {
        return $query->where(function (Builder $q) use ($min, $max) {
            // Compare against effective price (sale price when present).
            $q->where(function (Builder $qq) use ($min, $max) {
                $qq->whereNotNull('sale_price')->whereBetween('sale_price', [$min, $max]);
            })->orWhere(function (Builder $qq) use ($min, $max) {
                $qq->whereNull('sale_price')->whereBetween('price', [$min, $max]);
            });
        });
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], trim($term)).'%';

        // The translatable columns store {"ar": "...", "en": "..."} so a plain
        // LIKE over the raw JSON finds the term inside any locale — portable
        // across MySQL and SQLite without engine-specific JSON functions.
        return $query->where(function (Builder $q) use ($like) {
            $q->where('name', 'LIKE', $like)
                ->orWhere('code', 'LIKE', $like)
                ->orWhere('description', 'LIKE', $like);
        });
    }

    /** Products ordered by confirmed/delivered sales volume (spec §4). */
    public function scopeBestSelling(Builder $query): Builder
    {
        return $query->select('products.*')
            ->selectRaw('(SELECT COALESCE(SUM(oi.quantity), 0) FROM order_items oi
                INNER JOIN orders o ON o.id = oi.order_id
                WHERE oi.product_id = products.id AND o.status NOT IN (?, ?)) AS sales_count',
                ['pending', 'cancelled'])
            ->orderByDesc('sales_count');
    }
}
