<?php

namespace App\Models;

use App\Enums\CollectionType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Translatable\HasTranslations;

class Collection extends Model
{
    use HasTranslations;

    protected $fillable = [
        'slug', 'name', 'description', 'type', 'rules',
        'image', 'sort_order', 'is_active',
    ];

    /** @var array<int, string> */
    public array $translatable = ['name', 'description'];

    protected function casts(): array
    {
        return [
            'rules' => 'array',
            'is_active' => 'boolean',
            'type' => CollectionType::class,
        ];
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)
            ->withPivot('sort_order')
            ->orderByPivot('sort_order');
    }

    /**
     * Resolve the products a collection should show.
     * Manual → pivot selection. Automatic → rules JSON, e.g.
     * {"kind": "offers" | "new_arrivals" | "best_sellers", "limit": 12}.
     */
    public function resolvedProducts(?int $limit = null): mixed
    {
        $query = Product::published()
            ->with(['category', 'variants.size', 'images']);

        $products = match ($this->type) {
            CollectionType::Manual => $query->whereIn(
                'id', $this->products()->pluck('products.id')
            )->orderBy('id'),
            default => $this->applyAutomaticRules($query),
        };

        if ($limit !== null) {
            return $products->limit($limit)->get();
        }

        return $products->paginate(24);
    }

    protected function applyAutomaticRules(Builder $query): Builder
    {
        return match ($this->rules['kind'] ?? 'new_arrivals') {
            'offers' => $query->onSale(),
            'best_sellers' => $query->bestSelling(),
            default => $query->newArrivals(),
        };
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order');
    }
}
