@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
    @php
        $state = $lines->mapWithKeys(
            fn($l) => [
                $l->variant->id => [
                    'qty' => $l->qty,
                    'price' => $l->variant->price,
                    'weight' => $l->variant->weight_gram,
                    'max' => min($l->variant->stock, \App\Support\Cart::MAX_QTY),
                ],
            ],
        );
    @endphp

    <div class="container-page py-8 sm:py-10 lg:py-12" x-data="cartPage(@js($state), @js(url('/keranjang')), @js(csrf_token()))">

        <div class="flex items-end justify-between gap-3">
            <h1 class="text-2xl font-bold sm:text-3xl">Keranjang Belanja</h1>
            <p class="text-sm text-muted" x-show="!isEmpty" x-text="count + ' item'"></p>
        </div>

        @foreach ($notices as $notice)
            <div class="mt-4 rounded-lg border border-accent/40 bg-accent/15 px-4 py-3 text-sm">{{ $notice }}</div>
        @endforeach

        <div x-show="error" x-cloak x-text="error"
            class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"></div>

        {{-- Keranjang kosong --}}
        <div x-show="isEmpty" x-cloak x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
            class="mt-8 rounded-xl border border-dashed border-gray-300 px-6 py-16 text-center">
            <svg class="mx-auto h-14 w-14 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 4h2l2.2 9.5a1 1 0 0 0 1 .8h8.3a1 1 0 0 0 1-.8L19 7H6" />
                <circle cx="9" cy="19" r="1.3" />
                <circle cx="17" cy="19" r="1.3" />
            </svg>
            <h2 class="mt-4 text-lg font-bold">Keranjangmu masih kosong</h2>
            <p class="mt-1 text-sm text-muted">Yuk, temukan aroma favoritmu di katalog.</p>
            <x-button :href="route('products.index')" class="mt-6">Mulai Belanja</x-button>
        </div>

        {{-- Isi keranjang --}}
        <div x-show="!isEmpty" class="mt-6 grid gap-6 lg:grid-cols-[1fr_22rem] lg:gap-10">
            <ul class="space-y-3 sm:space-y-4">
                @foreach ($lines as $line)
                    @php
                        $v = $line->variant;
                        $p = $v->product;
                        $id = $v->id;
                    @endphp

                    <li x-show="items[{{ $id }}]" x-transition:leave="transition ease-in duration-300"
                        x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">
                        <div class="animate-fade-up flex gap-3 rounded-xl border border-gray-200 bg-white p-3 sm:gap-4 sm:p-4"
                            style="animation-delay: {{ $loop->index * 70 }}ms">
                            <a href="{{ url('/produk/' . $p->slug) }}"
                                class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-linear-to-br from-brand/25 to-brand/5 sm:h-24 sm:w-24">
                                @if ($p->image)
                                    <img src="{{ asset('images/' . $p->image) }}" alt="{{ $p->name }}"
                                        class="h-full w-full object-cover">
                                @else
                                    <svg class="h-9 w-9 text-brand-dark/40" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="1.4" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M9 3h6v3H9zM8 6h8l1 4v9a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2v-9z" />
                                    </svg>
                                @endif
                            </a>

                            <div class="flex min-w-0 flex-1 flex-col justify-between gap-3">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <a href="{{ url('/produk/' . $p->slug) }}"
                                            class="block truncate text-sm font-semibold transition-colors hover:text-brand-dark sm:text-base">{{ $p->name }}</a>
                                        <p class="text-xs text-muted sm:text-sm">{{ $p->aroma_label }} · {{ $v->label }}
                                        </p>
                                        <p class="mt-1 text-sm text-muted">Rp {{ number_format($v->price, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <button type="button" @click="remove({{ $id }})"
                                        :disabled="busy[{{ $id }}]"
                                        aria-label="Hapus {{ $p->name }} dari keranjang"
                                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-muted transition hover:bg-red-50 hover:text-red-600 active:scale-90 disabled:opacity-40">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path
                                                d="M4 7h16M10 11v6M14 11v6M6 7l1 12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1l1-12M9 7V4h6v3" />
                                        </svg>
                                    </button>
                                </div>

                                <div class="flex items-center justify-between gap-3">
                                    <div class="inline-flex items-center rounded-lg border border-gray-300">
                                        <button type="button"
                                            @click="setQty({{ $id }}, qty({{ $id }}) - 1)"
                                            :disabled="!canDec({{ $id }})" aria-label="Kurangi jumlah"
                                            class="flex h-9 w-9 items-center justify-center transition hover:text-brand-dark active:scale-90 disabled:opacity-30">−</button>
                                        <span class="w-8 text-center text-sm font-semibold"
                                            x-text="qty({{ $id }})"></span>
                                        <button type="button"
                                            @click="setQty({{ $id }}, qty({{ $id }}) + 1)"
                                            :disabled="!canInc({{ $id }})" aria-label="Tambah jumlah"
                                            class="flex h-9 w-9 items-center justify-center transition hover:text-brand-dark active:scale-90 disabled:opacity-30">+</button>
                                    </div>

                                    <p class="text-sm font-bold text-brand-dark sm:text-base"
                                        x-text="rupiah(lineTotal({{ $id }}))"></p>
                                </div>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>

            {{-- Ringkasan --}}
            <aside class="lg:sticky lg:top-24 lg:self-start">
                <div class="rounded-xl border border-gray-200 bg-white p-5">
                    <h2 class="text-lg font-bold">Ringkasan</h2>

                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">Subtotal (<span x-text="count"></span> item)</dt>
                            <dd class="font-semibold" x-text="rupiah(subtotal)"></dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">Estimasi berat</dt>
                            <dd x-text="(weight / 1000).toLocaleString('id-ID', { maximumFractionDigits: 2 }) + ' kg'"></dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">Ongkos kirim</dt>
                            <dd class="text-muted">Dihitung di checkout</dd>
                        </div>
                    </dl>

                    <div class="mt-4 flex justify-between border-t border-gray-100 pt-4 font-bold">
                        <span>Total sementara</span>
                        <span class="text-brand-dark" x-text="rupiah(subtotal)"></span>
                    </div>

                    <x-button :href="url('/checkout')" class="mt-5 w-full">Lanjut ke Checkout</x-button>
                    <a href="{{ route('products.index') }}"
                        class="mt-3 block text-center text-sm font-medium text-brand-dark hover:underline">Lanjut
                        belanja</a>
                </div>
            </aside>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function updateCartBadge(total) {
            const link = document.querySelector('a[aria-label="Keranjang"]');
            if (!link) return;

            let badge = link.querySelector('span');

            if (total < 1) {
                if (badge) badge.remove();
                return;
            }

            if (!badge) {
                badge = document.createElement('span');
                badge.className =
                    'absolute right-0 top-0 flex h-4 min-w-4 items-center justify-center rounded-full bg-accent px-1 text-[10px] font-bold text-ink';
                link.appendChild(badge);
            }

            badge.textContent = total;
            badge.classList.remove('animate-pop');
            void badge.offsetWidth;
            badge.classList.add('animate-pop');
        }

        document.addEventListener('alpine:init', () => {
            Alpine.data('cartPage', (initial, baseUrl, token) => ({
                items: initial,
                busy: {},
                error: '',

                get count() {
                    return Object.values(this.items).reduce((n, i) => n + i.qty, 0);
                },
                get subtotal() {
                    return Object.values(this.items).reduce((n, i) => n + i.qty * i.price, 0);
                },
                get weight() {
                    return Object.values(this.items).reduce((n, i) => n + i.qty * i.weight, 0);
                },
                get isEmpty() {
                    return this.count === 0;
                },

                qty(id) {
                    return this.items[id] ? this.items[id].qty : 0;
                },
                lineTotal(id) {
                    return this.items[id] ? this.items[id].qty * this.items[id].price : 0;
                },
                canDec(id) {
                    const i = this.items[id];
                    return !!i && i.qty > 1 && !this.busy[id];
                },
                canInc(id) {
                    const i = this.items[id];
                    return !!i && i.qty < i.max && !this.busy[id];
                },
                rupiah(n) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(n);
                },

                async send(method, id, payload) {
                    const res = await fetch(`${baseUrl}/${id}`, {
                        method,
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': token,
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: payload ? JSON.stringify(payload) : undefined,
                    });

                    if (!res.ok) throw new Error('Permintaan gagal');
                    return res.json();
                },

                async setQty(id, quantity) {
                    const item = this.items[id];
                    if (!item || this.busy[id] || quantity < 1 || quantity > item.max) return;

                    const previous = item.qty;
                    item.qty = quantity;
                    this.busy[id] = true;
                    this.error = '';

                    try {
                        const data = await this.send('PATCH', id, {
                            quantity
                        });
                        item.qty = data.quantity;
                        updateCartBadge(data.cart_count);
                    } catch (e) {
                        item.qty = previous;
                        this.error = 'Jumlah belum bisa diperbarui. Coba lagi.';
                    } finally {
                        this.busy[id] = false;
                    }
                },

                async remove(id) {
                    if (this.busy[id]) return;

                    this.busy[id] = true;
                    this.error = '';

                    try {
                        const data = await this.send('DELETE', id);
                        delete this.items[id];
                        updateCartBadge(data.cart_count);
                    } catch (e) {
                        this.error = 'Produk belum bisa dihapus. Coba lagi.';
                    } finally {
                        this.busy[id] = false;
                    }
                },
            }));
        });
    </script>
@endpush
