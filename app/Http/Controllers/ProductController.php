<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Support\AromaNotes;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // Batas slider harga diambil dari harga varian aktif (dibulatkan ke 10 ribu)
        $activeVariants = ProductVariant::where('is_active', true);
        $priceFloor = (int) (floor(((clone $activeVariants)->min('price') ?? 0) / 10000) * 10000);
        $priceCeil = (int) (ceil(((clone $activeVariants)->max('price') ?? 0) / 10000) * 10000);
        $priceCeil = max($priceCeil, $priceFloor + 10000);

        $rawMax = $request->query('harga_maks');
        $priceNow = filled($rawMax)
            ? min(max((int) $rawMax, $priceFloor), $priceCeil)
            : $priceCeil;
        $filterPrice = $priceNow < $priceCeil;

        $size = (int) $request->query('ukuran');

        $query = Product::query()
            ->select('products.*')
            ->selectRaw("(select coalesce(sum(oi.quantity), 0)
                from order_items oi
                join product_variants pv on pv.id = oi.product_variant_id
                join orders o on o.id = oi.order_id
                where pv.product_id = products.id
                  and o.status in ('paid', 'processing', 'shipped', 'completed')) as sold_count")
            ->active()
            ->with(['variants' => fn($q) => $q->where('is_active', true)])
            ->withMin(['variants as min_price' => fn($q) => $q->where('is_active', true)], 'price');

        if (filled($search = trim((string) $request->query('q')))) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        if (filled($aroma = $request->query('aroma'))) {
            $query->where('aroma_family', $aroma);
        }

        // Ukuran dan harga diperiksa pada varian yang sama
        if ($size > 0 || $filterPrice) {
            $query->whereHas('variants', function ($q) use ($size, $filterPrice, $priceNow) {
                $q->where('is_active', true);

                if ($size > 0) {
                    $q->where('size_ml', $size);
                }

                if ($filterPrice) {
                    $q->where('price', '<=', $priceNow);
                }
            });
        }

        match ($request->query('urut', 'terlaris')) {
            'terbaru' => $query->orderByDesc('id'),
            'termurah' => $query->orderBy('min_price')->orderBy('id'),
            'termahal' => $query->orderByDesc('min_price')->orderBy('id'),
            'nama' => $query->orderBy('name'),
            default => $query->orderByDesc('sold_count')->orderByDesc('id'),
        };

        return view('products.index', [
            'products' => $query->paginate(9)->withQueryString(),
            'aromas' => Product::AROMAS,
            'sizes' => ProductVariant::where('is_active', true)->distinct()->orderBy('size_ml')->pluck('size_ml'),
            'sorts' => [
                'terlaris' => 'Terlaris',
                'terbaru' => 'Terbaru',
                'termurah' => 'Harga terendah',
                'termahal' => 'Harga tertinggi',
                'nama' => 'Nama A–Z',
            ],
            'priceFloor' => $priceFloor,
            'priceCeil' => $priceCeil,
            'priceNow' => $priceNow,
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
            'noteGroups' => AromaNotes::groups($product),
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
