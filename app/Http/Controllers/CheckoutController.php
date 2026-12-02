<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\FlatShippingRate;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use App\Mail\OrderConfirmationMail;
use Illuminate\Support\Facades\Mail;
use Throwable;

class CheckoutController extends Controller
{
    public function __construct(private Cart $cart) {}

    public function index()
    {
        $notices = $this->cart->sync();
        $lines = $this->cart->lines();

        if ($lines->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjangmu masih kosong.');
        }

        return view('checkout.index', [
            'lines' => $lines,
            'notices' => $notices,
            'subtotal' => (int) $lines->sum('subtotal'),
            'weight' => (int) $lines->sum('weight'),
            'provinces' => FlatShippingRate::where('is_active', true)->orderBy('province')->pluck('province'),
        ]);
    }

    /** Menghitung ongkir untuk provinsi yang dipilih (dipanggil lewat AJAX). */
    public function shipping(Request $request)
    {
        $data = $request->validate([
            'province' => ['required', 'string', 'max:100'],
        ]);

        $weight = (int) $this->cart->lines()->sum('weight');

        return response()->json([
            'cost' => FlatShippingRate::costFor($data['province'], $weight),
            'weight' => $weight,
        ]);
    }

    public function store(CheckoutRequest $request)
    {
        $lines = $this->cart->lines();

        if ($lines->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjangmu masih kosong.');
        }

        $data = $request->validated();

        try {
            $order = DB::transaction(function () use ($lines, $data) {
                $ids = $lines->map(fn($line) => $line->variant->id)->all();

                // Kunci baris varian agar stok tidak bisa diambil dua pembeli sekaligus
                $variants = ProductVariant::with('product')
                    ->whereIn('id', $ids)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $items = [];
                $subtotal = 0;
                $weight = 0;

                foreach ($lines as $line) {
                    $variant = $variants->get($line->variant->id);
                    $label = $variant ? "{$variant->product->name} ({$variant->label})" : 'Salah satu produk';

                    if (! $variant || ! $variant->is_active || ! $variant->product->is_active || $variant->stock < $line->qty) {
                        throw new RuntimeException("Stok {$label} tidak mencukupi atau sudah tidak tersedia. Mohon periksa kembali pesananmu.");
                    }

                    $lineSubtotal = $variant->price * $line->qty;
                    $subtotal += $lineSubtotal;
                    $weight += $variant->weight_gram * $line->qty;

                    $items[] = [
                        'product_variant_id' => $variant->id,
                        'product_name' => $variant->product->name,
                        'variant_label' => $variant->label,
                        'price' => $variant->price,
                        'quantity' => $line->qty,
                        'subtotal' => $lineSubtotal,
                    ];

                    $variant->decrement('stock', $line->qty);
                }

                // Ongkir dihitung ulang di server, tidak memakai angka dari browser
                $shipping = FlatShippingRate::costFor($data['province'], $weight);

                if ($shipping === null) {
                    throw new RuntimeException('Tarif pengiriman ke provinsi tersebut belum tersedia.');
                }

                $order = Order::create([
                    'order_number' => 'TMP-' . Str::uuid(), // sementara, diganti setelah id diketahui
                    'tracking_token' => Str::random(40),
                    'customer_name' => $data['customer_name'],
                    'customer_email' => $data['customer_email'],
                    'customer_phone' => $data['customer_phone'],
                    'shipping_address' => $data['shipping_address'],
                    'province' => $data['province'],
                    'city' => $data['city'],
                    'postal_code' => $data['postal_code'],
                    'courier' => $data['courier'],
                    'shipping_cost' => $shipping,
                    'total_weight_gram' => $weight,
                    'subtotal' => $subtotal,
                    'grand_total' => $subtotal + $shipping,
                    'status' => Order::STATUS_PENDING,
                    'expires_at' => now()->addHours(Order::PAYMENT_WINDOW_HOURS),
                    'notes' => $data['notes'] ?? null,
                ]);

                $order->update([
                    'order_number' => 'AL-' . now()->format('Ymd') . '-' . str_pad((string) $order->id, 4, '0', STR_PAD_LEFT),
                ]);

                $order->items()->createMany($items);

                $order->logs()->create([
                    'status_text' => 'Pesanan dibuat',
                    'note' => 'Menunggu pembayaran.',
                ]);

                return $order;
            });
        } catch (RuntimeException $e) {
            return redirect()->route('checkout.index')->withInput()->with('error', $e->getMessage());
        }

        $this->cart->clear();

        // Email konfirmasi berisi nomor pesanan dan tautan lacak/bayar.
        // Kegagalan mengirim email tidak boleh menggagalkan pesanan.
        try {
            Mail::to($order->customer_email)->send(new OrderConfirmationMail($order->load('items')));
        } catch (Throwable $e) {
            report($e);
        }

        return redirect()->route('orders.success', ['order' => $order->tracking_token, 'bayar' => 1]);
    }
}
