@extends('layouts.admin')

@section('title', 'Pesanan')

@section('content')
    @php
        $fmt = fn($date) => $date->locale('id')->translatedFormat('j M Y, H.i');
    @endphp

    <div class="animate-fade-up">
        {{-- Pencarian --}}
        <form method="GET" action="{{ route('admin.orders.index') }}" class="flex gap-2">
            @if ($tab !== 'semua')
                <input type="hidden" name="status" value="{{ $tab }}">
            @endif
            <label for="q" class="sr-only">Cari pesanan</label>
            <input id="q" type="search" name="q" value="{{ $search }}"
                placeholder="Cari nomor pesanan, nama, email, atau nomor HP"
                class="min-w-0 flex-1 rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm focus:border-brand-dark focus:outline-hidden focus:ring-1 focus:ring-brand-dark">
            <button type="submit"
                class="rounded-lg bg-brand-dark px-5 py-2.5 text-sm font-semibold text-white transition active:scale-95">Cari</button>
        </form>

        {{-- Tab status --}}
        <div class="-mx-4 mt-4 overflow-x-auto px-4 sm:mx-0 sm:px-0">
            <div class="flex w-max gap-2 sm:w-auto sm:flex-wrap">
                @foreach ($tabs as $key => $item)
                    <a href="{{ route('admin.orders.index', array_filter(['status' => $key === 'semua' ? null : $key, 'q' => $search])) }}"
                        class="inline-flex items-center gap-2 rounded-full border px-4 py-1.5 text-sm transition
                              {{ $tab === $key ? 'border-brand-dark bg-brand-dark font-semibold text-white' : 'border-gray-300 bg-white hover:border-brand-dark' }}">
                        {{ $item['label'] }}
                        <span
                            class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $tab === $key ? 'bg-white/20' : 'bg-gray-100 text-gray-600' }}">{{ $item['count'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="mt-5">
        @if ($orders->count())
            {{-- Tabel (tablet ke atas) --}}
            <div class="hidden overflow-hidden rounded-xl border border-gray-200 bg-white md:block">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-600">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Pesanan</th>
                            <th class="px-4 py-3 font-semibold">Pembeli</th>
                            <th class="px-4 py-3 font-semibold">Total</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 font-semibold">Tanggal</th>
                            <th class="px-4 py-3"><span class="sr-only">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($orders as $order)
                            <tr class="transition hover:bg-gray-50">
                                <td class="px-4 py-3 font-semibold">{{ $order->order_number }}</td>
                                <td class="px-4 py-3">
                                    <p class="font-medium">{{ $order->customer_name }}</p>
                                    <p class="text-xs text-muted">{{ $order->city }}, {{ $order->province }}</p>
                                </td>
                                <td class="px-4 py-3 font-semibold text-accent-dark">Rp
                                    {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    <span
                                        class="rounded-full px-3 py-1 text-xs font-semibold {{ $order->status_badge }}">{{ $order->status_label }}</span>
                                </td>
                                <td class="px-4 py-3 text-xs text-muted">{{ $fmt($order->created_at) }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                        class="font-semibold text-brand-dark hover:underline">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Kartu (HP) --}}
            <div class="space-y-3 md:hidden">
                @foreach ($orders as $order)
                    <a href="{{ route('admin.orders.show', $order) }}"
                        class="block rounded-xl border border-gray-200 bg-white p-4 transition active:scale-98">
                        <div class="flex items-start justify-between gap-3">
                            <p class="text-sm font-bold">{{ $order->order_number }}</p>
                            <span
                                class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold {{ $order->status_badge }}">{{ $order->status_label }}</span>
                        </div>
                        <p class="mt-2 text-sm font-medium">{{ $order->customer_name }}</p>
                        <p class="text-xs text-muted">{{ $order->city }}, {{ $order->province }}</p>
                        <div class="mt-3 flex items-center justify-between gap-3">
                            <span class="text-xs text-muted">{{ $fmt($order->created_at) }}</span>
                            <span class="text-sm font-bold text-accent-dark">Rp
                                {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $orders->links('vendor.pagination.aromaloka') }}
            </div>
        @else
            <div class="rounded-xl border border-dashed border-gray-300 bg-white px-6 py-14 text-center">
                <h2 class="text-lg font-bold">Tidak ada pesanan</h2>
                <p class="mt-1 text-sm text-muted">
                    @if (filled($search))
                        Tidak ada pesanan yang cocok dengan “{{ $search }}”.
                    @else
                        Belum ada pesanan pada kategori ini.
                    @endif
                </p>
            </div>
        @endif
    </div>
@endsection
