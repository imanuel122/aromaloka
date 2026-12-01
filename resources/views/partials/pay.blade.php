{{-- Tombol pembayaran Midtrans Snap untuk halaman Lacak Pesanan --}}
@php
    $methodChosen = $payment && filled($payment->payment_type);
@endphp

@push('head')
    <script src="{{ $snapJsUrl }}" data-client-key="{{ $clientKey }}"></script>
@endpush

<div x-data="payment({
        tokenUrl: @js(route('orders.pay', $order->tracking_token)),
        syncUrl: @js(route('orders.sync', $order->tracking_token)),
        pageUrl: @js($pageUrl),
        csrf: @js(csrf_token()),
        autoPay: @js($autoPay),
     })" class="mt-3">
    <div class="flex flex-wrap items-center gap-x-4 gap-y-2">
        <button type="button" @click="pay()" :disabled="paying"
                class="rounded-lg bg-accent px-5 py-2.5 text-sm font-semibold text-ink transition duration-200 hover:-translate-y-0.5 hover:shadow-md active:translate-y-0 active:scale-95 disabled:cursor-not-allowed disabled:opacity-60 disabled:hover:translate-y-0 disabled:hover:shadow-none">
            <span x-text="paying ? 'Membuka pembayaran…' : '{{ $methodChosen ? 'Lanjutkan Pembayaran' : 'Bayar Sekarang' }}'"></span>
        </button>

        <span class="text-xs text-muted">
            Sudah membayar?
            <button type="button" @click="checkStatus()" :disabled="checking"
                    class="font-semibold text-brand-dark underline-offset-2 hover:underline disabled:opacity-50">
                <span x-text="checking ? 'Memeriksa…' : 'Cek status pembayaran'"></span>
            </button>
        </span>
    </div>

    <p x-show="message" x-cloak x-text="message" class="mt-2 text-sm text-red-600" role="alert"></p>
</div>

@push('scripts')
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
                            throw new Error('Halaman pembayaran Midtrans belum termuat. Periksa koneksi internet lalu muat ulang halaman.');
                        }

                        const res = await fetch(cfg.tokenUrl, { method: 'POST', headers: this.headers() });
                        const data = await res.json().catch(() => ({}));

                        if (!res.ok) {
                            throw new Error(data.message || 'Pembayaran belum bisa dimulai. Coba lagi.');
                        }

                        window.snap.pay(data.token, {
                            onSuccess: () => this.finish(),
                            onPending: () => this.finish(),
                            onError: () => {
                                this.message = 'Pembayaran gagal. Silakan coba lagi.';
                                this.paying = false;
                            },
                            onClose: () => { this.paying = false; },
                        });
                    } catch (e) {
                        this.message = e.message;
                        this.paying = false;
                    }
                },

                async refreshStatus() {
                    try {
                        await fetch(cfg.syncUrl, { method: 'POST', headers: this.headers() });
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
@endpush