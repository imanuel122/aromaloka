@extends('layouts.app')

@section('title', 'Lacak ' . $order->order_number)

@push('head')
    <style>
        /* Garis kemajuan terisi pelan saat bagian ini muncul */
        .track-bar {
            width: 0;
            transition: width 1s ease-out 0.4s;
        }

        .is-visible .track-bar {
            width: var(--w);
        }
    </style>
@endpush

@section('content')
    @php
        use App\Models\Order;

        $closed = in_array($order->status, [Order::STATUS_EXPIRED, Order::STATUS_CANCELLED], true);
        $pending = $order->status === Order::STATUS_PENDING;
        $payable = $pending && (!$order->expires_at || $order->expires_at->isFuture());
        $payment = $order->payments->first();

        $steps = ['Pesanan Dibuat', 'Dibayar', 'Diproses', 'Dikirim', 'Selesai'];

        // Indeks langkah terakhir yang sudah selesai
        $last = match ($order->status) {
            Order::STATUS_PAID => 1,
            Order::STATUS_PROCESSING => 2,
            Order::STATUS_SHIPPED => 3,
            Order::STATUS_COMPLETED => 4,
            default => 0,
        };

        $stepDates = [0 => $order->created_at, 1 => $order->paid_at, 3 => $order->shipped_at];
        $fmt = fn($date) => $date ? $date->locale('id')->translatedFormat('d M Y, H:i') . ' WIB' : null;
        $short = fn($date) => $date ? $date->locale('id')->translatedFormat('d M') : null;
    @endphp

    <div class="container-page py-8 sm:py-10 lg:py-12">
        <div class="mx-auto max-w-2xl">
            <div class="animate-fade-up flex flex-wrap items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-muted">Lacak Pesanan</p>
                    <h1 class="mt-1 text-xl font-bold sm:text-2xl">{{ $order->order_number }}</h1>
                    <p class="mt-1 text-sm text-muted">Dipesan {{ $fmt($order->created_at) }}</p>
                </div>
                <span
                    class="rounded-full px-3 py-1 text-xs font-semibold {{ $order->status_badge }}">{{ $order->status_label }}</span>
            </div>

            {{-- Pesanan belum dibayar --}}
            @if ($payable)
                <div class="animate-fade-up mt-5 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-accent/40 bg-accent/15 p-4"
                    style="animation-delay: 100ms">
                    <p class="text-sm">
                        Pesanan ini menunggu pembayaran
                        @if ($order->expires_at)
                            sampai <strong>{{ $fmt($order->expires_at) }}</strong>.
                        @endif
                    </p>
                    <x-button :href="route('orders.success', ['order' => $order->tracking_token, 'bayar' => 1])">Lanjutkan Pembayaran</x-button>
                </div>
            @endif

            {{-- Stepper atau banner tidak aktif --}}
            @if ($closed)
                <div class="animate-fade-up mt-5 rounded-xl bg-gray-100 p-5 text-center" style="animation-delay: 100ms">
                    <p class="font-bold text-gray-700">
                        {{ $order->status === Order::STATUS_EXPIRED ? 'Pesanan Kedaluwarsa' : 'Pesanan Dibatalkan' }}</p>
                    <p class="mt-1 text-sm text-gray-600">Pesanan ini sudah tidak aktif dan stok telah dikembalikan.</p>
                </div>
            @else
                <div class="reveal mt-6 rounded-xl border border-gray-200 bg-white p-4 sm:p-6">
                    <div class="relative">
                        <div class="absolute left-[10%] right-[10%] top-4 h-0.5 bg-gray-200"></div>
                        <div class="absolute left-[10%] top-4 h-0.5 bg-brand-dark"
                            style="width: {{ $last * 20 }}%; max-width: 80%">
                            <div class="track-bar h-full bg-brand-dark" style="--w: 100%"></div>
                        </div>

                        <ol class="relative grid grid-cols-5">
                            @foreach ($steps as $i => $label)
                                @php
                                    $done = $i <= $last;
                                    $active = !$done && $i === $last + 1;
                                @endphp
                                <li class="flex flex-col items-center text-center">
                                    <span
                                        class="flex h-8 w-8 items-center justify-center rounded-full text-xs font-bold
                                        {{ $done ? 'bg-brand-dark text-white' : ($active ? 'animate-pulse bg-accent text-ink ring-4 ring-accent/30' : 'border-2 border-gray-300 bg-white text-gray-400') }}">
                                        @if ($done)
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="m5 12 5 5 9-10" />
                                            </svg>
                                        @else
                                            {{ $i + 1 }}
                                        @endif
                                    </span>
                                    <span
                                        class="mt-2 text-[11px] leading-tight sm:text-xs {{ $done || $active ? 'font-semibold text-ink' : 'text-gray-500' }}">{{ $label }}</span>
                                    @if ($done && ($stepDates[$i] ?? null))
                                        <span class="mt-0.5 text-[10px] text-gray-500">{{ $short($stepDates[$i]) }}</span>
                                    @endif
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </div>
            @endif

            {{-- Pengiriman --}}
            <div x-data="{ copied: false }" class="reveal mt-4 rounded-xl border border-gray-200 bg-white p-5">
                <h2 class="text-lg font-bold">Pengiriman</h2>

                <dl class="mt-3 space-y-3 text-sm">
                    <div class="flex items-start justify-between gap-4">
                        <dt class="shrink-0 text-muted">Kurir</dt>
                        <dd class="text-right font-medium">{{ $order->courier ? $order->courier . ' Reguler' : '-' }}</dd>
                    </div>

                    <div class="flex items-start justify-between gap-4">
                        <dt class="shrink-0 text-muted">No. Resi</dt>
                        <dd class="flex items-center gap-2 text-right font-medium">
                            @if ($order->tracking_number)
                                <span>{{ $order->tracking_number }}</span>
                                <button type="button"
                                    @click="navigator.clipboard.writeText(@js($order->tracking_number)).then(() => { copied = true; setTimeout(() => copied = false, 2000) })"
                                    class="rounded-md border border-gray-300 px-2 py-0.5 text-xs font-medium transition hover:border-brand-dark active:scale-95">
                                    <span x-text="copied ? 'Tersalin ✓' : 'Salin'"></span>
                                </button>
                            @else
                                <span class="font-normal text-muted">Belum tersedia. Nomor resi muncul setelah pesanan
                                    dikirim.</span>
                            @endif
                        </dd>
                    </div>

                    <div class="flex items-start justify-between gap-4">
                        <dt class="shrink-0 text-muted">Penerima</dt>
                        <dd class="max-w-[65%] text-right font-medium">{{ $order->customer_name }}</dd>
                    </div>

                    <div class="flex items-start justify-between gap-4">
                        <dt class="shrink-0 text-muted">Alamat</dt>
                        <dd class="max-w-[65%] text-right font-medium">
                            {{ $order->shipping_address }}, {{ $order->city }}, {{ $order->province }}
                            {{ $order->postal_code }}
                        </dd>
                    </div>
                </dl>
            </div>

            {{-- Riwayat --}}
            <div class="reveal mt-4 rounded-xl border border-gray-200 bg-white p-5">
                <h2 class="text-lg font-bold">Riwayat Pesanan</h2>

                @if ($order->logs->isEmpty())
                    <p class="mt-3 text-sm text-muted">Belum ada riwayat.</p>
                @else
                    <ol class="mt-4">
                        @foreach ($order->logs as $log)
                            <li class="flex gap-3 pb-5 last:pb-0">
                                <span class="flex flex-col items-center">
                                    <span
                                        class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full {{ $loop->first ? 'bg-accent-dark ring-4 ring-accent/30' : 'bg-gray-300' }}"></span>
                                    @unless ($loop->last)
                                        <span class="mt-1 w-px flex-1 bg-gray-200"></span>
                                    @endunless
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-semibold">{{ $log->status_text }}</p>
                                    @if ($log->note)
                                        <p class="text-sm text-muted">{{ $log->note }}</p>
                                    @endif
                                    <p class="mt-0.5 text-xs text-gray-500">{{ $fmt($log->created_at) }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </div>

            {{-- Rincian --}}
            <div class="reveal mt-4 rounded-xl border border-gray-200 bg-white p-5">
                <h2 class="text-lg font-bold">Rincian Pesanan</h2>

                <ul class="mt-3 space-y-2 text-sm">
                    @foreach ($order->items as $item)
                        <li class="flex items-start justify-between gap-4">
                            <span class="min-w-0 text-muted">{{ $item->product_name }}
                                ({{ str_replace(' ', '', $item->variant_label) }}) x{{ $item->quantity }}</span>
                            <span class="shrink-0 font-medium">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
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

                <div class="mt-4 flex items-center justify-between gap-3 border-t border-gray-300 pt-4">
                    <span class="font-bold">{{ $order->is_paid ? 'Total Dibayar' : 'Total Pembayaran' }}</span>
                    <span class="text-lg font-bold text-accent-dark">Rp
                        {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-3">
                <x-button variant="outline" :href="route('tracking.index')" class="w-full">Lacak Pesanan Lain</x-button>
                <x-button variant="brand" :href="route('products.index')" class="w-full">Lanjut Belanja</x-button>
            </div>
        </div>
    </div>
@endsection
