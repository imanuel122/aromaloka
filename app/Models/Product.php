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

    /** Produk yang tampil di toko: aktif dan punya minimal satu varian aktif. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->whereHas('variants', fn($q) => $q->where('is_active', true));
    }

    public function getStartingPriceAttribute(): ?int
    {
        return $this->variants->where('is_active', true)->min('price');
    }

    public function getAromaLabelAttribute(): string
    {
        return self::AROMAS[$this->aroma_family] ?? ucfirst((string) $this->aroma_family);
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('images/' . $this->image) : null;
    }
}
