<?php

namespace App\Models;

use App\Enums\BannerPosition;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Banner extends Model
{
    use HasTranslations;

    protected $fillable = [
        'title', 'subtitle', 'image', 'image_mobile', 'link_url',
        'position', 'sort_order', 'starts_at', 'ends_at', 'is_active',
    ];

    /** @var array<int, string> */
    public array $translatable = ['title', 'subtitle'];

    protected function casts(): array
    {
        return [
            'position' => BannerPosition::class,
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        $now = now();

        return $query->where('is_active', true)
            ->where(fn (Builder $q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now))
            ->where(fn (Builder $q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now));
    }

    public function scopePosition(Builder $query, BannerPosition $position): Builder
    {
        return $query->where('position', $position->value);
    }
}
