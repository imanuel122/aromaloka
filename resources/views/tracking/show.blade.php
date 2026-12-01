@extends('layouts.app')

@section('title', 'Lacak ' . $order->order_number)

@section('content')
    @php
        use App\Models\Order;
        use App\Models\ShippingLog;

        $closed = in_array($order->status, [Order::STATUS_EXPIRED, Order::STATUS_CANCELLED], true);
        $pending = $order->status === Order::STATUS_PENDING;
        $payable = $pending && (!$order->expires_at || $order->expires_at->isFuture());
        $payment = $order->payments->first();
        $logs = $order->logs; // terbaru di atas

        $fmt = fn($date) => $date ? $date->locale('id')->translatedFormat('j M Y, H.i') . ' WIB' : null;
        $logTime = fn(string $text) => $logs->where('status_text', $text)->sortBy('id')->first()?->created_at;
        $updates = $logs->where('status_text', ShippingLog::TEXT_UPDATE);

        // Data kurir untuk nama, tautan pelacakan, dan petunjuk
        $courierInfo = $order->courier ? config('store.couriers.' . $order->courier) : null;
        $courierName = $courierInfo['name'] ?? $order->courier;
        $trackUrl = $courierInfo['url'] ?? null;
        $phone4 = substr(preg_replace('/\D+/', '', (string) $order->customer_phone), -4);
        $courierHint = !empty($courierInfo['hint']) ? str_replace('{phone4}', $phone4, $courierInfo['hint']) : null;

        // Indeks tahap terakhir yang sudah selesai
        $last = match ($order->status) {
            Order::STATUS_PAID, Order::STATUS_PROCESSING => 1,
            Order::STATUS_SHIPPED => 2,
            Order::STATUS_COMPLETED => 4,
            default => 0,
        };

        $stages = [
            ['label' => 'Pesanan Dibuat', 'time' => $order->created_at, 'now' => 'Pesananmu sudah kami terima'],
            ['label' => 'Pembayaran Dikonfirmasi', 'time' => $order->paid_at, 'now' => 'Menunggu pembayaran'],
            [
                'label' => 'Sedang Dikemas',
                'time' => $logTime(ShippingLog::TEXT_PROCESSING),
                'now' =>
                    $order->status === Order::STATUS_PROCESSING
                        ? 'Pesananmu sedang dikemas'
                        : 'Pesananmu akan segera dikemas',
            ],
            ['label' => 'Dalam Pengiriman', 'time' => $order->shipped_at, 'now' => 'Paket dalam perjalanan'],
            ['label' => 'Pesanan Diterima', 'time' => $logTime(ShippingLog::TEXT_DELIVERED), 'now' => ''],
        ];

        // Badge: amber untuk yang sedang berjalan, hijau untuk lunas/selesai, abu-abu untuk tidak aktif
        $badge = match ($order->status) {
            Order::STATUS_PAID, Order::STATUS_COMPLETED => 'bg-brand/15 text-brand-dark',
            Order::STATUS_EXPIRED, Order::STATUS_CANCELLED => 'bg-gray-200 text-gray-700',
            default => 'bg-accent/20 text-earth',
        };

        $whatsapp = config('store.whatsapp');
        $card = 'rounded-xl border border-gray-200 bg-white p-5 shadow-sm';
    @endphp

    <div class="container-page py-8 sm:py-10 lg:py-12">
        <div class="mx-auto max-w-4xl">
            <h1 class="animate-fade-up text-2xl font-bold sm:text-3xl">Lacak Pesanan</h1>
            <p class="animate-fade-up mt-1 text-sm text-muted" style="animation-delay: 100ms">
                Masukkan nomor pesanan dan email atau nomor HP untuk melihat posisi paketmu.
            </p>

            <div class="animate-fade-up mt-5" style="animation-delay: 150ms">
                @include('tracking._form', ['prefill' => $order->order_number])
            </div>

            {{-- Pesanan belum dibayar: bayar langsung dari halaman ini --}}
            @if ($payable)
                <div class="animate-fade-up mt-5 rounded-xl border border-accent/40 bg-accent/15 p-4"
                    style="animation-delay: 200ms">
                    <p class="text-sm font-medium">
                        Pesanan ini menunggu pembayaran{!! $order->expires_at ? ' sampai <strong>' . e($fmt($order->expires_at)) . '</strong>' : '' !!}.
                    </p>

                    @include('partials.pay', [
                        'order' => $order,
                        'payment' => $payment,
                        'pageUrl' => route('tracking.show', $order->tracking_token),
                        'autoPay' => $autoPay,
                        'snapJsUrl' => $snapJsUrl,
                        'clientKey' => $clientKey,
                    ])
                </div>
            @elseif ($pending)
                <div class="animate-fade-up mt-5 rounded-xl bg-gray-100 p-4 text-sm text-gray-700"
                    style="animation-delay: 200ms">
                    Batas waktu pembayaran pesanan ini sudah lewat dan pesanan akan segera dibatalkan.
                </div>
            @endif

            <div class="mt-5 grid gap-4 lg:grid-cols-[1.15fr_1fr]">
                {{-- Status pesanan --}}
                <div class="animate-fade-up {{ $card }}" style="animation-delay: 250ms">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-bold">Status Pesanan</h2>
                            <p class="text-xs text-muted">{{ $order->order_number }} · dipesan
                                {{ $fmt($order->created_at) }}</p>
                        </div>
                        <span
                            class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold {{ $badge }}">{{ $order->tracking_label }}</span>
                    </div>

                    @if ($order->estimated_arrival)
                        <p class="mt-3 text-sm text-muted">
                            Estimasi tiba: <strong class="text-ink">{{ $order->estimated_arrival }}</strong>
                            <span class="text-xs">(perkiraan)</span>
                        </p>
                    @endif

                    @if ($closed)
                        <div class="mt-5 rounded-lg bg-gray-100 p-4 text-center">
                            <p class="font-bold text-gray-700">{{ $order->tracking_label }}</p>
                            <p class="mt-1 text-sm text-gray-600">Pesanan ini sudah tidak aktif dan stok telah dikembalikan.
                            </p>
                        </div>
                    @else
                        <ol class="mt-5">
                            @foreach ($stages as $i => $stage)
                                @php
                                    $done = $i <= $last;
                                    $current = !$done && $i === $last + 1;
                                @endphp
                                <li class="flex gap-4 {{ $loop->last ? '' : 'pb-6' }}">
                                    <span class="flex flex-col items-center">
                                        <span
                                            class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full
                                            {{ $done ? 'bg-brand-dark text-white' : ($current ? 'bg-accent ring-4 ring-accent/30' : 'bg-gray-200') }}">
                                            @if ($done)
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor" stroke-width="3.2" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="m5 12 5 5 9-10" />
                                                </svg>
                                            @elseif ($current)
                                                <span class="h-2 w-2 animate-pulse rounded-full bg-ink/70"></span>
                                            @endif
                                        </span>
                                        @unless ($loop->last)
                                            <span
                                                class="mt-1 w-0.5 flex-1 {{ $i < $last ? 'bg-brand-dark' : 'bg-gray-200' }}"></span>
                                        @endunless
                                    </span>

                                    <div class="min-w-0 flex-1">
                                        <p
                                            class="text-sm font-semibold {{ $done || $current ? 'text-ink' : 'text-gray-500' }}">
                                            {{ $stage['label'] }}</p>

                                        @if ($done)
                                            @if ($fmt($stage['time']))
                                                <p class="text-xs text-muted">{{ $fmt($stage['time']) }}</p>
                                            @endif
                                        @elseif ($current)
                                            <p class="text-xs text-earth">
                                                @if ($fmt($stage['time']))
                                                    {{ $fmt($stage['time']) }} ·
                                                @endif{{ $stage['now'] }}
                                            </p>
                                        @else
                                            <p class="text-xs text-gray-500">Menunggu</p>
                                        @endif

                                        {{-- Kurir dan nomor resi, di bawah tahap Dalam Pengiriman --}}
                                        @if ($i === 3 && ($done || $current) && $order->tracking_number)
                                            <div x-data="{ copied: false }"
                                                class="mt-3 rounded-lg border border-gray-200 bg-gray-50 p-3">
                                                <div class="flex items-center justify-between gap-3">
                                                    <div class="min-w-0">
                                                        <p class="text-xs text-muted">{{ $courierName }} Reguler · Nomor
                                                            resi</p>
                                                        <p class="break-all text-sm font-bold">
                                                            {{ $order->tracking_number }}</p>
                                                    </div>
                                                    <button type="button"
                                                        @click="navigator.clipboard.writeText(@js($order->tracking_number)).then(() => { copied = true; setTimeout(() => copied = false, 2000) })"
                                                        class="shrink-0 rounded-md border border-gray-300 bg-white px-2.5 py-1 text-xs font-medium transition hover:border-brand-dark active:scale-95">
                                                        <span x-text="copied ? 'Tersalin ✓' : 'Salin'"></span>
                                                    </button>
                                                </div>

                                                @if ($trackUrl)
                                                    <a href="{{ $trackUrl }}" target="_blank" rel="noopener noreferrer"
                                                        class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-brand-dark hover:underline">
                                                        Cek di situs {{ $courierName }}
                                                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M7 17 17 7M8 7h9v9" />
                                                        </svg>
                                                    </a>
                                                @endif

                                                @if ($courierHint)
                                                    <p class="mt-1 text-xs text-muted">{{ $courierHint }}</p>
                                                @endif
                                            </div>
                                        @endif

                                        {{-- Update dari penjual, di bawah tahap Dalam Pengiriman --}}
                                        @if ($i === 3 && ($done || $current) && $updates->isNotEmpty())
                                            <ul class="mt-3 space-y-1.5 border-l-2 border-accent/50 pl-3">
                                                @foreach ($updates as $update)
                                                    <li class="text-xs">
                                                        <span class="text-muted">{{ $fmt($update->created_at) }} ·</span>
                                                        <span class="font-medium text-ink">{{ $update->note }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </div>

                {{-- Kolom kanan --}}
                <div class="space-y-4">
                    <div x-data="{ copied: false }" class="animate-fade-up {{ $card }}"
                        style="animation-delay: 300ms">
                        <h2 class="text-base font-bold text-brand-dark">Detail Pengiriman</h2>

                        <dl class="mt-3 space-y-2.5 text-sm">
                            <div class="flex items-start justify-between gap-4">
                                <dt class="shrink-0 text-muted">Kurir</dt>
                                <dd class="text-right font-medium">{{ $order->courier ? $courierName . ' Reguler' : '-' }}
                                </dd>
                            </div>

                            <div class="flex items-start justify-between gap-4">
                                <dt class="shrink-0 text-muted">No. Resi</dt>
                                <dd class="flex items-center gap-2 text-right font-medium">
                                    @if ($order->tracking_number)
                                        <span class="break-all">{{ $order->tracking_number }}</span>
                                        <button type="button"
                                            @click="navigator.clipboard.writeText(@js($order->tracking_number)).then(() => { copied = true; setTimeout(() => copied = false, 2000) })"
                                            class="shrink-0 rounded-md border border-gray-300 px-2 py-0.5 text-xs font-medium transition hover:border-brand-dark active:scale-95">
                                            <span x-text="copied ? 'Tersalin ✓' : 'Salin'"></span>
                                        </button>
                                    @else
                                        <span class="font-normal text-muted">Belum tersedia</span>
                                    @endif
                                </dd>
                            </div>

                            <div class="flex items-start justify-between gap-4">
                                <dt class="shrink-0 text-muted">Alamat</dt>
                                <dd class="max-w-[65%] text-right font-medium">
                                    {{ $order->shipping_address }}, {{ $order->city }}, {{ $order->province }}
                                    {{ $order->postal_code }}
                                </dd>
                            </div>
                        </dl>

                        @if ($order->tracking_number && $trackUrl)
                            <a href="{{ $trackUrl }}" target="_blank" rel="noopener noreferrer"
                                class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-brand-dark hover:underline">
                                Cek resi di situs {{ $courierName }}
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M7 17 17 7M8 7h9v9" />
                                </svg>
                            </a>
                        @endif
                    </div>

                    <div class="animate-fade-up {{ $card }}" style="animation-delay: 350ms">
                        <h2 class="text-base font-bold text-brand-dark">Ringkasan Pesanan</h2>

                        <ul class="mt-3 space-y-2 text-sm">
                            @foreach ($order->items as $item)
                                <li class="flex items-start justify-between gap-4">
                                    <span class="min-w-0 text-muted">{{ $item->product_name }}
                                        ({{ str_replace(' ', '', $item->variant_label) }}) x{{ $item->quantity }}</span>
                                    <span class="shrink-0 font-medium">Rp
                                        {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                </li>
                            @endforeach
                            <li class="flex items-start justify-between gap-4">
                                <span class="text-muted">Ongkos Kirim</span>
                                <span class="shrink-0 font-medium">Rp
                                    {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                            </li>
                            @if ($payment && filled($payment->payment_type))
                                <li class="flex items-start justify-between gap-4">
                                    <span class="text-muted">Metode Pembayaran</span>
                                    <span class="shrink-0 font-medium">{{ $payment->method_label }}</span>
                                </li>
                            @endif
                        </ul>

                        <div class="mt-4 flex items-center justify-between gap-3 border-t border-gray-200 pt-4">
                            <span class="font-bold text-brand-dark">Total</span>
                            <span class="text-lg font-bold text-accent-dark">Rp
                                {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                        </div>

                        @if ($whatsapp)
                            <x-button variant="outline" target="_blank" rel="noopener" :href="'https://wa.me/' . $whatsapp . '?text=' . rawurlencode('Halo AromaLoka, saya ingin menanyakan pesanan ' . $order->order_number . '.')"
                                class="mt-5 w-full">
                                Hubungi Penjual
                            </x-button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
