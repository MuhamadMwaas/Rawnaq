<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class Color extends Model
{
    use HasTranslations;

    protected $fillable = ['name', 'hex', 'code', 'sort_order'];

    /** @var array<int, string> */
    public array $translatable = ['name'];

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }
}
