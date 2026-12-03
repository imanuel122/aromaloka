<?php

namespace App\Http\Controllers;

use App\Models\ProductVariant;
use Illuminate\Support\Arr;

class PageController extends Controller
{
    public function about()
    {
        $sizes = ProductVariant::where('is_active', true)->distinct()->orderBy('size_ml')->pluck('size_ml');

        return view('pages.about', [
            'startingPrice' => ProductVariant::where('is_active', true)->min('price'),
            'sizesText' => $sizes->isEmpty()
                ? '30 ml, 50 ml, dan 100 ml'
                : Arr::join($sizes->map(fn($size) => $size . ' ml')->all(), ', ', ' dan '),
        ]);
    }
}
