@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    @php
        $rp = fn($n) => 'Rp ' . number_format($n, 0, ',', '.');
        $fmt = fn($date) => $date->locale('id')->translatedFormat('j M, H.i');
        $card = 'rounded-xl border border-gray-200 bg-white p-5';

        $cards = [
            [
                'label' => 'Perlu Diproses',
                'value' => $stats['to_process'],
                'note' => 'pesanan sudah dibayar',
                'href' => route('admin.orders.index', ['status' => 'paid']),
                'highlight' => $stats['to_process'] > 0,
            ],
            [
                'label' => 'Menunggu Pembayaran',
                'value' => $stats['pending'],
                'note' => 'belum dibayar pembeli',
                'href' => route('admin.orders.index', ['status' => 'pending']),
                'highlight' => false,
            ],
            [
                'label' => 'Pendapatan Hari Ini',
                'value' => $rp($stats['revenue_today']),
                'note' => $stats['orders_today'] . ' pesanan dibuat hari ini',
                'href' => null,
                'highlight' => false,
            ],
            [
                'label' => 'Pendapatan Bulan Ini',
                'value' => $rp($stats['revenue_month']),
                'note' => $stats['orders_month'] . ' pesanan dibayar',
                'href' => null,
                'highlight' => false,
            ],
        ];
    @endphp

    <div class="mx-auto max-w-6xl space-y-5">
        <div class="animate-fade-up">
            <h2 class="text-xl font-bold sm:text-2xl">Halo, {{ auth()->user()->name }}</h2>
            <p class="text-sm text-muted">{{ now()->locale('id')->translatedFormat('l, j F Y') }}</p>
        </div>

        {{-- Kartu ringkasan --}}
        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach ($cards as $c)
                @php $tag = $c['href'] ? 'a' : 'div'; @endphp
                <{{ $tag }} @if ($c['href']) href="{{ $c['href'] }}" @endif
                    class="animate-fade-up block rounded-xl border p-4 sm:p-5 {{ $c['highlight'] ? 'border-accent bg-accent/15' : 'border-gray-200 bg-white' }} {{ $c['href'] ? 'transition hover:-translate-y-0.5 hover:shadow-md' : '' }}"
                    style="animation-delay: {{ $loop->index * 70 }}ms">
                    <p class="text-xs font-semibold uppercase tracking-wider text-muted">{{ $c['label'] }}</p>
                    <p class="mt-2 text-xl font-bold sm:text-2xl {{ is_int($c['value']) ? '' : 'text-accent-dark' }}">
                        {{ $c['value'] }}</p>
                    <p class="mt-1 text-xs text-muted">{{ $c['note'] }}</p>
                    </{{ $tag }}>
            @endforeach
        </div>

        <div class="grid gap-4 lg:grid-cols-3">
            {{-- Grafik 7 hari --}}
            <div class="{{ $card }} lg:col-span-2">
                <h3 class="text-base font-bold">Pendapatan 7 Hari Terakhir</h3>
                <p class="text-xs text-muted">Dihitung dari pesanan yang sudah dibayar, dalam ribuan rupiah (rb).</p>

                <div class="mt-4 flex h-44 items-end gap-2">
                    @foreach ($chart as $day)
                        <div class="flex h-full flex-1 flex-col items-center gap-1"
                            title="{{ $day['full'] }}: {{ $rp($day['total']) }}">
                            <span
                                class="text-[10px] font-medium text-muted">{{ $day['total'] > 0 ? number_format($day['total'] / 1000, 0, ',', '.') . 'rb' : '' }}</span>
                            <div class="flex w-full flex-1 items-end">
                                <div class="w-full rounded-t-md {{ $loop->last ? 'bg-accent' : 'bg-brand-dark' }}"
                                    style="height: {{ $day['total'] > 0 ? max(4, round(($day['total'] / $chartMax) * 100)) : 2 }}%">
                                </div>
                            </div>
                            <span
                                class="text-[11px] {{ $loop->last ? 'font-bold text-ink' : 'text-muted' }}">{{ $day['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Stok menipis --}}
            <div class="{{ $card }}">
                <h3 class="text-base font-bold">Stok Menipis</h3>
                <p class="text-xs text-muted">Varian aktif dengan stok {{ $lowStockLimit }} botol atau kurang.</p>

                @if ($lowStock->isEmpty())
                    <p class="mt-4 rounded-lg bg-brand/10 px-3 py-3 text-sm text-brand-dark">Semua stok aman.</p>
                @else
                    <ul class="mt-3 divide-y divide-gray-100">
                        @foreach ($lowStock as $variant)
                            <li class="flex items-center justify-between gap-3 py-2.5">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold">{{ $variant->product->name }}</p>
                                    <p class="text-xs text-muted">{{ $variant->label }}</p>
                                </div>
                                <div class="flex shrink-0 items-center gap-3">
                                    <span
                                        class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $variant->stock < 1 ? 'bg-red-100 text-red-700' : 'bg-accent/20 text-earth' }}">
                                        {{ $variant->stock < 1 ? 'Habis' : $variant->stock . ' botol' }}
                                    </span>
                                    <a href="{{ route('admin.products.edit', $variant->product_id) }}"
                                        class="text-xs font-semibold text-brand-dark hover:underline">Ubah</a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <div class="grid gap-4 lg:grid-cols-3">
            {{-- Produk terlaris --}}
            <div class="{{ $card }}">
                <h3 class="text-base font-bold">Produk Terlaris</h3>
                <p class="text-xs text-muted">Dari pesanan yang sudah dibayar.</p>

                @if ($topProducts->isEmpty())
                    <p class="mt-4 text-sm text-muted">Belum ada penjualan.</p>
                @else
                    <ol class="mt-3 divide-y divide-gray-100">
                        @foreach ($topProducts as $product)
                            <li class="flex items-center gap-3 py-2.5">
                                <span
                                    class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-xs font-bold {{ $loop->first ? 'bg-accent text-ink' : 'bg-gray-100 text-gray-600' }}">{{ $loop->iteration }}</span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold">{{ $product->name }}</p>
                                    <p class="text-xs text-muted">{{ $product->sold }} botol terjual</p>
                                </div>
                                <p class="shrink-0 text-sm font-semibold text-accent-dark">{{ $rp($product->revenue) }}</p>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </div>

            {{-- Pesanan terbaru --}}
            <div class="{{ $card }} lg:col-span-2">
                <div class="flex items-center justify-between gap-3">
                    <h3 class="text-base font-bold">Pesanan Terbaru</h3>
                    <a href="{{ route('admin.orders.index') }}"
                        class="text-sm font-semibold text-brand-dark hover:underline">Lihat semua</a>
                </div>

                @if ($latestOrders->isEmpty())
                    <p class="mt-4 text-sm text-muted">Belum ada pesanan.</p>
                @else
                    <ul class="mt-3 divide-y divide-gray-100">
                        @foreach ($latestOrders as $order)
                            <li>
                                <a href="{{ route('admin.orders.show', $order) }}"
                                    class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1 rounded-lg px-1 py-2.5 transition hover:bg-gray-50">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold">{{ $order->order_number }}</p>
                                        <p class="truncate text-xs text-muted">{{ $order->customer_name }} ·
                                            {{ $fmt($order->created_at) }}</p>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span
                                            class="text-sm font-semibold text-accent-dark">{{ $rp($order->grand_total) }}</span>
                                        <span
                                            class="rounded-full px-3 py-1 text-xs font-semibold {{ $order->status_badge }}">{{ $order->status_label }}</span>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
@endsection
