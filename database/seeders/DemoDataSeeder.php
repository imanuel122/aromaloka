<?php

namespace Database\Seeders;

use App\Models\FlatShippingRate;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\ShippingLog;
use Faker\Generator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Data contoh untuk demo: dashboard, daftar pesanan, dan halaman lacak.
 * Semua pesanan diberi catatan "[demo]" dan stok tidak diubah.
 * Hapus dengan SQL: DELETE FROM orders WHERE notes = '[demo]';
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $variants = ProductVariant::with('product')->where('is_active', true)->get();
        $rates = FlatShippingRate::where('is_active', true)->get();

        if ($variants->count() < 3 || $rates->isEmpty()) {
            $this->command?->warn('Produk atau tarif pengiriman belum ada. Jalankan seeder dasar dulu.');

            return;
        }

        $faker = fake('id_ID');

        $plan = [
            Order::STATUS_COMPLETED => 5,
            Order::STATUS_SHIPPED => 2,
            Order::STATUS_PROCESSING => 2,
            Order::STATUS_PAID => 3,
            Order::STATUS_PENDING => 2,
            Order::STATUS_CANCELLED => 1,
            Order::STATUS_EXPIRED => 1,
        ];

        foreach ($plan as $status => $count) {
            for ($i = 0; $i < $count; $i++) {
                $this->makeOrder($faker, $variants, $rates, $status);
            }
        }

        $this->command?->info('Data demo dibuat: ' . array_sum($plan) . ' pesanan.');
    }

    private function makeOrder(Generator $faker, $variants, $rates, string $status): void
    {
        $now = now();

        $createdAt = match ($status) {
            Order::STATUS_PENDING => $now->copy()->subHours(random_int(1, 6)),
            Order::STATUS_EXPIRED => $now->copy()->subDays(random_int(3, 6)),
            Order::STATUS_CANCELLED => $now->copy()->subDays(random_int(1, 5)),
            Order::STATUS_COMPLETED, Order::STATUS_SHIPPED => $now->copy()->subDays(random_int(2, 6))->subMinutes(random_int(0, 300)),
            default => $now->copy()->subDays(random_int(0, 3))->subHours(random_int(2, 10)),
        };

        // Item
        $items = [];
        $subtotal = 0;
        $weight = 0;

        foreach ($variants->random(random_int(1, 3)) as $variant) {
            $qty = random_int(1, 2);
            $lineTotal = $variant->price * $qty;
            $subtotal += $lineTotal;
            $weight += $variant->weight_gram * $qty;

            $items[] = [
                'product_variant_id' => $variant->id,
                'product_name' => $variant->product->name,
                'variant_label' => $variant->label,
                'price' => $variant->price,
                'quantity' => $qty,
                'subtotal' => $lineTotal,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ];
        }

        // Pengiriman dan waktu tiap tahap
        $rate = $rates->random();
        $shipping = $rate->cost * max(1, (int) ceil($weight / 1000));
        $courier = Order::COURIERS[array_rand(Order::COURIERS)];

        $isPaid = in_array($status, [Order::STATUS_PAID, Order::STATUS_PROCESSING, Order::STATUS_SHIPPED, Order::STATUS_COMPLETED], true);
        $isShipped = in_array($status, [Order::STATUS_SHIPPED, Order::STATUS_COMPLETED], true);

        $paidAt = $isPaid ? $createdAt->copy()->addMinutes(12) : null;
        $shippedAt = $isShipped ? $paidAt->copy()->addHours(random_int(20, 30)) : null;
        $trackingNumber = $isShipped ? Str::upper($courier) . random_int(1000000000, 9999999999) : null;

        $types = ['qris' => 'QRIS', 'bank_transfer' => 'Transfer Bank (Virtual Account)', 'gopay' => 'GoPay'];
        $type = array_rand($types);

        $order = Order::create([
            'order_number' => 'TMP-' . Str::uuid(),
            'tracking_token' => Str::random(40),
            'customer_name' => $faker->name(),
            'customer_email' => $faker->unique()->safeEmail(),
            'customer_phone' => '08' . random_int(1, 9) . str_pad((string) random_int(0, 99999999), 8, '0', STR_PAD_LEFT),
            'shipping_address' => $faker->streetAddress(),
            'province' => $rate->province,
            'city' => $faker->city(),
            'postal_code' => (string) random_int(10000, 99999),
            'courier' => $courier,
            'shipping_cost' => $shipping,
            'total_weight_gram' => $weight,
            'tracking_number' => $trackingNumber,
            'shipped_at' => $shippedAt,
            'subtotal' => $subtotal,
            'grand_total' => $subtotal + $shipping,
            'status' => $status,
            'expires_at' => $createdAt->copy()->addHours(Order::PAYMENT_WINDOW_HOURS),
            'paid_at' => $paidAt,
            'notes' => '[demo]',
            'created_at' => $createdAt,
            'updated_at' => $shippedAt ?? $paidAt ?? $createdAt,
        ]);

        $number = 'AL-' . $createdAt->format('Ymd') . '-' . str_pad((string) $order->id, 4, '0', STR_PAD_LEFT);

        // Query builder dipakai agar updated_at tidak ikut berubah
        DB::table('orders')->where('id', $order->id)->update(['order_number' => $number]);

        $order->items()->createMany($items);

        // Riwayat: [judul, catatan, waktu]
        $logs = [[ShippingLog::TEXT_CREATED, 'Menunggu pembayaran.', $createdAt]];

        if ($isPaid) {
            $logs[] = [ShippingLog::TEXT_PAID, 'Metode: ' . $types[$type] . '.', $paidAt];
        }

        if (in_array($status, [Order::STATUS_PROCESSING, Order::STATUS_SHIPPED, Order::STATUS_COMPLETED], true)) {
            $logs[] = [ShippingLog::TEXT_PROCESSING, 'Pesanan sedang dikemas.', $paidAt->copy()->addHour()];
        }

        if ($isShipped) {
            $logs[] = [ShippingLog::TEXT_SHIPPED, "Dikirim dengan {$courier}, nomor resi {$trackingNumber}.", $shippedAt];
            $logs[] = [ShippingLog::TEXT_UPDATE, 'Paket tiba di hub kota tujuan.', $shippedAt->copy()->addHours(6)];
        }

        if ($status === Order::STATUS_COMPLETED) {
            $logs[] = [ShippingLog::TEXT_DELIVERED, 'Paket telah diterima pembeli.', $shippedAt->copy()->addDay()->min($now)];
        }

        if ($status === Order::STATUS_CANCELLED) {
            $logs[] = [ShippingLog::TEXT_CANCELLED, 'Pesanan dibatalkan oleh admin. Stok dikembalikan.', $createdAt->copy()->addMinutes(30)];
        }

        if ($status === Order::STATUS_EXPIRED) {
            $logs[] = [ShippingLog::TEXT_EXPIRED, 'Batas waktu pembayaran habis. Stok dikembalikan.', $createdAt->copy()->addHours(Order::PAYMENT_WINDOW_HOURS)];
        }

        foreach ($logs as [$text, $note, $at]) {
            $order->logs()->create([
                'status_text' => $text,
                'note' => $note,
                'created_at' => $at,
                'updated_at' => $at,
            ]);
        }

        if ($isPaid) {
            $order->payments()->create([
                'midtrans_order_id' => $number . '-1',
                'transaction_id' => (string) Str::uuid(),
                'payment_type' => $type,
                'transaction_status' => 'settlement',
                'gross_amount' => $subtotal + $shipping,
                'paid_at' => $paidAt,
                'created_at' => $createdAt,
                'updated_at' => $paidAt,
            ]);
        }
    }
}
