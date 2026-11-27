@extends('layouts.app')

@section('title', $product->name)

@push('head')
    {{-- Memberi ruang di footer agar tidak tertutup bar tombol di HP/tablet --}}
    <style>
        @media (max-width: 1023px) {
            footer {
                padding-bottom: 5rem;
            }
        }
    </style>
@endpush

@section('content')
    <div class="container-page pb-10 pt-6 sm:pt-8 lg:pb-16" x-data="{
        variants: @js($variantData),
        selectedId: {{ $default->id }},
        qty: 1,
        get selected() { return this.variants.find(v => v.id === this.selectedId) },
        get max() { return Math.min(this.selected.stock, {{ \App\Support\Cart::MAX_QTY }}) },
        rupiah(n) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(n) },
        pick(id) { this.selectedId = id;
            this.qty = 1 },
        inc() { if (this.qty < this.max) this.qty++ },
        dec() { if (this.qty > 1) this.qty-- },
    }">

        <nav aria-label="Breadcrumb" class="text-sm text-muted">
            <ol class="flex flex-wrap items-center gap-1.5">
                <li><a href="{{ route('home') }}" class="transition-colors hover:text-brand-dark">Beranda</a></li>
                <li aria-hidden="true">/</li>
                <li><a href="{{ route('products.index') }}" class="transition-colors hover:text-brand-dark">Katalog</a></li>
                <li aria-hidden="true">/</li>
                <li class="font-medium text-ink">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="mt-6 grid gap-8 lg:grid-cols-2 lg:gap-14">
            {{-- Gambar --}}
            <div
                class="animate-fade-up flex aspect-square items-center justify-center overflow-hidden rounded-2xl bg-linear-to-br from-brand/25 to-brand/5">
                @if ($product->image)
                    <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}"
                        class="h-full w-full object-cover">
                @else
                    <svg class="animate-float h-28 w-28 text-brand-dark/40 sm:h-36 sm:w-36" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M9 3h6v3H9zM8 6h8l1 4v9a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2v-9z" />
                    </svg>
                @endif
            </div>

            {{-- Informasi --}}
            <div class="animate-fade-up" style="animation-delay: 120ms">
                <a href="{{ route('products.index', ['aroma' => $product->aroma_family]) }}"
                    class="inline-flex rounded-full bg-brand/10 px-3 py-1 text-xs font-semibold text-brand-dark transition hover:bg-brand/20">
                    {{ $product->aroma_label }}
                </a>

                <h1 class="mt-3 text-2xl font-bold sm:text-3xl lg:text-4xl">{{ $product->name }}</h1>

                <p class="mt-3 text-2xl font-bold text-brand-dark" x-text="rupiah(selected.price)"></p>

                @if ($product->description)
                    <p class="mt-4 text-sm leading-relaxed text-muted sm:text-base">{{ $product->description }}</p>
                @endif

                <div class="mt-6">
                    <p class="text-sm font-semibold">Pilih ukuran</p>
                    <div class="mt-2 flex flex-wrap gap-2">
                        @foreach ($variants as $variant)
                            <button type="button" @click="pick({{ $variant->id }})" @disabled($variant->stock < 1)
                                :class="selectedId === {{ $variant->id }} ? 'border-brand-dark bg-brand-dark text-white' :
                                    'border-gray-300 hover:border-brand-dark'"
                                class="rounded-lg border px-4 py-2.5 text-sm font-semibold transition active:scale-95 disabled:cursor-not-allowed disabled:opacity-40 disabled:line-through">
                                {{ $variant->label }}
                            </button>
                        @endforeach
                    </div>

                    <p class="mt-3 text-sm font-medium"
                        :class="selected.stock === 0 ? 'text-red-600' : (selected.stock <= 5 ? 'text-earth' : 'text-brand-dark')"
                        x-text="selected.stock === 0 ? 'Stok habis' : (selected.stock <= 5 ? 'Sisa ' + selected.stock + ' botol' : 'Stok tersedia')">
                    </p>
                </div>

                {{-- Bar aksi: menempel di bawah layar pada HP dan tablet --}}
                <form method="POST" action="{{ route('cart.store') }}"
                    class="fixed inset-x-0 bottom-0 z-30 flex items-center gap-3 border-t border-gray-100 bg-white/95 p-3 backdrop-blur-sm lg:static lg:mt-6 lg:border-0 lg:bg-transparent lg:p-0 lg:backdrop-blur-none">
                    @csrf
                    <input type="hidden" name="variant_id" :value="selectedId">
                    <input type="hidden" name="quantity" :value="qty">

                    <div class="flex items-center rounded-lg border border-gray-300 bg-white">
                        <button type="button" @click="dec()" :disabled="qty <= 1" aria-label="Kurangi jumlah"
                            class="flex h-11 w-11 items-center justify-center text-lg transition hover:text-brand-dark active:scale-90 disabled:opacity-30">−</button>
                        <span class="w-8 text-center text-sm font-semibold" x-text="qty"></span>
                        <button type="button" @click="inc()" :disabled="qty >= max" aria-label="Tambah jumlah"
                            class="flex h-11 w-11 items-center justify-center text-lg transition hover:text-brand-dark active:scale-90 disabled:opacity-30">+</button>
                    </div>

                    <button type="submit" :disabled="selected.stock === 0"
                        class="flex-1 rounded-lg bg-accent px-5 py-3 text-sm font-semibold text-ink transition duration-200 hover:-translate-y-0.5 hover:shadow-md active:translate-y-0 active:scale-95 disabled:cursor-not-allowed disabled:bg-gray-200 disabled:text-gray-500 disabled:hover:translate-y-0 disabled:hover:shadow-none lg:flex-none lg:px-10">
                        <span x-text="selected.stock === 0 ? 'Stok Habis' : 'Tambah ke Keranjang'"></span>
                    </button>
                </form>

                <ul class="mt-8 space-y-2 border-t border-gray-100 pt-6 text-sm text-muted">
                    <li class="flex items-center gap-2">
                        <svg class="h-4 w-4 shrink-0 text-brand-dark" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m5 12 5 5 9-10" />
                        </svg>
                        Dikirim ke seluruh Indonesia dengan tarif per provinsi
                    </li>
                    <li class="flex items-center gap-2">
                        <svg class="h-4 w-4 shrink-0 text-brand-dark" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m5 12 5 5 9-10" />
                        </svg>
                        Bayar lewat QRIS, virtual account, atau e-wallet
                    </li>
                </ul>
            </div>
        </div>

        {{-- Produk serupa --}}
        @if ($related->isNotEmpty())
            <section class="mt-14 border-t border-gray-100 pt-10 lg:mt-20">
                <h2 class="reveal text-lg font-bold sm:text-xl">Mungkin kamu suka</h2>
                <div class="mt-6 grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3 lg:gap-6">
                    @foreach ($related as $item)
                        <div class="reveal" style="transition-delay: {{ $loop->index * 70 }}ms">
                            <x-product-card :product="$item" />
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
