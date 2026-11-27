<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function getStartingPriceAttribute(): ?int
    {
        return $this->variants->min('price');
    }

    public function getAromaLabelAttribute(): string
    {
        return [
            'floral' => 'Floral',
            'woody' => 'Woody',
            'citrus' => 'Citrus',
            'musk_amber' => 'Musk & Amber',
        ][$this->aroma_family] ?? ucfirst((string) $this->aroma_family);
    }
}
