<?php

namespace App\Support;

use App\Models\ProductVariant;
use Illuminate\Support\Collection;

class Cart
{
    public const MAX_QTY = 10;
    private const KEY = 'cart';

    /** @return array<int,int> [id_varian => jumlah] */
    public function raw(): array
    {
        return session(self::KEY, []);
    }

    public function count(): int
    {
        return array_sum($this->raw());
    }

    public function quantityOf(int $variantId): int
    {
        return $this->raw()[$variantId] ?? 0;
    }

    /** Menambah jumlah, dibatasi stok dan MAX_QTY. Mengembalikan jumlah akhir di keranjang. */
    public function add(ProductVariant $variant, int $qty): int
    {
        $cart = $this->raw();
        $limit = min($variant->stock, self::MAX_QTY);
        $new = min(($cart[$variant->id] ?? 0) + $qty, $limit);

        if ($new > 0) {
            $cart[$variant->id] = $new;
            session([self::KEY => $cart]);
        }

        return max($new, 0);
    }

    /** Mengubah jumlah item yang sudah ada. Mengembalikan jumlah akhir (0 jika dihapus/tidak ada). */
    public function set(ProductVariant $variant, int $qty): int
    {
        $cart = $this->raw();

        if (! isset($cart[$variant->id])) {
            return 0;
        }

        $limit = min($variant->stock, self::MAX_QTY);

        if ($limit < 1) {
            unset($cart[$variant->id]);
            session([self::KEY => $cart]);

            return 0;
        }

        $cart[$variant->id] = max(1, min($qty, $limit));
        session([self::KEY => $cart]);

        return $cart[$variant->id];
    }

    public function remove(int $variantId): void
    {
        $cart = $this->raw();
        unset($cart[$variantId]);
        session([self::KEY => $cart]);
    }

    public function clear(): void
    {
        session()->forget(self::KEY);
    }

    /**
     * Membersihkan keranjang dari produk yang sudah tidak tersedia
     * dan menyesuaikan jumlah dengan stok. Mengembalikan daftar pemberitahuan.
     *
     * @return string[]
     */
    public function sync(): array
    {
        $raw = $this->raw();
        $notices = [];

        if (! $raw) {
            return $notices;
        }

        $variants = ProductVariant::with('product')->whereIn('id', array_keys($raw))->get()->keyBy('id');
        $clean = [];

        foreach ($raw as $id => $qty) {
            $variant = $variants->get($id);

            if (! $variant || ! $variant->is_active || ! $variant->product?->is_active || $variant->stock < 1) {
                $name = $variant ? "{$variant->product->name} ({$variant->label})" : 'Satu produk';
                $notices[] = "{$name} sudah tidak tersedia dan dikeluarkan dari keranjang.";
                continue;
            }

            $limit = min($variant->stock, self::MAX_QTY);

            if ($qty > $limit) {
                $notices[] = "Jumlah {$variant->product->name} ({$variant->label}) disesuaikan dengan stok yang tersedia.";
                $qty = $limit;
            }

            $clean[$id] = $qty;
        }

        session([self::KEY => $clean]);

        return $notices;
    }

    /** Baris keranjang lengkap dengan data varian dan produk. */
    public function lines(): Collection
    {
        $raw = $this->raw();

        if (! $raw) {
            return collect();
        }

        $variants = ProductVariant::with('product')->whereIn('id', array_keys($raw))->get()->keyBy('id');

        return collect($raw)
            ->map(function ($qty, $id) use ($variants) {
                $variant = $variants->get($id);

                return $variant ? (object) [
                    'variant' => $variant,
                    'qty' => $qty,
                    'subtotal' => $variant->price * $qty,
                    'weight' => $variant->weight_gram * $qty,
                ] : null;
            })
            ->filter()
            ->values();
    }
}
