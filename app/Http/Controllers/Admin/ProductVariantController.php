<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductVariantController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $data = $this->validated($request, $product, null, 'variant_new');
        $data['sku'] = $this->sku($product, $data['size_ml']);

        $product->variants()->create($data);

        return back()->with('success', 'Varian ' . $data['size_ml'] . ' ml ditambahkan.');
    }

    public function update(Request $request, Product $product, ProductVariant $variant)
    {
        abort_unless($variant->product_id === $product->id, 404);

        $data = $this->validated($request, $product, $variant, 'variant_' . $variant->id);
        $data['sku'] = $this->sku($product, $data['size_ml']);

        $variant->update($data);

        return back()->with('success', 'Varian ' . $variant->size_ml . ' ml disimpan.');
    }

    public function destroy(Product $product, ProductVariant $variant)
    {
        abort_unless($variant->product_id === $product->id, 404);

        if (OrderItem::where('product_variant_id', $variant->id)->exists()) {
            return back()->with('error', 'Varian ini sudah pernah dipesan sehingga tidak bisa dihapus. Nonaktifkan saja.');
        }

        $variant->delete();

        return back()->with('success', 'Varian dihapus.');
    }

    /** Memvalidasi dengan "error bag" sendiri supaya galat satu varian tidak muncul di varian lain. */
    private function validated(Request $request, Product $product, ?ProductVariant $variant, string $bag): array
    {
        $data = $request->validateWithBag($bag, [
            'size_ml' => [
                'required',
                'integer',
                'min:1',
                'max:1000',
                Rule::unique('product_variants', 'size_ml')
                    ->where('product_id', $product->id)
                    ->ignore($variant?->id),
            ],
            'price' => ['required', 'integer', 'min:1000', 'max:100000000'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'weight_gram' => ['required', 'integer', 'min:1', 'max:5000'],
        ], [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min' => ':attribute minimal :min.',
            'max' => ':attribute maksimal :max.',
            'size_ml.unique' => 'Produk ini sudah punya varian dengan ukuran tersebut.',
        ], [
            'size_ml' => 'Ukuran',
            'price' => 'Harga',
            'stock' => 'Stok',
            'weight_gram' => 'Berat',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function sku(Product $product, int $size): string
    {
        return 'AL-' . $product->id . '-' . $size;
    }
}
