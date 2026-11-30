<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Throwable;

class OrderController extends Controller
{
    public function success(Request $request, Order $order, MidtransService $midtrans)
    {
        // Cadangan webhook: untuk pesanan yang sudah pernah dicoba dibayar, cek status terbaru ke Midtrans
        if ($order->status === Order::STATUS_PENDING && $order->payments()->exists()) {
            try {
                $midtrans->syncOrder($order);
                $order->refresh();
            } catch (Throwable $e) {
                report($e);
            }
        }

        $order->load([
            'items',
            'payments' => fn($q) => $q->latest('id'),
        ]);

        return view('orders.success', [
            'order' => $order,
            'payment' => $order->payments->first(),
            'snapJsUrl' => $midtrans->snapJsUrl(),
            'clientKey' => $midtrans->clientKey(),
            'autoPay' => $request->boolean('bayar') && $order->status === Order::STATUS_PENDING,
        ]);
    }
}
