@extends('layouts.app')

@section('title', 'Pesanan Berhasil')

@section('content')
    @php
        use App\Models\Order;

        $pending = $order->status === Order::STATUS_PENDING;
        $closed = in_array($order->status, [Order::STATUS_EXPIRED, Order::STATUS_CANCELLED], true);
        $payable = $pending && (!$order->expires_at || $order->expires_at->isFuture());
        $methodChosen = $payment && filled($payment->payment_type);
        $deadline = $order->expires_at
            ? $order->expires_at->locale('id')->translatedFormat('d F Y, H:i') . ' WIB'
            : null;

        // [judul, keterangan, warna ikon, warna judul]
        [$title, $subtitle, $iconClass, $titleClass] = match (true) {
            $pending => [
                'Pesanan Dibuat!',
                'Terima kasih! Selesaikan pembayaran' .
                ($deadline ? " sebelum {$deadline}" : '') .
                ' agar pesananmu segera kami proses.',
                'bg-accent text-ink',
                'text-accent-dark',
            ],
            $closed => [
                $order->status === Order::STATUS_EXPIRED ? 'Pesanan Kedaluwarsa' : 'Pesanan Dibatalkan',
                'Pesanan ini sudah tidak aktif dan stok telah dikembalikan.',
                'bg-gray-300 text-gray-700',
                'text-gray-700',
            ],
            $order->status === Order::STATUS_SHIPPED => [
                'Pesananmu Dalam Perjalanan!',
                'Terima kasih! Pesananmu sudah dikirim. Lacak paketmu lewat nomor resi di bawah.',
                'bg-brand text-white',
                'text-brand-dark',
            ],
            $order->status === Order::STATUS_COMPLETED => [
                'Pesanan Selesai!',
                'Terima kasih sudah berbelanja di AromaLoka.',
                'bg-brand text-white',
                'text-brand-dark',
            ],
            default => [
                'Pesanan Berhasil Dibuat!',
                'Terima kasih! Pembayaranmu sudah kami terima dan pesananmu sedang kami proses.',
                'bg-brand text-white',
                'text-brand-dark',
            ],
        };

        $row = 'flex items-start justify-between gap-4 text-sm';
    @endphp

    @if ($payable)
        @push('head')
            <script src="{{ $snapJsUrl }}" data-client-key="{{ $clientKey }}"></script>
        @endpush
    @endif

    <div class="container-page py-8 sm:py-10 lg:py-12">
        <div class="mx-auto max-w-md">
            <div class="text-center">
                <span
                    class="animate-pop mx-auto flex h-20 w-20 items-center justify-center rounded-full shadow-md {{ $iconClass }}">
                    <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"
                        stroke-linecap="round" stroke-linejoin="round">
                        @if ($pending)
                            <circle cx="12" cy="12" r="8.5" />
                            <path d="M12 7.5V12l3 2" />
                        @elseif ($closed)
                            <path d="M6 6l12 12M18 6 6 18" />
                        @else
                            <path d="m5 12 5 5 9-10" />
                        @endif
                    </svg>
                </span>

                <h1 class="animate-fade-up mt-5 text-2xl font-bold sm:text-3xl {{ $titleClass }}"
                    style="animation-delay: 100ms">{{ $title }}</h1>
                <p class="animate-fade-up mx-auto mt-2 max-w-sm text-sm text-muted sm:text-base"
                    style="animation-delay: 200ms">{{ $subtitle }}</p>
            </div>

            <div x-data="{ copied: false }"
                class="animate-fade-up mt-6 rounded-xl border border-gray-200 bg-white p-5 shadow-lg"
                style="animation-delay: 300ms">
                <dl class="space-y-3">
                    <div class="{{ $row }}">
                        <dt class="shrink-0 text-muted">Nomor Pesanan</dt>
                        <dd class="flex items-center gap-2 text-right font-semibold">
                            <span>{{ $order->order_number }}</span>
                            <button type="button"
                                @click="navigator.clipboard.writeText(@js($order->order_number)).then(() => { copied = true; setTimeout(() => copied = false, 2000) })"
                                class="rounded-md border border-gray-300 px-2 py-0.5 text-xs font-medium transition hover:border-brand-dark active:scale-95">
                                <span x-text="copied ? 'Tersalin ✓' : 'Salin'"></span>
                            </button>
                        </dd>
                    </div>

                    <div class="{{ $row }}">
                        <dt class="shrink-0 text-muted">Status</dt>
                        <dd><span
                                class="rounded-full px-3 py-1 text-xs font-semibold {{ $order->status_badge }}">{{ $order->status_label }}</span>
                        </dd>
                    </div>

                    @if ($methodChosen)
                        <div class="{{ $row }}">
                            <dt class="shrink-0 text-muted">Metode Pembayaran</dt>
                            <dd class="text-right font-medium">{{ $payment->method_label }}</dd>
                        </div>
                    @endif

                    <div class="{{ $row }}">
                        <dt class="shrink-0 text-muted">Kurir</dt>
                        <dd class="text-right font-medium">{{ $order->courier ? $order->courier . ' Reguler' : '-' }}</dd>
                    </div>

                    <div class="{{ $row }}">
                        <dt class="shrink-0 text-muted">No. Resi</dt>
                        <dd class="text-right font-medium">
                            @if ($order->tracking_number)
                                {{ $order->tracking_number }}
                            @else
                                <span class="font-normal text-muted">Belum tersedia</span>
                            @endif
                        </dd>
                    </div>

                    <div class="{{ $row }}">
                        <dt class="shrink-0 text-muted">Alamat</dt>
                        <dd class="max-w-[60%] text-right font-medium">{{ $order->shipping_address }}, {{ $order->city }}
                        </dd>
                    </div>
                </dl>

                <ul class="mt-4 space-y-2 border-t border-gray-100 pt-4">
                    @foreach ($order->items as $item)
                        <li class="{{ $row }}">
                            <span class="min-w-0 text-muted">{{ $item->product_name }}
                                ({{ str_replace(' ', '', $item->variant_label) }}) x{{ $item->quantity }}</span>
                            <span class="shrink-0 font-medium">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                    <li class="{{ $row }}">
                        <span class="text-muted">Ongkos Kirim</span>
                        <span class="shrink-0 font-medium">Rp
                            {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </li>
                </ul>

                <div class="mt-4 flex items-center justify-between gap-3 border-t border-gray-300 pt-4">
                    <span class="font-bold">{{ $order->is_paid ? 'Total Dibayar' : 'Total Pembayaran' }}</span>
                    <span class="text-lg font-bold text-accent-dark">Rp
                        {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                </div>

                {{-- Pembayaran --}}
                @if ($payable)
                    <div x-data="payment({
                        tokenUrl: @js(route('orders.pay', $order->tracking_token)),
                        syncUrl: @js(route('orders.sync', $order->tracking_token)),
                        pageUrl: @js(route('orders.success', $order->tracking_token)),
                        csrf: @js(csrf_token()),
                        autoPay: @js($autoPay),
                    })" class="mt-5">
                        <button type="button" @click="pay()" :disabled="paying"
                            class="w-full rounded-lg bg-accent px-5 py-3 text-sm font-semibold text-ink transition duration-200 hover:-translate-y-0.5 hover:shadow-md active:translate-y-0 active:scale-95 disabled:cursor-not-allowed disabled:opacity-60 disabled:hover:translate-y-0 disabled:hover:shadow-none">
                            <span
                                x-text="paying ? 'Membuka pembayaran…' : '{{ $methodChosen ? 'Lanjutkan Pembayaran' : 'Bayar Sekarang' }}'"></span>
                        </button>

                        <p x-show="message" x-cloak x-text="message" class="mt-2 text-center text-sm text-red-600"
                            role="alert"></p>

                        <p class="mt-3 text-center text-xs text-muted">
                            Sudah membayar?
                            <button type="button" @click="checkStatus()" :disabled="checking"
                                class="font-semibold text-brand-dark underline-offset-2 hover:underline disabled:opacity-50">
                                <span x-text="checking ? 'Memeriksa…' : 'Cek status pembayaran'"></span>
                            </button>
                        </p>
                    </div>
                @elseif ($pending)
                    <p class="mt-5 rounded-lg bg-gray-100 px-4 py-3 text-center text-sm text-gray-700">
                        Batas waktu pembayaran sudah lewat. Pesanan ini akan segera dibatalkan.
                    </p>
                @endif

                <div class="mt-5 grid grid-cols-2 gap-3">
                    <x-button variant="brand" :href="url('/lacak/' . $order->tracking_token)" class="w-full">Lacak Pesanan</x-button>
                    <x-button variant="outline" :href="route('products.index')" class="w-full">Lanjut Belanja</x-button>
                </div>

                <p class="mt-4 text-center text-xs text-muted">Simpan nomor pesanan untuk melacak paketmu.</p>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @if ($payable)
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('payment', (cfg) => ({
                    paying: false,
                    checking: false,
                    message: '',

                    init() {
                        if (cfg.autoPay) {
                            // Hapus ?bayar=1 dari alamat supaya popup tidak terbuka lagi saat halaman dimuat ulang
                            history.replaceState(null, '', cfg.pageUrl);
                            this.$nextTick(() => this.pay());
                        }
                    },

                    headers() {
                        return {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': cfg.csrf,
                            'X-Requested-With': 'XMLHttpRequest',
                        };
                    },

                    async pay() {
                        if (this.paying) return;

                        this.paying = true;
                        this.message = '';

                        try {
                            if (!window.snap) {
                                throw new Error(
                                    'Halaman pembayaran Midtrans belum termuat. Periksa koneksi internet lalu muat ulang halaman.'
                                    );
                            }

                            const res = await fetch(cfg.tokenUrl, {
                                method: 'POST',
                                headers: this.headers()
                            });
                            const data = await res.json().catch(() => ({}));

                            if (!res.ok) {
                                throw new Error(data.message ||
                                    'Pembayaran belum bisa dimulai. Coba lagi.');
                            }

                            window.snap.pay(data.token, {
                                onSuccess: () => this.finish(),
                                onPending: () => this.finish(),
                                onError: () => {
                                    this.message = 'Pembayaran gagal. Silakan coba lagi.';
                                    this.paying = false;
                                },
                                onClose: () => {
                                    this.paying = false;
                                },
                            });
                        } catch (e) {
                            this.message = e.message;
                            this.paying = false;
                        }
                    },

                    async refreshStatus() {
                        try {
                            await fetch(cfg.syncUrl, {
                                method: 'POST',
                                headers: this.headers()
                            });
                        } catch (e) {
                            // Diabaikan: halaman tetap dimuat ulang dan webhook akan memperbarui status
                        }
                    },

                    async finish() {
                        await this.refreshStatus();
                        window.location.href = cfg.pageUrl;
                    },

                    async checkStatus() {
                        if (this.checking) return;

                        this.checking = true;
                        await this.refreshStatus();
                        window.location.reload();
                    },
                }));
            });
        </script>
    @endif
@endpush
