@extends('layouts.app')

@section('title', 'Katalog')

@section('content')
    @php
        $aromaNow = request('aroma');
        $sizeNow = (string) request('ukuran');
        $sortNow = request('urut', 'terlaris');
        $searchNow = trim((string) request('q'));
        $priceActive = $priceNow < $priceCeil;
        $hasFilter = filled($searchNow) || filled($aromaNow) || filled($sizeNow) || $priceActive;

        // [warna titik, warna cincin, warna teks saat dipilih]
        $aromaStyle = [
            'floral' => ['bg-pink-400', 'ring-pink-400', 'peer-checked:text-pink-600'],
            'woody' => ['bg-orange-500', 'ring-orange-500', 'peer-checked:text-orange-700'],
            'citrus' => ['bg-yellow-400', 'ring-yellow-400', 'peer-checked:text-yellow-700'],
            'musk_amber' => ['bg-purple-500', 'ring-purple-500', 'peer-checked:text-purple-700'],
        ];

        $pill =
            'block cursor-pointer rounded-full border border-gray-300 px-4 py-1.5 text-sm transition hover:border-accent peer-checked:border-accent peer-checked:bg-accent/15 peer-checked:font-semibold peer-focus-visible:ring-2 peer-focus-visible:ring-accent peer-focus-visible:ring-offset-2';
        $heading = 'text-xs font-bold uppercase tracking-wider text-ink';
    @endphp

    <div class="container-page py-8 sm:py-10 lg:py-12" x-data="{ filterOpen: false }">
        <div class="reveal flex flex-wrap items-end justify-between gap-x-4 gap-y-3">
            <div>
                <h1 class="text-xl font-bold sm:text-2xl">Hasil Pencarian</h1>
                <p class="mt-1 text-sm text-muted">
                    {{ $products->total() }} produk
                    @if (filled($searchNow))
                        untuk “{{ $searchNow }}” ·
                        <a href="{{ route('products.index', request()->except(['q', 'page'])) }}"
                            class="font-medium text-brand-dark hover:underline">Hapus pencarian</a>
                    @endif
                </p>
            </div>

            <div class="flex items-center gap-3">
                <button type="button" @click="filterOpen = !filterOpen" :aria-expanded="filterOpen"
                    class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold transition hover:border-brand-dark active:scale-95 lg:hidden">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round">
                        <path d="M4 7h9M17 7h3M4 17h3M11 17h9" />
                        <circle cx="15" cy="7" r="2" />
                        <circle cx="9" cy="17" r="2" />
                    </svg>
                    Filter
                </button>

                <label class="flex items-center gap-2 text-sm text-muted">
                    <span class="hidden sm:inline">Urutan:</span>
                    <select form="filter-form" name="urut" @change="$el.form.requestSubmit()" aria-label="Urutkan produk"
                        class="rounded-lg border border-gray-300 bg-white py-2 pl-3 pr-8 text-sm font-medium text-ink focus:border-brand-dark focus:outline-hidden focus:ring-1 focus:ring-brand-dark">
                        @foreach ($sorts as $key => $label)
                            <option value="{{ $key }}" @selected($sortNow === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-[14rem_1fr] lg:gap-10">
            {{-- Filter --}}
            <aside :class="filterOpen ? '' : 'hidden'" class="lg:block">
                <form id="filter-form" method="GET" action="{{ route('products.index') }}"
                    @change="if (window.matchMedia('(min-width: 1024px)').matches) $el.requestSubmit()"
                    class="space-y-7 rounded-xl border border-gray-200 bg-white p-4 lg:sticky lg:top-24 lg:rounded-none lg:border-0 lg:bg-transparent lg:p-0">
                    <input type="hidden" name="q" value="{{ $searchNow }}">

                    <fieldset>
                        <legend class="{{ $heading }}">Jenis aroma</legend>
                        <div class="mt-2">
                            <label
                                class="flex cursor-pointer items-center gap-2.5 py-1.5 text-sm text-muted transition-colors hover:text-ink">
                                <input type="radio" name="aroma" value="" class="peer sr-only"
                                    @checked(blank($aromaNow))>
                                <span
                                    class="h-2.5 w-2.5 shrink-0 rounded-full bg-gray-300 ring-offset-2 transition peer-checked:ring-2 peer-checked:ring-gray-400"></span>
                                <span
                                    class="peer-checked:font-semibold peer-checked:text-ink peer-focus-visible:underline">Semua
                                    aroma</span>
                            </label>
                            @foreach ($aromas as $key => $label)
                                @php [$dot, $ring, $text] = $aromaStyle[$key] ?? ['bg-gray-400', 'ring-gray-400', 'peer-checked:text-ink']; @endphp
                                <label
                                    class="flex cursor-pointer items-center gap-2.5 py-1.5 text-sm text-muted transition-colors hover:text-ink">
                                    <input type="radio" name="aroma" value="{{ $key }}" class="peer sr-only"
                                        @checked($aromaNow === $key)>
                                    <span
                                        class="h-2.5 w-2.5 shrink-0 rounded-full {{ $dot }} ring-offset-2 transition peer-checked:ring-2 peer-checked:{{ $ring }}"></span>
                                    <span
                                        class="peer-checked:font-semibold {{ $text }} peer-focus-visible:underline">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    <fieldset>
                        <legend class="{{ $heading }}">Ukuran botol</legend>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <label>
                                <input type="radio" name="ukuran" value="" class="peer sr-only"
                                    @checked(blank($sizeNow))>
                                <span class="{{ $pill }}">Semua</span>
                            </label>
                            @foreach ($sizes as $size)
                                <label>
                                    <input type="radio" name="ukuran" value="{{ $size }}" class="peer sr-only"
                                        @checked($sizeNow === (string) $size)>
                                    <span class="{{ $pill }}">{{ $size }} ml</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    <fieldset x-data="{ price: {{ $priceNow }}, rupiah(n) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(n) } }">
                        <legend class="{{ $heading }}">Rentang harga</legend>
                        <p class="mt-3 text-sm">
                            Maksimal <span class="font-semibold text-accent-dark" x-text="rupiah(price)"></span>
                        </p>
                        <input type="range" name="harga_maks" min="{{ $priceFloor }}" max="{{ $priceCeil }}"
                            step="5000" x-model.number="price" aria-label="Harga maksimal"
                            class="mt-2 h-2 w-full cursor-pointer accent-accent">
                        <div class="mt-1 flex justify-between text-xs text-muted">
                            <span>Rp {{ number_format($priceFloor / 1000, 0, ',', '.') }}rb</span>
                            <span>Rp {{ number_format($priceCeil / 1000, 0, ',', '.') }}rb</span>
                        </div>
                    </fieldset>

                    <div class="flex items-center gap-3">
                        <button type="submit"
                            class="flex-1 rounded-lg bg-brand-dark px-4 py-2.5 text-sm font-semibold text-white transition active:scale-95 lg:hidden">
                            Terapkan
                        </button>
                        @if ($hasFilter)
                            <a href="{{ route('products.index') }}"
                                class="text-sm font-medium text-brand-dark hover:underline">Reset filter</a>
                        @endif
                    </div>
                </form>
            </aside>

            {{-- Daftar produk --}}
            <div>
                @if ($products->count())
                    <div class="grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3 lg:grid-cols-2 lg:gap-6 xl:grid-cols-3">
                        @foreach ($products as $product)
                            <div class="reveal" style="transition-delay: {{ ($loop->index % 3) * 70 }}ms">
                                <x-product-card :product="$product" :size="$sizeNow ?: null" />
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-10">
                        {{ $products->links('vendor.pagination.aromaloka') }}
                    </div>
                @else
                    <div class="animate-fade-up rounded-xl border border-dashed border-gray-300 px-6 py-16 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.4" stroke-linecap="round">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-3.5-3.5" />
                        </svg>
                        <h2 class="mt-4 text-lg font-bold">Produk tidak ditemukan</h2>
                        <p class="mt-1 text-sm text-muted">Coba ubah kata kunci atau reset filter.</p>
                        <x-button :href="route('products.index')" class="mt-6">Lihat Semua Produk</x-button>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
