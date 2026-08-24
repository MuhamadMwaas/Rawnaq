<?php

namespace App\Models;

use App\Enums\SizeGroup;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Size extends Model
{
    protected $fillable = ['group', 'label', 'sort_order'];

    protected function casts(): array
    {
        return [
            'group' => SizeGroup::class,
        ];
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('group')->orderBy('sort_order');
    }
}
