<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    public const AROMAS = [
        'floral' => 'Floral',
        'woody' => 'Woody',
        'citrus' => 'Citrus',
        'musk_amber' => 'Musk & Amber',
    ];

    protected $guarded = [];

    protected $casts = ['is_active' => 'boolean'];

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getStartingPriceAttribute(): ?int
    {
        return $this->variants->where('is_active', true)->min('price');
    }

    public function getAromaLabelAttribute(): string
    {
        return self::AROMAS[$this->aroma_family] ?? ucfirst((string) $this->aroma_family);
    }
}
