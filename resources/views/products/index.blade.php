@extends('layouts.app')

@section('title', 'Katalog')

@section('content')
    @php
        $aromaNow = request('aroma');
        $sizeNow = (string) request('ukuran');
        $sortNow = request('urut', 'terbaru');
        $hasFilter = filled(request('q')) || filled($aromaNow) || filled($sizeNow);
        $chip =
            'block cursor-pointer rounded-full border border-gray-300 px-3.5 py-1.5 text-sm transition hover:border-brand-dark peer-checked:border-brand-dark peer-checked:bg-brand-dark peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-brand-dark peer-focus-visible:ring-offset-2';
    @endphp

    <div class="container-page py-8 sm:py-10 lg:py-12" x-data="{ filterOpen: false }">
        <div class="reveal flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold sm:text-3xl">Katalog Produk</h1>
                <p class="mt-1 text-sm text-muted">{{ $products->total() }} produk ditemukan</p>
            </div>

            <button type="button" @click="filterOpen = !filterOpen" :aria-expanded="filterOpen"
                class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-semibold transition hover:border-brand-dark active:scale-95 lg:hidden">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round">
                    <path d="M4 7h9M17 7h3M4 17h3M11 17h9" />
                    <circle cx="15" cy="7" r="2" />
                    <circle cx="9" cy="17" r="2" />
                </svg>
                Filter &amp; Urutkan
            </button>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-[16rem_1fr] lg:gap-10">
            {{-- Filter --}}
            <aside :class="filterOpen ? '' : 'hidden'" class="lg:block">
                <form method="GET" action="{{ route('products.index') }}"
                    @change="if (window.matchMedia('(min-width: 1024px)').matches) $el.requestSubmit()"
                    class="space-y-6 rounded-xl border border-gray-200 bg-white p-4 lg:sticky lg:top-24">

                    <div>
                        <label for="q" class="text-sm font-semibold">Cari</label>
                        <input id="q" type="search" name="q" value="{{ request('q') }}"
                            placeholder="Nama aroma…"
                            class="mt-2 w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-brand-dark focus:outline-hidden focus:ring-1 focus:ring-brand-dark">
                    </div>

                    <fieldset>
                        <legend class="text-sm font-semibold">Kategori aroma</legend>
                        <div class="mt-2 flex flex-wrap gap-2">
                            <label>
                                <input type="radio" name="aroma" value="" class="peer sr-only"
                                    @checked(blank($aromaNow))>
                                <span class="{{ $chip }}">Semua</span>
                            </label>
                            @foreach ($aromas as $key => $label)
                                <label>
                                    <input type="radio" name="aroma" value="{{ $key }}" class="peer sr-only"
                                        @checked($aromaNow === $key)>
                                    <span class="{{ $chip }}">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    <fieldset>
                        <legend class="text-sm font-semibold">Ukuran</legend>
                        <div class="mt-2 flex flex-wrap gap-2">
                            <label>
                                <input type="radio" name="ukuran" value="" class="peer sr-only"
                                    @checked(blank($sizeNow))>
                                <span class="{{ $chip }}">Semua</span>
                            </label>
                            @foreach ($sizes as $size)
                                <label>
                                    <input type="radio" name="ukuran" value="{{ $size }}" class="peer sr-only"
                                        @checked($sizeNow === (string) $size)>
                                    <span class="{{ $chip }}">{{ $size }} ml</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    <div>
                        <label for="urut" class="text-sm font-semibold">Urutkan</label>
                        <select id="urut" name="urut"
                            class="mt-2 w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm focus:border-brand-dark focus:outline-hidden focus:ring-1 focus:ring-brand-dark">
                            @foreach ($sorts as $key => $label)
                                <option value="{{ $key }}" @selected($sortNow === $key)>{{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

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
                    <div class="grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3 lg:gap-6">
                        @foreach ($products as $product)
                            <div class="reveal" style="transition-delay: {{ ($loop->index % 3) * 70 }}ms">
                                <x-product-card :product="$product" />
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
