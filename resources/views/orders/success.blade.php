@extends('layouts.app')

@section('title', 'Pesanan Berhasil')

@section('content')
    <div class="container-page py-8 sm:py-10 lg:py-12">
        <div class="mx-auto max-w-2xl">
            <div class="text-center">
                <span
                    class="animate-pop mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-brand/15 text-brand-dark">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="m5 12 5 5 9-10" />
                    </svg>
                </span>
                <h1 class="animate-fade-up mt-4 text-2xl font-bold sm:text-3xl" style="animation-delay: 100ms">Pesanan
                    berhasil dibuat</h1>
                <p class="animate-fade-up mt-2 text-muted" style="animation-delay: 200ms">
                    Terima kasih, {{ $order->customer_name }}. Simpan nomor pesananmu untuk melacak pesanan.
                </p>
            </div>

            {{-- Nomor pesanan --}}
            <div x-data="{ copied: false }" class="animate-fade-up mt-6 rounded-xl border border-gray-200 bg-white p-5"
                style="animation-delay: 300ms">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-muted">Nomor pesanan</p>
                        <p class="mt-1 text-xl font-bold tracking-wide">{{ $order->order_number }}</p>
                    </div>

                    <button type="button"
                        @click="navigator.clipboard.writeText(@js($order->order_number)).then(() => { copied = true; setTimeout(() => copied = false, 2000) })"
                        class="rounded-lg border border-gray-300 px-3.5 py-2 text-sm font-medium transition hover:border-brand-dark active:scale-95">
                        <span x-text="copied ? 'Tersalin ✓' : 'Salin'"></span>
                    </button>
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <span
                        class="rounded-full px-3 py-1 text-xs font-semibold {{ $order->status_badge }}">{{ $order->status_label }}</span>
                </div>

                @if ($order->status === \App\Models\Order::STATUS_PENDING && $order->expires_at)
                    <p class="mt-3 text-sm text-muted">
                        Selesaikan pembayaran sebelum
                        <strong class="text-ink">{{ $order->expires_at->locale('id')->translatedFormat('d F Y, H:i') }}
                            WIB</strong>.
                        Setelah batas waktu itu, pesanan kedaluwarsa dan stok dikembalikan.
                    </p>
                @endif

                {{-- Tombol "Bayar Sekarang" (Midtrans) ditambahkan di Hari 4 --}}
            </div>

            {{-- Rincian pesanan --}}
            <div class="animate-fade-up mt-4 rounded-xl border border-gray-200 bg-white p-5" style="animation-delay: 400ms">
                <h2 class="text-lg font-bold">Rincian Pesanan</h2>

                <ul class="mt-3 divide-y divide-gray-100">
                    @foreach ($order->items as $item)
                        <li class="flex items-center justify-between gap-3 py-3 text-sm">
                            <div class="min-w-0">
                                <p class="truncate font-semibold">{{ $item->product_name }}</p>
                                <p class="text-xs text-muted">{{ $item->variant_label }} × {{ $item->quantity }}</p>
                            </div>
                            <p class="shrink-0 font-semibold text-accent-dark">Rp
                                {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                        </li>
                    @endforeach
                </ul>

                <dl class="mt-2 space-y-2 border-t border-gray-100 pt-4 text-sm">
                    <div class="flex justify-between gap-3">
                        <dt class="text-muted">Subtotal</dt>
                        <dd>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-muted">Ongkos kirim</dt>
                        <dd>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</dd>
                    </div>
                </dl>

                <div class="mt-4 flex items-center justify-between gap-3 border-t border-gray-300 pt-4">
                    <span class="text-lg font-bold text-brand-dark">Total</span>
                    <span class="text-lg font-bold text-accent-dark">Rp
                        {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                </div>
            </div>

            {{-- Pengiriman --}}
            <div class="animate-fade-up mt-4 rounded-xl border border-gray-200 bg-white p-5" style="animation-delay: 500ms">
                <h2 class="text-lg font-bold">Dikirim ke</h2>
                <p class="mt-2 text-sm font-semibold">{{ $order->customer_name }} · {{ $order->customer_phone }}</p>
                <p class="mt-1 text-sm text-muted">
                    {{ $order->shipping_address }}, {{ $order->city }}, {{ $order->province }}
                    {{ $order->postal_code }}
                </p>
                @if ($order->notes)
                    <p class="mt-3 text-sm"><span class="font-semibold">Catatan:</span> <span
                            class="text-muted">{{ $order->notes }}</span></p>
                @endif
            </div>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-center">
                <x-button variant="brand" :href="url('/lacak/' . $order->tracking_token)">Lacak Pesanan</x-button>
                <x-button variant="outline" :href="route('home')">Kembali ke Beranda</x-button>
            </div>
        </div>
    </div>
@endsection
