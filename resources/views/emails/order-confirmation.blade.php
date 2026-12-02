<x-mail::message>
    # Halo, {{ $order->customer_name }}!

    Terima kasih sudah berbelanja di AromaLoka. Pesananmu sudah kami terima dan sedang menunggu pembayaran.

    **Nomor pesanan:** {{ $order->order_number }}
    @if ($order->expires_at)
        **Bayar sebelum:** {{ $order->expires_at->locale('id')->translatedFormat('j F Y, H.i') }} WIB
    @endif

    <x-mail::table>
        | Produk | Jumlah | Subtotal |
        | :----- | :----: | -------: |
        @foreach ($order->items as $item)
            | {{ $item->product_name }} ({{ $item->variant_label }}) | {{ $item->quantity }} | Rp
            {{ number_format($item->subtotal, 0, ',', '.') }} |
        @endforeach
        | Ongkos kirim ({{ $order->courier ?: 'kurir' }}) | | Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}
        |
        | **Total** | | **Rp {{ number_format($order->grand_total, 0, ',', '.') }}** |
    </x-mail::table>

    **Dikirim ke:** {{ $order->customer_name }}, {{ $order->shipping_address }}, {{ $order->city }},
    {{ $order->province }} {{ $order->postal_code }}

    <x-mail::button :url="route('tracking.show', $order->tracking_token)" color="success">
        Lacak atau Bayar Pesanan
    </x-mail::button>

    Simpan email ini. Dengan tautan di atas kamu bisa membayar dan memantau pesananmu tanpa perlu akun.

    Salam,<br>
    AromaLoka
</x-mail::message>
