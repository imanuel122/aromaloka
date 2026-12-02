<?php

namespace App\Services;

use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\ShippingLog;
use Closure;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class OrderService
{
    /** Pesanan sudah dibayar: mulai dikemas. */
    public function process(Order $order): Order
    {
        return $this->transition($order, [Order::STATUS_PAID], function (Order $o) {
            $o->update(['status' => Order::STATUS_PROCESSING]);

            $o->logs()->create([
                'status_text' => ShippingLog::TEXT_PROCESSING,
                'note' => 'Pesanan sedang dikemas.',
            ]);
        });
    }

    /** Memasukkan nomor resi dan menandai pesanan dikirim (atau memperbarui resi jika sudah dikirim). */
    public function ship(Order $order, string $courier, string $trackingNumber): Order
    {
        $allowed = [Order::STATUS_PAID, Order::STATUS_PROCESSING, Order::STATUS_SHIPPED];

        return $this->transition($order, $allowed, function (Order $o) use ($courier, $trackingNumber) {
            $updating = $o->status === Order::STATUS_SHIPPED;

            $o->update([
                'status' => Order::STATUS_SHIPPED,
                'courier' => $courier,
                'tracking_number' => $trackingNumber,
                'shipped_at' => $updating ? $o->shipped_at : now(),
            ]);

            $o->logs()->create([
                'status_text' => $updating ? ShippingLog::TEXT_RESI_UPDATED : ShippingLog::TEXT_SHIPPED,
                'note' => $updating
                    ? "Nomor resi diperbarui: {$courier} {$trackingNumber}."
                    : "Dikirim dengan {$courier}, nomor resi {$trackingNumber}.",
            ]);
        });
    }

    /** Paket sudah diterima pembeli. */
    public function complete(Order $order): Order
    {
        return $this->transition($order, [Order::STATUS_SHIPPED], function (Order $o) {
            $o->update(['status' => Order::STATUS_COMPLETED]);

            $o->logs()->create([
                'status_text' => ShippingLog::TEXT_DELIVERED,
                'note' => 'Paket telah diterima pembeli.',
            ]);
        });
    }

    /** Catatan pengiriman yang tampil di halaman Lacak Pesanan pembeli. */
    public function addUpdate(Order $order, string $note): Order
    {
        $allowed = [Order::STATUS_PAID, Order::STATUS_PROCESSING, Order::STATUS_SHIPPED];

        return $this->transition($order, $allowed, function (Order $o) use ($note) {
            $o->logs()->create([
                'status_text' => ShippingLog::TEXT_UPDATE,
                'note' => $note,
            ]);
        });
    }

    /** Membatalkan pesanan yang belum dibayar dan mengembalikan stoknya. */
    public function cancel(Order $order, ?string $reason = null): Order
    {
        return $this->transition($order, [Order::STATUS_PENDING], function (Order $o) use ($reason) {
            $this->restoreStock($o);

            $o->update(['status' => Order::STATUS_CANCELLED]);

            $o->logs()->create([
                'status_text' => ShippingLog::TEXT_CANCELLED,
                'note' => $reason ?: 'Pesanan dibatalkan oleh admin. Stok dikembalikan.',
            ]);
        });
    }

    /** Pesanan melewati batas waktu pembayaran: kedaluwarsa dan stok dikembalikan. */
    public function expire(Order $order): Order
    {
        return $this->transition($order, [Order::STATUS_PENDING], function (Order $o) {
            $this->restoreStock($o);

            $o->update(['status' => Order::STATUS_EXPIRED]);

            $o->logs()->create([
                'status_text' => ShippingLog::TEXT_EXPIRED,
                'note' => 'Batas waktu pembayaran habis. Stok dikembalikan.',
            ]);
        });
    }

    private function restoreStock(Order $order): void
    {
        $order->loadMissing('items');

        foreach ($order->items as $item) {
            ProductVariant::whereKey($item->product_variant_id)->increment('stock', $item->quantity);
        }
    }

    /**
     * Menjalankan perubahan di dalam transaksi dengan baris pesanan terkunci,
     * dan hanya jika status terbarunya masih sesuai.
     */
    private function transition(Order $order, array $allowedFrom, Closure $callback): Order
    {
        return DB::transaction(function () use ($order, $allowedFrom, $callback) {
            $fresh = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if (! in_array($fresh->status, $allowedFrom, true)) {
                throw new RuntimeException('Status pesanan sudah berubah. Muat ulang halaman, lalu coba lagi.');
            }

            $callback($fresh);

            return $fresh;
        });
    }
}
