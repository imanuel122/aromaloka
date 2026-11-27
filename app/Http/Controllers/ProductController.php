<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()
            ->active()
            ->with(['variants' => fn($q) => $q->where('is_active', true)])
            ->withMin(['variants as min_price' => fn($q) => $q->where('is_active', true)], 'price');

        if (filled($search = trim((string) $request->query('q')))) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        if (filled($aroma = $request->query('aroma'))) {
            $query->where('aroma_family', $aroma);
        }

        if ((int) $request->query('ukuran') > 0) {
            $size = (int) $request->query('ukuran');
            $query->whereHas('variants', fn($q) => $q->where('is_active', true)->where('size_ml', $size));
        }

        match ($request->query('urut')) {
            'termurah' => $query->orderBy('min_price')->orderBy('id'),
            'termahal' => $query->orderByDesc('min_price')->orderBy('id'),
            'nama' => $query->orderBy('name'),
            default => $query->orderByDesc('id'),
        };

        return view('products.index', [
            'products' => $query->paginate(9)->withQueryString(),
            'aromas' => Product::AROMAS,
            'sizes' => ProductVariant::where('is_active', true)->distinct()->orderBy('size_ml')->pluck('size_ml'),
            'sorts' => [
                'terbaru' => 'Terbaru',
                'termurah' => 'Harga terendah',
                'termahal' => 'Harga tertinggi',
                'nama' => 'Nama A–Z',
            ],
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        $variants = $product->variants()->where('is_active', true)->orderBy('size_ml')->get();
        abort_if($variants->isEmpty(), 404);

        $default = $variants->first(fn($v) => (int) $v->size_ml === 50 && $v->stock > 0)
            ?? $variants->first(fn($v) => $v->stock > 0)
            ?? $variants->first();

        $related = Product::active()
            ->with('variants')
            ->where('id', '!=', $product->id)
            ->orderByRaw('CASE WHEN aroma_family = ? THEN 0 ELSE 1 END', [$product->aroma_family])
            ->orderBy('id')
            ->take(3)
            ->get();

        return view('products.show', [
            'product' => $product,
            'variants' => $variants,
            'default' => $default,
            'related' => $related,
            'variantData' => $variants->map(fn($v) => [
                'id' => $v->id,
                'size' => $v->size_ml,
                'price' => $v->price,
                'stock' => $v->stock,
                'weight' => $v->weight_gram,
            ])->values(),
        ]);
    }
}
