@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
    @php
        $state = $lines->mapWithKeys(
            fn($l) => [
                $l->variant->id => [
                    'qty' => $l->qty,
                    'price' => $l->variant->price,
                    'max' => min($l->variant->stock, \App\Support\Cart::MAX_QTY),
                ],
            ],
        );
    @endphp

    <div class="container-page py-8 sm:py-10 lg:py-12" x-data="cartPage(@js($state), @js(url('/keranjang')), @js(csrf_token()))">
        <div class="mx-auto max-w-2xl">
            <h1 class="text-xl font-bold sm:text-2xl">
                Keranjang Belanja
                <span class="font-normal text-muted" x-show="!isEmpty" x-text="'(' + count + ' item)'"></span>
            </h1>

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
            <div x-show="!isEmpty">
                <ul class="mt-6 border-t border-gray-200">
                    @foreach ($lines as $line)
                        @php
                            $v = $line->variant;
                            $p = $v->product;
                            $id = $v->id;
                        @endphp

                        <li x-show="items[{{ $id }}]" x-transition:leave="transition ease-in duration-300"
                            x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                            class="border-b border-gray-200">
                            <div class="animate-fade-up flex flex-wrap items-center gap-x-4 gap-y-3 py-4"
                                style="animation-delay: {{ $loop->index * 70 }}ms">
                                <a href="{{ url('/produk/' . $p->slug) }}"
                                    class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-linear-to-br from-brand/25 to-brand/5 sm:h-20 sm:w-20">
                                    @if ($p->image)
                                        <img src="{{ asset('images/' . $p->image) }}" alt="{{ $p->name }}"
                                            class="h-full w-full object-cover">
                                    @else
                                        <svg class="h-8 w-8 text-brand-dark/40" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="1.4" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M9 3h6v3H9zM8 6h8l1 4v9a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2v-9z" />
                                        </svg>
                                    @endif
                                </a>

                                <div class="min-w-0 flex-1">
                                    <a href="{{ url('/produk/' . $p->slug) }}"
                                        class="block truncate text-sm font-semibold transition-colors hover:text-brand-dark sm:text-base">{{ $p->name }}</a>
                                    <p class="text-xs text-muted">{{ $p->aroma_label }} · {{ $v->label }}</p>
                                    <button type="button" @click="remove({{ $id }})"
                                        :disabled="busy[{{ $id }}]"
                                        class="mt-1 text-xs font-medium text-muted underline-offset-2 transition hover:text-red-600 hover:underline disabled:opacity-40">
                                        Hapus
                                    </button>
                                </div>

                                <div
                                    class="flex w-full items-center justify-between gap-3 sm:w-auto sm:justify-end sm:gap-5">
                                    <div class="inline-flex items-center rounded-full border border-gray-300">
                                        <button type="button"
                                            @click="setQty({{ $id }}, qty({{ $id }}) - 1)"
                                            :disabled="!canDec({{ $id }})" aria-label="Kurangi jumlah"
                                            class="flex h-9 w-9 items-center justify-center transition hover:text-brand-dark active:scale-90 disabled:opacity-30">−</button>
                                        <span class="w-6 text-center text-sm font-semibold"
                                            x-text="qty({{ $id }})"></span>
                                        <button type="button"
                                            @click="setQty({{ $id }}, qty({{ $id }}) + 1)"
                                            :disabled="!canInc({{ $id }})" aria-label="Tambah jumlah"
                                            class="flex h-9 w-9 items-center justify-center transition hover:text-brand-dark active:scale-90 disabled:opacity-30">+</button>
                                    </div>

                                    <p class="min-w-24 text-right text-sm font-bold text-accent-dark sm:text-base"
                                        x-text="rupiah(lineTotal({{ $id }}))"></p>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                {{-- Ringkasan --}}
                <div class="mt-6 space-y-2 text-sm">
                    <div class="flex justify-between gap-3">
                        <span class="text-muted">Subtotal</span>
                        <span x-text="rupiah(subtotal)"></span>
                    </div>
                    <div class="flex justify-between gap-3">
                        <span class="text-muted">Ongkos Kirim</span>
                        <span class="text-muted">Dihitung di checkout</span>
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-between gap-3 border-t border-gray-300 pt-4">
                    <span class="text-lg font-bold text-brand-dark">
                        Total <span class="text-xs font-normal text-muted">(belum termasuk ongkir)</span>
                    </span>
                    <span class="text-lg font-bold text-accent-dark" x-text="rupiah(subtotal)"></span>
                </div>

                <x-button variant="brand" :href="url('/checkout')" class="mt-5 w-full">Lanjut ke Checkout</x-button>
                <a href="{{ route('products.index') }}"
                    class="mt-3 block text-center text-sm font-medium text-brand-dark hover:underline">Lanjut belanja</a>
            </div>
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
