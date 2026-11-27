<?php

namespace App\Http\Controllers;

use App\Models\ProductVariant;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private Cart $cart) {}

    public function index()
    {
        $notices = $this->cart->sync();
        $lines = $this->cart->lines();

        return view('cart.index', compact('lines', 'notices'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:' . Cart::MAX_QTY],
        ]);

        $variant = ProductVariant::with('product')->findOrFail($data['variant_id']);

        if (! $variant->is_active || ! $variant->product->is_active || $variant->stock < 1) {
            return back()->with('error', 'Maaf, produk ini sedang tidak tersedia.');
        }

        $label = "{$variant->product->name} ({$variant->label})";
        $before = $this->cart->quantityOf($variant->id);
        $after = $this->cart->add($variant, $data['quantity']);

        if ($after <= $before) {
            return back()->with('error', "Jumlah {$label} di keranjang sudah mencapai batas pembelian atau stok.");
        }

        $message = ($after - $before) < $data['quantity']
            ? "{$label} ditambahkan, tetapi jumlahnya dibatasi sesuai stok dan batas pembelian."
            : "{$label} ditambahkan ke keranjang.";

        return back()->with('success', $message);
    }

    public function update(Request $request, ProductVariant $variant)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:' . Cart::MAX_QTY],
        ]);

        $quantity = $this->cart->set($variant, $data['quantity']);

        if ($request->expectsJson()) {
            return response()->json([
                'quantity' => $quantity,
                'cart_count' => $this->cart->count(),
            ]);
        }

        return redirect()->route('cart.index');
    }

    public function destroy(Request $request, int $variant)
    {
        $this->cart->remove($variant);

        if ($request->expectsJson()) {
            return response()->json(['cart_count' => $this->cart->count()]);
        }

        return redirect()->route('cart.index');
    }
}
