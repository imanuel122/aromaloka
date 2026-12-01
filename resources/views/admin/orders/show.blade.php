@extends('layouts.admin')

@section('title', 'Pesanan ' . $order->order_number)

@section('content')
    @php
        use App\Models\Order;

        $s = $order->status;
        $canProcess = $s === Order::STATUS_PAID;
        $canShip = in_array($s, [Order::STATUS_PAID, Order::STATUS_PROCESSING, Order::STATUS_SHIPPED], true);
        $canComplete = $s === Order::STATUS_SHIPPED;
        $canCancel = $s === Order::STATUS_PENDING;
        $noAction = !($canShip || $canCancel);

        $fmt = fn($date) => $date ? $date->locale('id')->translatedFormat('j M Y, H.i') . ' WIB' : '-';
        $card = 'rounded-xl border border-gray-200 bg-white p-5';
        $field =
            'mt-1.5 w-full rounded-lg border px-3 py-2 text-sm transition focus:border-brand-dark focus:outline-hidden focus:ring-1 focus:ring-brand-dark';
        $primary =
            'w-full rounded-lg bg-brand-dark px-4 py-2.5 text-sm font-semibold text-white transition active:scale-95';
    @endphp

    <div class="mx-auto max-w-5xl">
        <a href="{{ route('admin.orders.index') }}"
            class="inline-flex items-center gap-1 text-sm font-medium text-brand-dark hover:underline">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M15 6l-6 6 6 6" />
            </svg>
            Kembali ke daftar pesanan
        </a>

        <div class="mt-3 flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold sm:text-2xl">{{ $order->order_number }}</h2>
                <p class="text-sm text-muted">Dipesan {{ $fmt($order->created_at) }}</p>
            </div>
            <span
                class="rounded-full px-4 py-1.5 text-sm font-semibold {{ $order->status_badge }}">{{ $order->status_label }}</span>
        </div>

        <div class="mt-5 grid gap-4 lg:grid-cols-3">
            {{-- Kolom kiri --}}
            <div class="space-y-4 lg:col-span-2">
                <div class="{{ $card }}">
                    <h3 class="text-base font-bold">Item Pesanan</h3>

                    <ul class="mt-3 divide-y divide-gray-100 text-sm">
                        @foreach ($order->items as $item)
                            <li class="flex items-start justify-between gap-4 py-2.5">
                                <div class="min-w-0">
                                    <p class="font-medium">{{ $item->product_name }}</p>
                                    <p class="text-xs text-muted">{{ $item->variant_label }} × {{ $item->quantity }} @ Rp
                                        {{ number_format($item->price, 0, ',', '.') }}</p>
                                </div>
                                <p class="shrink-0 font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                            </li>
                        @endforeach
                    </ul>

                    <dl class="mt-2 space-y-2 border-t border-gray-100 pt-3 text-sm">
                        <div class="flex justify-between gap-4">
                            <dt class="text-muted">Subtotal</dt>
                            <dd>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-muted">Ongkos kirim
                                ({{ number_format($order->total_weight_gram, 0, ',', '.') }} g)</dt>
                            <dd>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between gap-4 border-t border-gray-200 pt-3 text-base font-bold">
                            <dt>Total</dt>
                            <dd class="text-accent-dark">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="{{ $card }}">
                    <h3 class="text-base font-bold">Pembeli dan Pengiriman</h3>

                    <dl class="mt-3 space-y-2.5 text-sm">
                        <div class="flex items-start justify-between gap-4">
                            <dt class="shrink-0 text-muted">Nama</dt>
                            <dd class="text-right font-medium">{{ $order->customer_name }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="shrink-0 text-muted">Email</dt>
                            <dd class="break-all text-right font-medium">{{ $order->customer_email }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="shrink-0 text-muted">Nomor HP</dt>
                            <dd class="text-right font-medium">{{ $order->customer_phone }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="shrink-0 text-muted">Alamat</dt>
                            <dd class="max-w-[70%] text-right font-medium">
                                {{ $order->shipping_address }}, {{ $order->city }}, {{ $order->province }}
                                {{ $order->postal_code }}
                            </dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="shrink-0 text-muted">Kurir dipilih</dt>
                            <dd class="text-right font-medium">{{ $order->courier ?: '-' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="shrink-0 text-muted">No. resi</dt>
                            <dd class="text-right font-medium">{{ $order->tracking_number ?: '-' }}</dd>
                        </div>
                        @if ($order->notes)
                            <div class="flex items-start justify-between gap-4">
                                <dt class="shrink-0 text-muted">Catatan pembeli</dt>
                                <dd class="max-w-[70%] text-right font-medium">{{ $order->notes }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>

                <div class="{{ $card }}">
                    <h3 class="text-base font-bold">Riwayat</h3>

                    @if ($order->logs->isEmpty())
                        <p class="mt-3 text-sm text-muted">Belum ada riwayat.</p>
                    @else
                        <ol class="mt-4">
                            @foreach ($order->logs as $log)
                                <li class="flex gap-3 pb-5 last:pb-0">
                                    <span class="flex flex-col items-center">
                                        <span
                                            class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full {{ $loop->first ? 'bg-accent-dark ring-4 ring-accent/30' : 'bg-gray-300' }}"></span>
                                        @unless ($loop->last)
                                            <span class="mt-1 w-px flex-1 bg-gray-200"></span>
                                        @endunless
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-semibold">{{ $log->status_text }}</p>
                                        @if ($log->note)
                                            <p class="text-sm text-muted">{{ $log->note }}</p>
                                        @endif
                                        <p class="mt-0.5 text-xs text-gray-500">{{ $fmt($log->created_at) }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </div>
            </div>

            {{-- Kolom kanan --}}
            <div class="space-y-4">
                <div class="{{ $card }}">
                    <h3 class="text-base font-bold">Tindakan</h3>

                    @if ($noAction)
                        <p class="mt-3 text-sm text-muted">Tidak ada tindakan untuk pesanan dengan status ini.</p>
                    @endif

                    {{-- Menunggu pembayaran: batalkan --}}
                    @if ($canCancel)
                        <form method="POST" action="{{ route('admin.orders.cancel', $order) }}" class="mt-3 space-y-3"
                            onsubmit="return confirm('Batalkan pesanan ini? Stok akan dikembalikan.')">
                            @csrf
                            <p class="text-sm text-muted">Pesanan ini menunggu pembayaran.</p>

                            @if ($payment && filled($payment->payment_type))
                                <p class="rounded-lg bg-accent/15 px-3 py-2 text-xs text-ink">
                                    Pembeli sudah memilih metode bayar. Transaksi di Midtrans tetap terbuka sampai
                                    kedaluwarsa, dan
                                    pembayaran yang masuk setelah pembatalan akan dicatat di riwayat.
                                </p>
                            @endif

                            <div>
                                <label for="reason" class="text-sm font-semibold">Alasan <span
                                        class="font-normal text-muted">(opsional)</span></label>
                                <input id="reason" type="text" name="reason" maxlength="200"
                                    class="{{ $field }} border-gray-300">
                            </div>

                            <button type="submit"
                                class="w-full rounded-lg border border-red-300 px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50 active:scale-95">
                                Batalkan Pesanan
                            </button>
                        </form>
                    @endif

                    {{-- Dibayar: mulai proses --}}
                    @if ($canProcess)
                        <form method="POST" action="{{ route('admin.orders.process', $order) }}" class="mt-3">
                            @csrf
                            <button type="submit" class="{{ $primary }}">Proses Pesanan</button>
                            <p class="mt-1.5 text-xs text-muted">Menandai pesanan sedang dikemas.</p>
                        </form>
                    @endif

                    {{-- Resi dan kirim --}}
                    @if ($canShip)
                        <form method="POST" action="{{ route('admin.orders.ship', $order) }}"
                            class="space-y-3 {{ $canProcess ? 'mt-5 border-t border-gray-100 pt-5' : 'mt-3' }}">
                            @csrf
                            <p class="text-sm font-semibold">
                                {{ $s === Order::STATUS_SHIPPED ? 'Perbarui Resi' : 'Input Resi dan Kirim' }}</p>

                            <div>
                                <label for="courier" class="text-sm text-muted">Kurir</label>
                                <select id="courier" name="courier"
                                    class="{{ $field }} bg-white {{ $errors->has('courier') ? 'border-red-400' : 'border-gray-300' }}">
                                    @foreach ($couriers as $courier)
                                        <option value="{{ $courier }}" @selected(old('courier', $order->courier) === $courier)>
                                            {{ $courier }}</option>
                                    @endforeach
                                </select>
                                @error('courier')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="tracking_number" class="text-sm text-muted">Nomor resi</label>
                                <input id="tracking_number" type="text" name="tracking_number" maxlength="40"
                                    autocomplete="off" value="{{ old('tracking_number', $order->tracking_number) }}"
                                    placeholder="Contoh: JNT1234567890"
                                    class="{{ $field }} {{ $errors->has('tracking_number') ? 'border-red-400' : 'border-gray-300' }}">
                                @error('tracking_number')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" class="{{ $primary }}">
                                {{ $s === Order::STATUS_SHIPPED ? 'Simpan Resi' : 'Kirim Pesanan' }}
                            </button>
                        </form>

                        {{-- Catatan pengiriman --}}
                        <form method="POST" action="{{ route('admin.orders.note', $order) }}"
                            class="mt-5 space-y-3 border-t border-gray-100 pt-5">
                            @csrf
                            <p class="text-sm font-semibold">Tambah Catatan Pengiriman</p>

                            <div>
                                <label for="note" class="sr-only">Catatan</label>
                                <textarea id="note" name="note" rows="2" maxlength="200"
                                    placeholder="Contoh: Paket tiba di hub kota tujuan"
                                    class="{{ $field }} {{ $errors->has('note') ? 'border-red-400' : 'border-gray-300' }}">{{ old('note') }}</textarea>
                                <p class="mt-1 text-xs text-muted">Catatan ini terlihat oleh pembeli di halaman Lacak
                                    Pesanan.</p>
                                @error('note')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit"
                                class="w-full rounded-lg border border-brand-dark px-4 py-2.5 text-sm font-semibold text-brand-dark transition hover:bg-brand-dark hover:text-white active:scale-95">
                                Tambah Catatan
                            </button>
                        </form>
                    @endif

                    {{-- Selesai --}}
                    @if ($canComplete)
                        <form method="POST" action="{{ route('admin.orders.complete', $order) }}"
                            class="mt-5 border-t border-gray-100 pt-5"
                            onsubmit="return confirm('Tandai pesanan ini sudah diterima pembeli?')">
                            @csrf
                            <button type="submit" class="{{ $primary }}">Tandai Selesai</button>
                            <p class="mt-1.5 text-xs text-muted">Gunakan setelah paket diterima pembeli.</p>
                        </form>
                    @endif
                </div>

                <div class="{{ $card }}">
                    <h3 class="text-base font-bold">Pembayaran</h3>

                    @if ($payment)
                        <dl class="mt-3 space-y-2.5 text-sm">
                            <div class="flex items-start justify-between gap-4">
                                <dt class="shrink-0 text-muted">Metode</dt>
                                <dd class="text-right font-medium">
                                    {{ filled($payment->payment_type) ? $payment->method_label : 'Belum dipilih' }}</dd>
                            </div>
                            <div class="flex items-start justify-between gap-4">
                                <dt class="shrink-0 text-muted">Status</dt>
                                <dd class="text-right font-medium">{{ $payment->transaction_status ?: 'belum ada' }}</dd>
                            </div>
                            <div class="flex items-start justify-between gap-4">
                                <dt class="shrink-0 text-muted">Dibayar</dt>
                                <dd class="text-right font-medium">{{ $fmt($payment->paid_at) }}</dd>
                            </div>
                            <div class="flex items-start justify-between gap-4">
                                <dt class="shrink-0 text-muted">ID Midtrans</dt>
                                <dd class="break-all text-right text-xs font-medium">{{ $payment->midtrans_order_id }}
                                </dd>
                            </div>
                        </dl>
                    @else
                        <p class="mt-3 text-sm text-muted">Pembeli belum mencoba membayar.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
