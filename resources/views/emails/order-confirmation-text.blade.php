@php
    $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');
    $deadline = $order->expires_at?->locale('id')->translatedFormat('j F Y, H.i');
    [$minDays, $maxDays] = \App\Support\ShippingEstimate::days((string) $order->province);
@endphp
AROMALOKA - Parfum Lokal Indonesia

Halo {{ $order->customer_name }},

Terima kasih sudah berbelanja di AromaLoka. Pesananmu sudah kami terima dan sedang menunggu pembayaran.

NOMOR PESANAN : {{ $order->order_number }}
STATUS        : Menunggu Pembayaran
@if ($deadline)
BAYAR SEBELUM : {{ $deadline }} WIB
@endif

BAYAR SEKARANG
{{ route('tracking.show', $order->tracking_token) }}

RINGKASAN PESANAN
@foreach ($order->items as $item)
- {{ $item->product_name }} ({{ $item->variant_label }}) x{{ $item->quantity }} = {{ $rp($item->subtotal) }}
@endforeach
Subtotal           : {{ $rp($order->subtotal) }}
Ongkos kirim       : {{ $rp($order->shipping_cost) }} ({{ $order->courier ?: 'kurir' }})
TOTAL PEMBAYARAN   : {{ $rp($order->grand_total) }}

DIKIRIM KE
{{ $order->customer_name }} ({{ $order->customer_phone }})
{{ $order->shipping_address }}, {{ $order->city }}, {{ $order->province }} {{ $order->postal_code }}
Estimasi tiba: {{ $minDays }}-{{ $maxDays }} hari setelah paket dikirim.

Simpan email ini. Tautan di atas bisa dipakai untuk membayar dan memantau pesanan tanpa akun.
Jika melewati batas waktu pembayaran, pesanan dibatalkan otomatis dan stok dikembalikan.

Email ini dikirim otomatis, mohon tidak membalas.
(c) {{ now()->year }} AromaLoka
