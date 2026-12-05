@php
    $rp = fn($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');
    $trackUrl = route('tracking.show', $order->tracking_token);
    $lookupUrl = route('tracking.index');
    $homeUrl = url('/');

    $orderedAt = $order->created_at?->locale('id')->translatedFormat('j F Y, H.i');
    $deadline = $order->expires_at?->locale('id')->translatedFormat('j F Y, H.i');
    [$minDays, $maxDays] = \App\Support\ShippingEstimate::days((string) $order->province);

    $whatsapp = preg_replace('/\D/', '', (string) config('store.whatsapp'));
    $waUrl = $whatsapp ? 'https://wa.me/' . $whatsapp : null;
    $instagram = ltrim((string) config('store.instagram'), '@');
    $igUrl = $instagram ? 'https://instagram.com/' . $instagram : null;

    $font = "-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif";
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <meta name="color-scheme" content="light only">
    <title>Pesanan {{ $order->order_number }} diterima</title>
</head>

<body style="margin:0;padding:0;background-color:#F3F4F1;">
    {{-- Teks pratinjau yang tampil di daftar inbox --}}
    <div style="display:none;max-height:0;overflow:hidden;opacity:0;color:#F3F4F1;font-size:1px;line-height:1px;">
        Pesanan {{ $order->order_number }} sudah kami terima. Selesaikan pembayaran sebelum {{ $deadline }} WIB.
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
        style="background-color:#F3F4F1;">
        <tr>
            <td align="center" style="padding:24px 12px;">

                <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0"
                    style="width:100%;max-width:600px;">

                    {{-- Header --}}
                    <tr>
                        <td align="center" style="padding:8px 0 20px;">
                            <a href="{{ $homeUrl }}"
                                style="text-decoration:none;font-family:{!! $font !!};font-size:28px;font-weight:700;letter-spacing:-0.5px;">
                                <span style="color:#187A44;">Aroma</span><span style="color:#F0A93E;">Loka</span>
                            </a>
                            <div
                                style="font-family:{!! $font !!};font-size:12px;color:#6B7280;letter-spacing:1.5px;text-transform:uppercase;padding-top:4px;">
                                Parfum Lokal Indonesia
                            </div>
                        </td>
                    </tr>

                    {{-- Kartu utama --}}
                    <tr>
                        <td
                            style="background-color:#FFFFFF;border-radius:16px;overflow:hidden;border:1px solid #E5E7EB;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">

                                {{-- Banner --}}
                                <tr>
                                    <td align="center" style="background-color:#187A44;padding:32px 24px;">
                                        <div
                                            style="font-family:{!! $font !!};font-size:13px;font-weight:600;color:#F0A93E;letter-spacing:1.5px;text-transform:uppercase;">
                                            Pesanan Diterima
                                        </div>
                                        <div
                                            style="font-family:{!! $font !!};font-size:24px;line-height:32px;font-weight:700;color:#FFFFFF;padding-top:8px;">
                                            Terima kasih, {{ $order->customer_name }}!
                                        </div>
                                        <div
                                            style="font-family:{!! $font !!};font-size:15px;line-height:22px;color:#D7F0E1;padding-top:8px;">
                                            Pesananmu sudah kami catat dan menunggu pembayaran.
                                        </div>
                                    </td>
                                </tr>

                                {{-- Nomor pesanan + tombol bayar --}}
                                <tr>
                                    <td style="padding:28px 28px 8px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                            border="0"
                                            style="background-color:#F9FAF7;border:1px solid #E5E7EB;border-radius:12px;">
                                            <tr>
                                                <td style="padding:16px 18px;font-family:{!! $font !!};">
                                                    <div
                                                        style="font-size:12px;color:#6B7280;text-transform:uppercase;letter-spacing:1px;">
                                                        Nomor Pesanan</div>
                                                    <div
                                                        style="font-size:20px;font-weight:700;color:#1F2937;padding-top:2px;white-space:nowrap;">
                                                        {{ $order->order_number }}</div>
                                                    @if ($orderedAt)
                                                        <div style="font-size:13px;color:#6B7280;padding-top:2px;">
                                                            Dibuat pada {{ $orderedAt }} WIB</div>
                                                    @endif
                                                    <div style="padding-top:12px;">
                                                        <span
                                                            style="display:inline-block;background-color:#FDF0D8;color:#A65505;font-size:12px;font-weight:700;padding:6px 12px;border-radius:999px;white-space:nowrap;">
                                                            Menunggu Pembayaran
                                                        </span>
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                @if ($deadline)
                                    <tr>
                                        <td
                                            style="padding:12px 28px 0;font-family:{!! $font !!};font-size:14px;line-height:22px;color:#374151;">
                                            Mohon selesaikan pembayaran sebelum
                                            <strong style="color:#A65505;">{{ $deadline }} WIB</strong>.
                                            Jika melewati batas waktu, pesanan akan dibatalkan otomatis dan stok
                                            dikembalikan.
                                        </td>
                                    </tr>
                                @endif

                                <tr>
                                    <td align="center" style="padding:22px 28px 8px;">
                                        <a href="{{ $trackUrl }}"
                                            style="display:inline-block;background-color:#22A65D;color:#FFFFFF;font-family:{!! $font !!};font-size:16px;font-weight:700;text-decoration:none;padding:14px 36px;border-radius:10px;">
                                            Bayar Sekarang
                                        </a>
                                        <div
                                            style="font-family:{!! $font !!};font-size:12px;color:#6B7280;padding-top:10px;">
                                            Tersedia transfer bank, e-wallet, dan QRIS.
                                        </div>
                                    </td>
                                </tr>

                                {{-- Ringkasan pesanan --}}
                                <tr>
                                    <td style="padding:24px 28px 0;">
                                        <div
                                            style="font-family:{!! $font !!};font-size:16px;font-weight:700;color:#1F2937;padding-bottom:10px;border-bottom:2px solid #22A65D;">
                                            Ringkasan Pesanan
                                        </div>
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                            border="0">
                                            @foreach ($order->items as $item)
                                                <tr>
                                                    <td valign="top"
                                                        style="padding:14px 0;border-bottom:1px solid #F0F1EE;font-family:{!! $font !!};">
                                                        <div style="font-size:15px;font-weight:600;color:#1F2937;">
                                                            {{ $item->product_name }}</div>
                                                        <div style="font-size:13px;color:#6B7280;padding-top:2px;">
                                                            Ukuran {{ $item->variant_label }} &middot;
                                                            {{ $item->quantity }} &times; {{ $rp($item->price) }}
                                                        </div>
                                                    </td>
                                                    <td valign="top" align="right"
                                                        style="padding:14px 0;border-bottom:1px solid #F0F1EE;font-family:{!! $font !!};font-size:15px;font-weight:600;color:#1F2937;white-space:nowrap;">
                                                        {{ $rp($item->subtotal) }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                            <tr>
                                                <td
                                                    style="padding:12px 0 4px;font-family:{!! $font !!};font-size:14px;color:#6B7280;">
                                                    Subtotal</td>
                                                <td align="right"
                                                    style="padding:12px 0 4px;font-family:{!! $font !!};font-size:14px;color:#374151;">
                                                    {{ $rp($order->subtotal) }}</td>
                                            </tr>
                                            <tr>
                                                <td
                                                    style="padding:4px 0;font-family:{!! $font !!};font-size:14px;color:#6B7280;">
                                                    Ongkos kirim ({{ $order->courier ?: 'kurir' }})</td>
                                                <td align="right"
                                                    style="padding:4px 0;font-family:{!! $font !!};font-size:14px;color:#374151;">
                                                    {{ $rp($order->shipping_cost) }}</td>
                                            </tr>
                                            <tr>
                                                <td
                                                    style="padding:12px 0 0;border-top:1px solid #E5E7EB;font-family:{!! $font !!};font-size:17px;font-weight:700;color:#1F2937;">
                                                    Total Pembayaran</td>
                                                <td align="right"
                                                    style="padding:12px 0 0;border-top:1px solid #E5E7EB;font-family:{!! $font !!};font-size:20px;font-weight:700;color:#187A44;">
                                                    {{ $rp($order->grand_total) }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                {{-- Pengiriman --}}
                                <tr>
                                    <td style="padding:28px 28px 0;">
                                        <div
                                            style="font-family:{!! $font !!};font-size:16px;font-weight:700;color:#1F2937;padding-bottom:10px;border-bottom:2px solid #22A65D;">
                                            Detail Pengiriman
                                        </div>
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                            border="0" style="padding-top:6px;">
                                            <tr>
                                                <td valign="top" width="50%"
                                                    style="padding:12px 12px 0 0;font-family:{!! $font !!};">
                                                    <div
                                                        style="font-size:12px;color:#6B7280;text-transform:uppercase;letter-spacing:1px;">
                                                        Penerima</div>
                                                    <div
                                                        style="font-size:14px;line-height:22px;color:#1F2937;padding-top:4px;">
                                                        <strong>{{ $order->customer_name }}</strong><br>
                                                        {{ $order->customer_phone }}<br>
                                                        {{ $order->customer_email }}
                                                    </div>
                                                </td>
                                                <td valign="top" width="50%"
                                                    style="padding:12px 0 0 12px;font-family:{!! $font !!};">
                                                    <div
                                                        style="font-size:12px;color:#6B7280;text-transform:uppercase;letter-spacing:1px;">
                                                        Alamat</div>
                                                    <div
                                                        style="font-size:14px;line-height:22px;color:#1F2937;padding-top:4px;">
                                                        {{ $order->shipping_address }}<br>
                                                        {{ $order->city }}, {{ $order->province }}@if ($order->postal_code)
                                                            {{ $order->postal_code }}
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2"
                                                    style="padding-top:16px;font-family:{!! $font !!};">
                                                    <table role="presentation" width="100%" cellpadding="0"
                                                        cellspacing="0" border="0"
                                                        style="background-color:#F9FAF7;border-radius:10px;">
                                                        <tr>
                                                            <td
                                                                style="padding:12px 16px;font-size:13px;line-height:20px;color:#374151;font-family:{!! $font !!};">
                                                                <strong>Kurir:</strong>
                                                                {{ $order->courier ?: 'Akan dikonfirmasi' }}<br>
                                                                <strong>Estimasi:</strong>
                                                                {{ $minDays }}&ndash;{{ $maxDays }} hari
                                                                setelah paket dikirim
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                {{-- Langkah selanjutnya --}}
                                <tr>
                                    <td style="padding:28px 28px 0;">
                                        <div
                                            style="font-family:{!! $font !!};font-size:16px;font-weight:700;color:#1F2937;padding-bottom:10px;border-bottom:2px solid #22A65D;">
                                            Apa Selanjutnya?
                                        </div>
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                            border="0">
                                            @foreach ([['1', 'Selesaikan pembayaran', 'Klik tombol Bayar Sekarang dan pilih metode yang kamu suka.'], ['2', 'Pesanan kami kemas', 'Setelah pembayaran terkonfirmasi, pesananmu langsung kami proses.'], ['3', 'Paket dikirim', 'Nomor resi akan muncul di halaman Lacak Pesanan setelah paket dikirim.']] as [$no, $title, $desc])
                                                <tr>
                                                    <td valign="top" width="36" style="padding:14px 0 0;">
                                                        <div
                                                            style="width:26px;height:26px;line-height:26px;border-radius:13px;background-color:#E6F5ED;color:#187A44;font-family:{!! $font !!};font-size:13px;font-weight:700;text-align:center;">
                                                            {{ $no }}</div>
                                                    </td>
                                                    <td valign="top"
                                                        style="padding:14px 0 0;font-family:{!! $font !!};">
                                                        <div style="font-size:14px;font-weight:600;color:#1F2937;">
                                                            {{ $title }}</div>
                                                        <div
                                                            style="font-size:13px;line-height:20px;color:#6B7280;padding-top:2px;">
                                                            {{ $desc }}</div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </table>
                                    </td>
                                </tr>

                                {{-- Simpan email --}}
                                <tr>
                                    <td
                                        style="padding:24px 28px 32px;font-family:{!! $font !!};font-size:13px;line-height:20px;color:#6B7280;">
                                        Simpan email ini. Tautan tombol di atas bisa dipakai untuk membayar dan memantau
                                        pesanan tanpa perlu akun.
                                        Kamu juga bisa melacak pesanan kapan saja lewat
                                        <a href="{{ $lookupUrl }}" style="color:#187A44;font-weight:600;">halaman
                                            Lacak Pesanan</a>
                                        dengan nomor pesanan dan email atau nomor HP.
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Bantuan --}}
                    <tr>
                        <td align="center" style="padding:24px 16px 4px;font-family:{!! $font !!};">
                            <div style="font-size:15px;font-weight:700;color:#1F2937;">Butuh bantuan?</div>
                            <div style="font-size:13px;line-height:20px;color:#6B7280;padding-top:4px;">
                                Tim kami siap membantu soal pesanan, pembayaran, atau pengiriman.
                            </div>
                            @if ($waUrl || $igUrl)
                                <div style="padding-top:12px;font-size:13px;">
                                    @if ($waUrl)
                                        <a href="{{ $waUrl }}"
                                            style="color:#187A44;font-weight:600;text-decoration:none;">WhatsApp</a>
                                    @endif
                                    @if ($waUrl && $igUrl)
                                        <span style="color:#9CA3AF;">&nbsp;&middot;&nbsp;</span>
                                    @endif
                                    @if ($igUrl)
                                        <a href="{{ $igUrl }}"
                                            style="color:#187A44;font-weight:600;text-decoration:none;">Instagram
                                            &#64;{{ $instagram }}</a>
                                    @endif
                                </div>
                            @endif
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td align="center"
                            style="padding:20px 16px 8px;font-family:{!! $font !!};font-size:12px;line-height:18px;color:#9CA3AF;">
                            Email ini dikirim otomatis karena kamu membuat pesanan di AromaLoka.<br>
                            Mohon tidak membalas email ini.<br>
                            &copy; {{ now()->year }} AromaLoka. Wangi lokal, ukuran pas untuk sehari-hari.
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>
</body>

</html>
