<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class MidtransService
{
    private const MIN_EXPIRY_MINUTES = 5;
    private const MAX_EXPIRY_MINUTES = 7 * 24 * 60;

    public function clientKey(): string
    {
        return (string) config('midtrans.client_key');
    }

    public function snapJsUrl(): string
    {
        return config('midtrans.is_production')
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    private function snapApiUrl(): string
    {
        return config('midtrans.is_production')
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    private function apiBaseUrl(): string
    {
        return config('midtrans.is_production')
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';
    }

    private function http(): PendingRequest
    {
        return Http::withBasicAuth((string) config('midtrans.server_key'), '')
            ->acceptJson()
            ->asJson()
            ->timeout(15);
    }

    /**
     * Mengembalikan percobaan bayar yang masih berjalan (dipakai ulang),
     * atau membuat transaksi Snap baru jika belum ada.
     */
    public function payableAttempt(Order $order): Payment
    {
        if (blank(config('midtrans.server_key')) || blank(config('midtrans.client_key'))) {
            throw new RuntimeException('Konfigurasi Midtrans belum lengkap. Isi MIDTRANS_SERVER_KEY dan MIDTRANS_CLIENT_KEY di file .env.');
        }

        return DB::transaction(function () use ($order) {
            // Kunci pesanan agar dua permintaan bersamaan tidak membuat dua transaksi
            Order::whereKey($order->id)->lockForUpdate()->first();

            $existing = $order->payments()
                ->whereNotNull('snap_token')
                ->whereNull('paid_at')
                ->where(fn($q) => $q->whereNull('transaction_status')->orWhere('transaction_status', 'pending'))
                ->latest('id')
                ->first();

            if ($existing) {
                return $existing;
            }

            $seconds = $order->expires_at
                ? $order->expires_at->getTimestamp() - time()
                : self::MAX_EXPIRY_MINUTES * 60;

            if ($seconds < self::MIN_EXPIRY_MINUTES * 60) {
                throw new RuntimeException('Waktu pembayaran pesanan ini sudah hampir atau sudah habis.');
            }

            $minutes = min((int) ceil($seconds / 60), self::MAX_EXPIRY_MINUTES);

            $order->loadMissing('items');

            $payment = $order->payments()->create([
                'midtrans_order_id' => $order->order_number . '-' . ($order->payments()->count() + 1),
                'gross_amount' => $order->grand_total,
            ]);

            try {
                $response = $this->http()->post($this->snapApiUrl(), $this->snapPayload($order, $payment, $minutes));
            } catch (ConnectionException $e) {
                throw new RuntimeException('Tidak dapat terhubung ke Midtrans. Periksa koneksi internet lalu coba lagi.');
            }

            if ($response->failed() || blank($response->json('token'))) {
                Log::error('Midtrans Snap gagal membuat transaksi', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                throw new RuntimeException('Pembayaran belum bisa dimulai. Periksa kunci API Midtrans, lalu coba lagi.');
            }

            $payment->update(['snap_token' => $response->json('token')]);

            return $payment;
        });
    }

    private function snapPayload(Order $order, Payment $payment, int $minutes): array
    {
        $items = $order->items->map(fn($item) => [
            'id' => 'V' . $item->product_variant_id,
            'price' => (int) $item->price,
            'quantity' => (int) $item->quantity,
            'name' => Str::limit($item->product_name . ' ' . $item->variant_label, 50, ''),
        ])->all();

        if ($order->shipping_cost > 0) {
            $items[] = [
                'id' => 'ONGKIR',
                'price' => (int) $order->shipping_cost,
                'quantity' => 1,
                'name' => Str::limit('Ongkos kirim' . ($order->courier ? ' ' . $order->courier : ''), 50, ''),
            ];
        }

        return [
            'transaction_details' => [
                'order_id' => $payment->midtrans_order_id,
                'gross_amount' => (int) $order->grand_total,
            ],
            'item_details' => $items,
            'customer_details' => [
                'first_name' => Str::limit($order->customer_name, 50, ''),
                'email' => $order->customer_email,
                'phone' => $order->customer_phone,
                'shipping_address' => [
                    'first_name' => Str::limit($order->customer_name, 50, ''),
                    'phone' => $order->customer_phone,
                    'address' => Str::limit($order->shipping_address, 200, ''),
                    'city' => Str::limit($order->city, 50, ''),
                    'postal_code' => $order->postal_code,
                    'country_code' => 'IDN',
                ],
            ],
            // Waktu kedaluwarsa pembayaran disamakan dengan batas waktu pesanan
            'expiry' => [
                'start_time' => now()->format('Y-m-d H:i:s O'),
                'unit' => 'minute',
                'duration' => $minutes,
            ],
        ];
    }

    /**
     * Memeriksa tanda tangan: SHA512(order_id + status_code + gross_amount + kunci).
     * Sejak 28 Okt 2026 Midtrans memakai Signature Secret Key yang terpisah dari Server Key.
     * Server Key tetap diterima sebagai cadangan (akun lama, atau saat kunci baru diganti).
     */
    public function validSignature(array $payload): bool
    {
        $base = (string) ($payload['order_id'] ?? '')
            . (string) ($payload['status_code'] ?? '')
            . (string) ($payload['gross_amount'] ?? '');

        $received = (string) ($payload['signature_key'] ?? '');

        $keys = array_filter([
            (string) config('midtrans.signature_key'),
            (string) config('midtrans.server_key'),
        ]);

        foreach ($keys as $key) {
            if (hash_equals(hash('sha512', $base . $key), $received)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Menerapkan notifikasi/status Midtrans yang tanda tangannya sudah diperiksa.
     * Aman dipanggil berulang dan tidak berurutan.
     */
    public function applyVerified(array $payload): bool
    {
        return DB::transaction(function () use ($payload) {
            $payment = Payment::where('midtrans_order_id', (string) ($payload['order_id'] ?? ''))
                ->lockForUpdate()
                ->first();

            if (! $payment) {
                return false;
            }

            $order = Order::whereKey($payment->order_id)->lockForUpdate()->first();

            // Jumlah yang dibayar harus sama dengan jumlah transaksi kita
            if ((int) round((float) ($payload['gross_amount'] ?? 0)) !== (int) $payment->gross_amount) {
                Log::warning('Notifikasi Midtrans diabaikan: jumlah tidak cocok', ['order_id' => $payload['order_id'] ?? null]);

                return false;
            }

            // Sudah lunas: abaikan notifikasi lain atau yang datang terlambat
            if ($payment->isSuccessful()) {
                return true;
            }

            $status = (string) ($payload['transaction_status'] ?? '');
            $fraud = $payload['fraud_status'] ?? null;

            $success = in_array($status, ['settlement', 'capture'], true)
                && (string) ($payload['status_code'] ?? '') === '200'
                && ($fraud === null || $fraud === 'accept');

            $payment->fill([
                'transaction_id' => $payload['transaction_id'] ?? $payment->transaction_id,
                'payment_type' => $payload['payment_type'] ?? $payment->payment_type,
                'transaction_status' => $status !== '' ? $status : $payment->transaction_status,
                'raw_payload' => $payload,
            ]);

            if (! $success) {
                $payment->save();

                return true;
            }

            $paidAt = rescue(
                fn() => Carbon::parse($payload['settlement_time'] ?? $payload['transaction_time'] ?? 'now', 'Asia/Jakarta'),
                now(),
                false
            );

            $payment->paid_at = $paidAt;
            $payment->save();

            if (! $order->is_paid) {
                $late = in_array($order->status, [Order::STATUS_EXPIRED, Order::STATUS_CANCELLED], true);

                $order->update([
                    'status' => Order::STATUS_PAID,
                    'paid_at' => $paidAt,
                ]);

                $order->logs()->create([
                    'status_text' => 'Pembayaran diterima',
                    'note' => 'Metode: ' . $payment->method_label
                        . ($late ? '. Dibayar setelah pesanan kedaluwarsa, admin perlu memeriksa stok.' : '.'),
                ]);
            }

            return true;
        });
    }

    /** Mengambil status transaksi terbaru dari Midtrans. Mengembalikan null jika belum ada transaksinya. */
    public function fetchStatus(string $midtransOrderId): ?array
    {
        try {
            $response = $this->http()->get($this->apiBaseUrl() . '/v2/' . rawurlencode($midtransOrderId) . '/status');
        } catch (ConnectionException $e) {
            return null;
        }

        $data = $response->json();

        // Midtrans menaruh kode hasil di body; 404 berarti transaksi belum dibuat pembeli
        if (! is_array($data) || ! in_array((string) ($data['status_code'] ?? ''), ['200', '201', '202', '407'], true)) {
            return null;
        }

        return $data;
    }

    /** Cadangan webhook: memeriksa status semua percobaan bayar yang belum selesai. */
    public function syncOrder(Order $order): void
    {
        $attempts = $order->payments()->whereNull('paid_at')->get()->reject(fn(Payment $p) => $p->isFinal());

        foreach ($attempts as $payment) {
            $data = $this->fetchStatus($payment->midtrans_order_id);

            if ($data && $this->validSignature($data)) {
                $this->applyVerified($data);
            }
        }
    }
}
