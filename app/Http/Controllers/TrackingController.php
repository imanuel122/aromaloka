<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Throwable;

class TrackingController extends Controller
{
    /** Form pelacakan: nomor pesanan + email atau nomor HP. */
    public function index()
    {
        return view('tracking.index');
    }

    public function lookup(Request $request)
    {
        $data = $request->validate([
            'order_number' => ['required', 'string', 'max:50'],
            'contact' => ['required', 'string', 'max:150'],
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute terlalu panjang.',
        ], [
            'order_number' => 'Nomor pesanan',
            'contact' => 'Email atau nomor HP',
        ]);

        $order = Order::where('order_number', Str::upper(trim($data['order_number'])))->first();

        // Pesan yang sama dipakai untuk "pesanan tidak ada" dan "data tidak cocok",
        // supaya orang tidak bisa menebak nomor pesanan yang valid.
        if (! $order || ! $this->contactMatches($order, trim($data['contact']))) {
            return back()
                ->withInput()
                ->withErrors(['order_number' => 'Nomor pesanan atau email/nomor HP tidak cocok. Periksa kembali isianmu.']);
        }

        return redirect()->route('tracking.show', $order->tracking_token);
    }

    public function show(Request $request, Order $order, MidtransService $midtrans)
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
            'logs' => fn($q) => $q->latest('id'),
        ]);

        return view('tracking.show', [
            'order' => $order,
            'snapJsUrl' => $midtrans->snapJsUrl(),
            'clientKey' => $midtrans->clientKey(),
            'autoPay' => $request->boolean('bayar') && $order->status === Order::STATUS_PENDING,
        ]);
    }

    private function contactMatches(Order $order, string $contact): bool
    {
        if (str_contains($contact, '@')) {
            return Str::lower($order->customer_email) === Str::lower($contact);
        }

        return $this->normalizePhone($order->customer_phone) === $this->normalizePhone($contact);
    }

    /** Menyamakan format nomor HP: +62812..., 62812..., dan 0812... dianggap sama. */
    private function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone);

        if (str_starts_with($digits, '62')) {
            $digits = '0' . substr($digits, 2);
        }

        return $digits;
    }
}
