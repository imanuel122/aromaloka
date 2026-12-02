<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\MidtransService;
use App\Services\OrderService;
use Illuminate\Console\Command;
use RuntimeException;
use Throwable;

class ExpireOrders extends Command
{
    protected $signature = 'orders:expire';

    protected $description = 'Mengubah pesanan yang melewati batas waktu pembayaran menjadi kedaluwarsa dan mengembalikan stoknya';

    public function handle(OrderService $orders, MidtransService $midtrans): int
    {
        $expired = 0;

        Order::where('status', Order::STATUS_PENDING)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->orderBy('id')
            ->each(function (Order $order) use ($orders, $midtrans, &$expired) {
                // Cek dulu: mungkin pembeli sudah membayar tetapi webhook belum masuk
                try {
                    if ($order->payments()->exists()) {
                        $midtrans->syncOrder($order);
                        $order->refresh();
                    }
                } catch (Throwable $e) {
                    report($e);
                }

                if ($order->status !== Order::STATUS_PENDING) {
                    return;
                }

                try {
                    $orders->expire($order);
                    $expired++;
                } catch (RuntimeException $e) {
                    // Status berubah di sela pemeriksaan (misalnya baru saja dibayar): lewati
                }
            });

        $this->info("{$expired} pesanan dikedaluwarsakan.");

        return self::SUCCESS;
    }
}
