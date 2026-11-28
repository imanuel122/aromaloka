@extends('layouts.app')

@section('title', $product->name)

@push('head')
    <style>
        /* Memberi ruang di footer agar tidak tertutup bar tombol di HP/tablet */
        @media (max-width: 1023px) {
            footer {
                padding-bottom: 5rem;
            }
        }

        /* Bar daya tahan terisi pelan saat kartu muncul */
        .note-bar {
            width: 0;
            transition: width 1.1s ease-out 0.5s;
        }

        .is-visible .note-bar {
            width: var(--w);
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
        pick(id) {
            const v = this.variants.find(v => v.id === id);
            if (!v || v.stock < 1) return;
            this.selectedId = id;
            this.qty = 1;
        },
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
            <div class="animate-fade-up">
                <div
                    class="flex aspect-square items-center justify-center overflow-hidden rounded-2xl border border-gray-200 bg-linear-to-br from-brand/25 to-brand/5">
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
                <p class="mt-3 text-xs text-muted">Botol kaca premium dengan segel keamanan &amp; kemasan dus siap kirim.
                </p>
            </div>

            {{-- Informasi --}}
            <div class="animate-fade-up" style="animation-delay: 120ms">
                <a href="{{ route('products.index', ['aroma' => $product->aroma_family]) }}"
                    class="inline-flex rounded-full bg-accent/20 px-3 py-1 text-xs font-semibold text-earth transition hover:bg-accent/30">
                    {{ $product->aroma_label }} · Wewangian lokal
                </a>

                <h1 class="mt-3 text-2xl font-bold text-brand-dark sm:text-3xl lg:text-4xl">{{ $product->name }}</h1>

                <p class="mt-3 text-2xl font-bold text-accent-dark" x-text="rupiah(selected.price)"></p>

                @if ($product->description)
                    <p class="mt-4 text-base leading-relaxed text-muted">{{ $product->description }}</p>
                @endif

                <div class="mt-6">
                    <p class="text-sm font-semibold">Pilih ukuran</p>
                    <div class="mt-2 flex flex-wrap gap-2">
                        @foreach ($variants as $variant)
                            <button type="button" @click="pick({{ $variant->id }})" @disabled($variant->stock < 1)
                                @if ($variant->stock < 1) title="Stok ukuran {{ $variant->label }} habis" @endif
                                :class="selectedId === {{ $variant->id }} ? 'border-accent bg-accent/15 font-semibold' :
                                    'border-gray-300 hover:border-accent'"
                                class="inline-flex items-center gap-1.5 rounded-full border px-5 py-2 text-sm transition active:scale-95 disabled:cursor-not-allowed disabled:border-gray-200 disabled:bg-gray-100 disabled:text-gray-400 disabled:hover:border-gray-200">
                                {{ $variant->label }}
                                @if ($variant->stock < 1)
                                    <span class="text-[10px] font-bold uppercase tracking-wide">Habis</span>
                                @endif
                            </button>
                        @endforeach
                    </div>

                    {{-- Stok sesuai ukuran yang dipilih --}}
                    <div class="mt-3 text-sm font-medium"
                        :class="selected.stock === 0 ? 'text-red-600' : (selected.stock <= 5 ? 'text-accent-dark' :
                            'text-brand-dark')">
                        <p class="flex items-center gap-2">
                            <span class="h-2 w-2 shrink-0 rounded-full bg-current"></span>
                            <span
                                x-text="selected.stock === 0
                                ? 'Stok ukuran ' + selected.size + ' ml habis'
                                : (selected.stock <= 5
                                    ? 'Sisa ' + selected.stock + ' botol ukuran ' + selected.size + ' ml, segera habis'
                                    : 'Stok ukuran ' + selected.size + ' ml: ' + selected.stock + ' botol')"></span>
                        </p>
                        <p x-show="selected.stock > max" x-cloak class="mt-1 pl-4 text-xs font-normal text-muted"
                            x-text="'Maksimal ' + max + ' botol per pembelian'"></p>
                    </div>
                </div>

                {{-- Bar aksi: menempel di bawah layar pada HP dan tablet --}}
                <form method="POST" action="{{ route('cart.store') }}"
                    class="fixed inset-x-0 bottom-0 z-30 flex items-center gap-3 border-t border-gray-100 bg-white/95 p-3 backdrop-blur-sm lg:static lg:mt-6 lg:flex-col lg:items-stretch lg:gap-4 lg:border-0 lg:bg-transparent lg:p-0 lg:backdrop-blur-none">
                    @csrf
                    <input type="hidden" name="variant_id" :value="selectedId">
                    <input type="hidden" name="quantity" :value="qty">

                    <div class="flex items-center gap-3">
                        <span class="hidden text-sm font-semibold lg:inline">Jumlah</span>
                        <div class="flex items-center rounded-full border border-gray-300 bg-white">
                            <button type="button" @click="dec()" :disabled="qty <= 1" aria-label="Kurangi jumlah"
                                class="flex h-10 w-10 items-center justify-center text-lg transition hover:text-brand-dark active:scale-90 disabled:opacity-30">−</button>
                            <span class="w-8 text-center text-sm font-semibold" x-text="qty"></span>
                            <button type="button" @click="inc()" :disabled="qty >= max" aria-label="Tambah jumlah"
                                class="flex h-10 w-10 items-center justify-center text-lg transition hover:text-brand-dark active:scale-90 disabled:opacity-30">+</button>
                        </div>
                    </div>

                    <button type="submit" :disabled="selected.stock === 0"
                        class="flex-1 rounded-lg bg-brand-dark px-5 py-3 text-sm font-semibold text-white transition duration-200 hover:-translate-y-0.5 hover:shadow-md active:translate-y-0 active:scale-95 disabled:cursor-not-allowed disabled:bg-gray-200 disabled:text-gray-500 disabled:hover:translate-y-0 disabled:hover:shadow-none lg:flex-none">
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

        {{-- Deskripsi Aroma --}}
        @if (count($noteGroups))
            <section class="mt-12 lg:mt-16">
                <h2 class="reveal text-lg font-bold sm:text-xl">Deskripsi Aroma</h2>
                <p class="reveal mt-1 max-w-2xl text-sm text-muted">
                    Setiap parfum terbuka dalam tiga tahap. Inilah perjalanan aroma {{ $product->name }} dari semprotan
                    pertama sampai jejak terakhir.
                </p>

                <div class="mt-5 grid gap-3 lg:grid-cols-3 lg:gap-4">
                    @foreach ($noteGroups as $group)
                        <div class="reveal h-full" style="transition-delay: {{ $loop->index * 100 }}ms">
                            <article
                                class="flex h-full flex-col rounded-2xl bg-sand p-5 transition duration-300 hover:-translate-y-0.5 hover:shadow-md">
                                <header class="flex items-center gap-3">
                                    <span
                                        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-accent-dark text-xs font-bold text-white">{{ $loop->iteration }}</span>
                                    <div>
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-accent-dark">
                                            {{ $group['label'] }}</p>
                                        <h3 class="text-base font-bold text-ink">{{ $group['title'] }}</h3>
                                    </div>
                                </header>

                                <p class="mt-3 text-sm leading-relaxed text-gray-600">{{ $group['desc'] }}</p>

                                <div class="mt-4 border-t border-black/10 pt-4">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-ink">Di aroma ini</p>
                                    <ul class="mt-3 space-y-3">
                                        @foreach ($group['items'] as $item)
                                            <li>
                                                <p class="text-sm font-semibold text-ink">{{ $item['name'] }}</p>
                                                @if ($item['desc'])
                                                    <p class="text-sm leading-relaxed text-gray-600">{{ $item['desc'] }}
                                                    </p>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                                <div class="mt-auto pt-5">
                                    <div
                                        class="flex items-center justify-between gap-2 text-[11px] font-medium text-gray-600">
                                        <span>Daya tahan (perkiraan)</span>
                                        <span>{{ $group['duration'] }}</span>
                                    </div>
                                    <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-black/10">
                                        <div class="note-bar h-full rounded-full bg-accent-dark"
                                            style="--w: {{ $group['bar'] }}%"></div>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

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
