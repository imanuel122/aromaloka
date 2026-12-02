@extends('layouts.admin')

@section('title', 'Produk')

@section('content')
    @php
        $statuses = ['semua' => 'Semua', 'aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'];

        // Ringkasan tiap produk: ukuran, rentang harga, dan stok
        $info = function ($product) {
            $active = $product->variants->where('is_active', true);
            $stock = (int) $product->variants->sum('stock');
            $rp = fn($n) => 'Rp ' . number_format($n, 0, ',', '.');

            if ($active->isEmpty()) {
                $price = '-';
            } elseif ($active->min('price') === $active->max('price')) {
                $price = $rp($active->min('price'));
            } else {
                $price = $rp($active->min('price')) . ' – ' . $rp($active->max('price'));
            }

            [$stockLabel, $stockClass] = match (true) {
                $product->variants->isEmpty() => ['Tanpa varian', 'bg-gray-100 text-gray-600'],
                $stock < 1 => ['Habis', 'bg-red-100 text-red-700'],
                $stock <= 15 => ['Menipis · ' . $stock, 'bg-accent/20 text-earth'],
                default => [$stock . ' botol', 'bg-brand/15 text-brand-dark'],
            };

            return [
                'sizes' => $product->variants->isEmpty()
                    ? 'Belum ada varian'
                    : $product->variants->sortBy('size_ml')->pluck('size_ml')->implode(' · ') . ' ml',
                'price' => $price,
                'stockLabel' => $stockLabel,
                'stockClass' => $stockClass,
            ];
        };
    @endphp

    <div class="animate-fade-up">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('admin.products.index') }}" class="flex min-w-0 flex-1 gap-2 sm:max-w-md">
                @if ($status !== 'semua')
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <label for="q" class="sr-only">Cari produk</label>
                <input id="q" type="search" name="q" value="{{ $search }}"
                    placeholder="Cari nama produk"
                    class="min-w-0 flex-1 rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm focus:border-brand-dark focus:outline-hidden focus:ring-1 focus:ring-brand-dark">
                <button type="submit"
                    class="rounded-lg bg-brand-dark px-5 py-2.5 text-sm font-semibold text-white transition active:scale-95">Cari</button>
            </form>

            <a href="{{ route('admin.products.create') }}"
                class="rounded-lg bg-accent px-4 py-2.5 text-sm font-semibold text-ink transition hover:brightness-95 active:scale-95">
                + Tambah Produk
            </a>
        </div>

        <div class="mt-4 flex flex-wrap gap-2">
            @foreach ($statuses as $key => $label)
                <a href="{{ route('admin.products.index', array_filter(['status' => $key === 'semua' ? null : $key, 'q' => $search])) }}"
                    class="rounded-full border px-4 py-1.5 text-sm transition
                          {{ $status === $key ? 'border-brand-dark bg-brand-dark font-semibold text-white' : 'border-gray-300 bg-white hover:border-brand-dark' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="mt-5">
        @if ($products->count())
            {{-- Tabel (tablet ke atas) --}}
            <div class="hidden overflow-hidden rounded-xl border border-gray-200 bg-white md:block">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-600">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Produk</th>
                            <th class="px-4 py-3 font-semibold">Varian</th>
                            <th class="px-4 py-3 font-semibold">Harga</th>
                            <th class="px-4 py-3 font-semibold">Stok</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3"><span class="sr-only">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($products as $product)
                            @php $i = $info($product); @endphp
                            <tr class="transition hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <span
                                            class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-linear-to-br from-brand/25 to-brand/5">
                                            @if ($product->image_url)
                                                <img src="{{ $product->image_url }}" alt=""
                                                    class="h-full w-full object-cover">
                                            @else
                                                <svg class="h-6 w-6 text-brand-dark/40" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor" stroke-width="1.4" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M9 3h6v3H9zM8 6h8l1 4v9a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2v-9z" />
                                                </svg>
                                            @endif
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate font-semibold">{{ $product->name }}</p>
                                            <p class="text-xs text-muted">{{ $product->aroma_label }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-muted">{{ $i['sizes'] }}</td>
                                <td class="px-4 py-3 font-semibold text-accent-dark">{{ $i['price'] }}</td>
                                <td class="px-4 py-3"><span
                                        class="rounded-full px-3 py-1 text-xs font-semibold {{ $i['stockClass'] }}">{{ $i['stockLabel'] }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span
                                        class="rounded-full px-3 py-1 text-xs font-semibold {{ $product->is_active ? 'bg-brand/15 text-brand-dark' : 'bg-gray-200 text-gray-700' }}">
                                        {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.products.edit', $product) }}"
                                        class="font-semibold text-brand-dark hover:underline">Ubah</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Kartu (HP) --}}
            <div class="space-y-3 md:hidden">
                @foreach ($products as $product)
                    @php $i = $info($product); @endphp
                    <a href="{{ route('admin.products.edit', $product) }}"
                        class="block rounded-xl border border-gray-200 bg-white p-4 transition active:scale-98">
                        <div class="flex items-center gap-3">
                            <span
                                class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-linear-to-br from-brand/25 to-brand/5">
                                @if ($product->image_url)
                                    <img src="{{ $product->image_url }}" alt="" class="h-full w-full object-cover">
                                @else
                                    <svg class="h-7 w-7 text-brand-dark/40" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="1.4" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M9 3h6v3H9zM8 6h8l1 4v9a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2v-9z" />
                                    </svg>
                                @endif
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-bold">{{ $product->name }}</p>
                                <p class="text-xs text-muted">{{ $product->aroma_label }} · {{ $i['sizes'] }}</p>
                                <p class="mt-0.5 text-sm font-semibold text-accent-dark">{{ $i['price'] }}</p>
                            </div>
                        </div>
                        <div class="mt-3 flex items-center gap-2">
                            <span
                                class="rounded-full px-3 py-1 text-xs font-semibold {{ $i['stockClass'] }}">{{ $i['stockLabel'] }}</span>
                            <span
                                class="rounded-full px-3 py-1 text-xs font-semibold {{ $product->is_active ? 'bg-brand/15 text-brand-dark' : 'bg-gray-200 text-gray-700' }}">
                                {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $products->links('vendor.pagination.aromaloka') }}
            </div>
        @else
            <div class="rounded-xl border border-dashed border-gray-300 bg-white px-6 py-14 text-center">
                <h2 class="text-lg font-bold">Belum ada produk</h2>
                <p class="mt-1 text-sm text-muted">
                    {{ filled($search) ? 'Tidak ada produk yang cocok dengan “' . $search . '”.' : 'Tambahkan produk pertamamu.' }}
                </p>
            </div>
        @endif
    </div>
@endsection
