@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    @php
        $input =
            'mt-1.5 w-full rounded-lg border px-3.5 py-2.5 text-sm transition placeholder:text-gray-400 focus:border-brand-dark focus:outline-hidden focus:ring-1 focus:ring-brand-dark';
        $field = fn(string $name) => $input . ' ' . ($errors->has($name) ? 'border-red-400' : 'border-gray-300');
        $label = 'text-sm font-semibold';
        $tile = 'flex items-center justify-center rounded-lg border px-3 py-3 text-center text-sm font-semibold';
    @endphp

    <div class="container-page py-8 sm:py-10 lg:py-12" x-data="checkoutPage({
        province: @js(old('province', '')),
        subtotal: {{ $subtotal }},
        shippingUrl: @js(route('checkout.shipping')),
        token: @js(csrf_token()),
    })">

        <ol class="flex items-center gap-2 text-xs font-medium text-muted sm:text-sm">
            <li><a href="{{ route('cart.index') }}" class="transition-colors hover:text-brand-dark">Keranjang</a></li>
            <li aria-hidden="true">›</li>
            <li class="font-semibold text-brand-dark" aria-current="step">Checkout</li>
            <li aria-hidden="true">›</li>
            <li>Pembayaran</li>
        </ol>

        <h1 class="mt-3 text-2xl font-bold sm:text-3xl">Checkout</h1>

        @foreach ($notices as $notice)
            <div class="mt-4 rounded-lg border border-accent/40 bg-accent/15 px-4 py-3 text-sm">{{ $notice }}</div>
        @endforeach

        <form method="POST" action="{{ route('checkout.store') }}" @submit="submitting = true" novalidate
            class="mt-6 grid gap-8 lg:grid-cols-[1fr_24rem] lg:gap-10">
            @csrf

            <div class="space-y-8">
                @if ($errors->any())
                    <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                        Ada isian yang perlu diperbaiki. Periksa kolom yang ditandai merah di bawah.
                    </div>
                @endif

                {{-- Data penerima --}}
                <fieldset class="animate-fade-up">
                    <legend class="text-lg font-bold">Data Penerima</legend>

                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="customer_name" class="{{ $label }}">Nama Lengkap</label>
                            <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name') }}"
                                placeholder="Nama Lengkap" autocomplete="name" class="{{ $field('customer_name') }}">
                            @error('customer_name')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="customer_phone" class="{{ $label }}">Nomor HP</label>
                            <input id="customer_phone" type="tel" inputmode="numeric" name="customer_phone"
                                value="{{ old('customer_phone') }}" placeholder="08xxxxxxxxxx" autocomplete="tel"
                                class="{{ $field('customer_phone') }}">
                            @error('customer_phone')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="customer_email" class="{{ $label }}">Email</label>
                            <input id="customer_email" type="email" name="customer_email"
                                value="{{ old('customer_email') }}" placeholder="nama@email.com" autocomplete="email"
                                class="{{ $field('customer_email') }}">
                            <p class="mt-1 text-xs text-muted">Dipakai untuk mengirim nomor pesanan dan tautan pelacakan.
                            </p>
                            @error('customer_email')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </fieldset>

                {{-- Alamat --}}
                <fieldset class="animate-fade-up" style="animation-delay: 100ms">
                    <legend class="text-lg font-bold">Alamat Pengiriman</legend>

                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="province" class="{{ $label }}">Provinsi</label>
                            <select id="province" name="province" x-model="province" @change="fetchShipping()"
                                autocomplete="address-level1" class="{{ $field('province') }} bg-white">
                                <option value="">Pilih provinsi</option>
                                @foreach ($provinces as $province)
                                    <option value="{{ $province }}">{{ $province }}</option>
                                @endforeach
                            </select>
                            @error('province')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="city" class="{{ $label }}">Kota/Kabupaten</label>
                            <input id="city" type="text" name="city" value="{{ old('city') }}"
                                placeholder="Nama Kota/Kabupaten" autocomplete="address-level2"
                                class="{{ $field('city') }}">
                            @error('city')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="shipping_address" class="{{ $label }}">Alamat Lengkap</label>
                            <textarea id="shipping_address" name="shipping_address" rows="3"
                                placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan" autocomplete="street-address"
                                class="{{ $field('shipping_address') }}">{{ old('shipping_address') }}</textarea>
                            @error('shipping_address')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="postal_code" class="{{ $label }}">Kode Pos</label>
                            <input id="postal_code" type="text" inputmode="numeric" maxlength="5" name="postal_code"
                                value="{{ old('postal_code') }}" placeholder="5 angka" autocomplete="postal-code"
                                class="{{ $field('postal_code') }}">
                            @error('postal_code')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </fieldset>

                {{-- Metode pengiriman --}}
                <fieldset class="animate-fade-up" style="animation-delay: 150ms">
                    <legend class="text-lg font-bold">Metode Pengiriman</legend>

                    <div class="mt-4 grid grid-cols-3 gap-3">
                        @foreach (\App\Models\Order::COURIERS as $courier)
                            <label>
                                <input type="radio" name="courier" value="{{ $courier }}" class="peer sr-only"
                                    @checked(old('courier', \App\Models\Order::COURIERS[0]) === $courier)>
                                <span
                                    class="{{ $tile }} cursor-pointer border-gray-300 bg-white transition hover:border-accent peer-checked:border-accent peer-checked:bg-accent/15 peer-focus-visible:ring-2 peer-focus-visible:ring-accent peer-focus-visible:ring-offset-2">
                                    {{ $courier }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                    <p class="mt-2 text-xs text-muted">Ongkos kirim dihitung per provinsi dan sama untuk semua kurir.</p>
                    @error('courier')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </fieldset>

                {{-- Metode pembayaran (informasi) --}}
                <fieldset class="animate-fade-up" style="animation-delay: 200ms">
                    <legend class="text-lg font-bold">Metode Pembayaran</legend>

                    <div class="mt-4 grid grid-cols-3 gap-3">
                        @foreach (['Transfer Bank', 'E-Wallet', 'QRIS'] as $method)
                            <div class="{{ $tile }} border-gray-200 bg-gray-50 text-gray-600">{{ $method }}
                            </div>
                        @endforeach
                    </div>
                    <p class="mt-2 text-xs text-muted">Pilih salah satunya saat konfirmasi pembayaran. Pembayaran diproses
                        lewat Midtrans.</p>
                </fieldset>

                {{-- Catatan --}}
                <fieldset class="animate-fade-up" style="animation-delay: 250ms">
                    <legend class="text-lg font-bold">Catatan <span
                            class="text-sm font-normal text-muted">(opsional)</span></legend>

                    <div class="mt-4">
                        <textarea id="notes" name="notes" rows="2" aria-label="Catatan untuk penjual"
                            placeholder="Contoh: tolong dibungkus kado" class="{{ $field('notes') }}">{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </fieldset>
            </div>

            {{-- Ringkasan --}}
            <aside class="lg:sticky lg:top-24 lg:self-start">
                <div class="rounded-xl bg-sand p-5">
                    <h2 class="text-lg font-bold text-brand-dark">Ringkasan Pesanan</h2>

                    <ul class="mt-4 space-y-2 text-sm">
                        @foreach ($lines as $line)
                            @php $v = $line->variant; @endphp
                            <li class="flex justify-between gap-3">
                                <span class="min-w-0 text-gray-600">{{ $v->product->name }} ({{ $v->size_ml }}ml)
                                    x{{ $line->qty }}</span>
                                <span class="shrink-0 text-gray-700">Rp
                                    {{ number_format($line->subtotal, 0, ',', '.') }}</span>
                            </li>
                        @endforeach

                        <li class="flex justify-between gap-3">
                            <span class="text-gray-600">Ongkos Kirim</span>
                            <span class="shrink-0 text-gray-700"
                                x-text="loading ? 'Menghitung…' : (shipping === null ? 'Pilih provinsi' : rupiah(shipping))"></span>
                        </li>
                    </ul>

                    <div class="mt-4 flex items-center justify-between gap-3 border-t border-black/10 pt-4">
                        <span class="text-lg font-bold text-brand-dark">Total</span>
                        <span class="text-lg font-bold text-accent-dark" x-text="rupiah(total)"></span>
                    </div>
                    <p x-show="shipping === null" x-cloak class="mt-1 text-right text-xs text-gray-600">belum termasuk
                        ongkir</p>

                    <button type="submit" :disabled="submitting"
                        class="mt-5 w-full rounded-lg bg-brand-dark px-5 py-3 text-sm font-semibold text-white transition duration-200 hover:-translate-y-0.5 hover:shadow-md active:translate-y-0 active:scale-95 disabled:cursor-not-allowed disabled:opacity-60 disabled:hover:translate-y-0 disabled:hover:shadow-none">
                        <span x-text="submitting ? 'Memproses…' : 'Konfirmasi Pembayaran'"></span>
                    </button>

                    <p class="mt-3 text-center text-xs text-gray-600">
                        Dengan menekan tombol ini, pesananmu dibuat dan stok dipesan untuk kamu selama
                        {{ \App\Models\Order::PAYMENT_WINDOW_HOURS }} jam.
                    </p>
                </div>
            </aside>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('checkoutPage', (cfg) => ({
                province: cfg.province,
                subtotal: cfg.subtotal,
                shipping: null,
                loading: false,
                submitting: false,

                init() {
                    if (this.province) this.fetchShipping();
                },

                get total() {
                    return this.subtotal + (this.shipping ?? 0);
                },

                rupiah(n) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(n);
                },

                async fetchShipping() {
                    if (!this.province) {
                        this.shipping = null;
                        return;
                    }

                    const requested = this.province;
                    this.loading = true;

                    try {
                        const res = await fetch(cfg.shippingUrl, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': cfg.token,
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: JSON.stringify({
                                province: requested
                            }),
                        });

                        if (!res.ok) throw new Error('Gagal menghitung ongkir');

                        const data = await res.json();
                        if (requested === this.province) this.shipping = data.cost;
                    } catch (e) {
                        this.shipping = null;
                    } finally {
                        this.loading = false;
                    }
                },
            }));
        });
    </script>
@endpush
