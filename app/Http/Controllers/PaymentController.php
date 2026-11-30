<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class PaymentController extends Controller
{
    public function __construct(private MidtransService $midtrans) {}

    /** Membuat (atau memakai ulang) transaksi Snap dan mengembalikan token untuk popup. */
    public function token(Order $order)
    {
        if ($order->status !== Order::STATUS_PENDING) {
            return response()->json(['message' => 'Pesanan ini tidak sedang menunggu pembayaran.'], 409);
        }

        if ($order->expires_at && $order->expires_at->isPast()) {
            return response()->json(['message' => 'Batas waktu pembayaran pesanan ini sudah lewat.'], 409);
        }

        try {
            $payment = $this->midtrans->payableAttempt($order);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['token' => $payment->snap_token]);
    }

    /** Meminta server memeriksa status terbaru ke Midtrans (dipanggil setelah popup selesai). */
    public function sync(Order $order)
    {
        $this->midtrans->syncOrder($order);
        $order->refresh();

        return response()->json([
            'status' => $order->status,
            'label' => $order->status_label,
        ]);
    }

    /** Menerima notifikasi (webhook) dari Midtrans. */
    public function webhook(Request $request)
    {
        $payload = $request->json()->all() ?: $request->all();

        if (! $this->midtrans->validSignature($payload)) {
            Log::warning('Notifikasi Midtrans ditolak: tanda tangan tidak valid', [
                'order_id' => $payload['order_id'] ?? null,
            ]);

            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $this->midtrans->applyVerified($payload);

        return response()->json(['message' => 'OK']);
    }
}
