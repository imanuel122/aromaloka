@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
    @php
        $whatsapp = config('store.whatsapp');
        $instagram = config('store.instagram');
        $tiktok = config('store.tiktok');
        $facebook = config('store.facebook');
        $hours = \App\Models\Order::PAYMENT_WINDOW_HOURS;
        $hasPhoto = file_exists(public_path('images/about.jpg'));

        // [judul, isi, warna latar kartu]
        $values = [
            ['Aroma Lokal', 'Kombinasi aroma pilihan yang dekat dengan keseharian: floral, woody, citrus, hingga musk & amber.', 'bg-brand/10'],
            ['Ukuran Pas', "Pilihan {$sizesText} sesuai kebutuhanmu, dari sekadar mencoba sampai jadi andalan.", 'bg-accent/15'],
            ['Harga Terjangkau', $startingPrice
                ? 'Mulai dari Rp ' . number_format($startingPrice, 0, ',', '.') . ' dengan kualitas yang terasa premium.'
                : 'Kualitas yang terasa premium dengan harga yang ramah.', 'bg-brand/10'],
        ];

        $steps = [
            ['Pilih aroma', 'Jelajahi katalog, lalu saring berdasarkan aroma, ukuran, atau harga.', 'bg-brand/10'],
            ['Checkout tanpa akun', 'Isi data penerima, pilih kurir, dan ongkos kirim terhitung otomatis.', 'bg-accent/15'],
            ['Bayar', 'Transfer bank, e-wallet, atau QRIS lewat Midtrans.', 'bg-brand/10'],
            ['Lacak pesanan', 'Pantau posisi paketmu kapan saja dengan nomor pesanan.', 'bg-accent/15'],
        ];

        $faqs = [
            ['Apakah harus punya akun untuk berbelanja?',
                'Tidak. Kamu bisa langsung checkout. Untuk melacak pesanan, cukup isi nomor pesanan dan email atau nomor HP yang dipakai saat checkout.'],
            ['Metode pembayaran apa saja yang tersedia?',
                'Transfer bank (virtual account), e-wallet, dan QRIS. Kamu memilih metodenya saat konfirmasi pembayaran, diproses lewat Midtrans.'],
            ['Bagaimana ongkos kirim dihitung?',
                'Berdasarkan provinsi tujuan dan berat pesanan: tarif per kilogram, dibulatkan ke atas, minimal 1 kg. Kurir yang tersedia JNT, JNE, dan SiCepat dengan tarif yang sama.'],
            ['Berapa lama batas waktu pembayaran?',
                "{$hours} jam sejak pesanan dibuat. Setelah itu pesanan kedaluwarsa dan stoknya dikembalikan."],
            ['Bagaimana cara mengecek resi?',
                'Buka menu Lacak Pesanan. Nomor resi muncul setelah pesanan dikirim, dan bisa dicek juga di situs kurir lewat tautan di halaman itu.'],
        ];

        // Tombol sosial: hanya yang alamatnya diisi di .env
        $socials = array_filter([
            [
                'label' => 'Instagram',
                'url' => $instagram ? 'https://instagram.com/' . $instagram : null,
                'color' => 'text-pink-600',
                'icon' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.8" fill="currentColor" stroke="none"/>',
            ],
            [
                'label' => 'TikTok',
                'url' => $tiktok ? 'https://www.tiktok.com/@' . $tiktok : null,
                'color' => 'text-ink',
                'icon' => '<path d="M14 4v10.5a3.5 3.5 0 1 1-3.5-3.5"/><path d="M14 4c.3 2.4 2 4 4.5 4.2"/>',
            ],
            [
                'label' => 'Facebook',
                'url' => $facebook ? 'https://facebook.com/' . $facebook : null,
                'color' => 'text-blue-600',
                'icon' => '<path d="M14.5 21v-7.5H17l.5-3h-3V8.7c0-.9.3-1.5 1.6-1.5h1.5V4.5c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.4-4 4.1v2H8.5v3h2.7V21z" fill="currentColor" stroke="none"/>',
            ],
            [
                'label' => 'WhatsApp',
                'url' => $whatsapp ? 'https://wa.me/' . $whatsapp . '?text=' . rawurlencode('Halo AromaLoka, saya ingin bertanya.') : null,
                'color' => 'text-green-600',
                'icon' => '<path d="M4 20l1.2-4A8 8 0 1 1 8.2 18.9z"/><path d="M9.5 8.5c0 3 3 6 6 6l1-1.5-2-1-1 .8c-.9-.4-1.7-1.2-2.1-2.1l.8-1-1-2z"/>',
            ],
        ], fn ($social) => $social['url']);
    @endphp

    {{-- Banner --}}
    <section class="bg-brand/10">
        <div class="container-page py-8 sm:py-10">
            <nav aria-label="Breadcrumb" class="animate-fade-up text-xs text-muted">
                <a href="{{ route('home') }}" class="transition-colors hover:text-brand-dark">Beranda</a>
                <span aria-hidden="true" class="mx-1">/</span>
                <span class="font-medium text-ink">Tentang Kami</span>
            </nav>

            <h1 class="animate-fade-up mt-3 text-2xl font-bold sm:text-3xl" style="animation-delay: 100ms">Tentang AromaLoka</h1>
            <p class="animate-fade-up mt-1 text-sm text-muted sm:text-base" style="animation-delay: 200ms">
                Parfum lokal dengan ukuran pas untuk dipakai setiap hari.
            </p>
        </div>
    </section>

    {{-- Cerita kami --}}
    <section class="container-page py-10 sm:py-14 lg:py-16">
        <div class="grid items-center gap-8 md:grid-cols-2 md:gap-12">
            <div class="reveal">
                <p class="text-xs font-bold uppercase tracking-wider text-accent-dark">Cerita Kami</p>
                <h2 class="mt-2 text-2xl font-bold sm:text-3xl">Dari aroma lokal untuk hari-harimu</h2>

                <p class="mt-4 text-sm leading-relaxed text-muted sm:text-base">
                    AromaLoka hadir untuk membantu kamu menemukan wangi yang pas untuk keseharian. Setiap parfum menghadirkan
                    kombinasi aroma pilihan, seperti floral, woody, citrus, hingga musk &amp; amber.
                </p>
                <p class="mt-3 text-sm leading-relaxed text-muted sm:text-base">
                    Tersedia dalam ukuran {{ $sizesText }}, jadi kamu bebas mencoba dulu sebelum menentukan favorit.
                </p>
            </div>

            <div class="reveal" style="transition-delay: 120ms">
                <div class="flex aspect-4/3 items-center justify-center overflow-hidden rounded-2xl bg-linear-to-br from-brand/25 to-brand/5">
                    @if ($hasPhoto)
                        <img src="{{ asset('images/about.jpg') }}" alt="Parfum AromaLoka"
                             class="h-full w-full object-cover transition duration-700 hover:scale-105">
                    @else
                        <svg class="animate-float h-24 w-24 text-brand-dark/40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 3h6v3H9zM8 6h8l1 4v9a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2v-9z"/>
                        </svg>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Kenapa AromaLoka --}}
    <section class="container-page pb-10 sm:pb-14">
        <h2 class="reveal text-center text-xl font-bold text-brand-dark sm:text-2xl">Kenapa AromaLoka?</h2>

        <div class="mt-6 grid gap-4 sm:grid-cols-3">
            @foreach ($values as [$title, $text, $tint])
                <div class="reveal rounded-xl p-5 shadow-sm {{ $tint }}" style="transition-delay: {{ $loop->index * 90 }}ms">
                    <h3 class="text-base font-bold">{{ $title }}</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-gray-600">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Cara belanja --}}
    <section class="container-page pb-10 sm:pb-14">
        <h2 class="reveal text-center text-xl font-bold text-brand-dark sm:text-2xl">Cara Belanja</h2>

        <ol class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($steps as [$title, $text, $tint])
                <li class="reveal rounded-xl p-5 shadow-sm {{ $tint }}" style="transition-delay: {{ $loop->index * 90 }}ms">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-dark text-sm font-bold text-white">{{ $loop->iteration }}</span>
                    <h3 class="mt-3 text-base font-bold">{{ $title }}</h3>
                    <p class="mt-1 text-sm leading-relaxed text-gray-600">{{ $text }}</p>
                </li>
            @endforeach
        </ol>
    </section>

    {{-- FAQ --}}
    <section class="container-page pb-10 sm:pb-14">
        <h2 class="reveal text-center text-xl font-bold text-brand-dark sm:text-2xl">Pertanyaan yang Sering Diajukan</h2>

        <div class="mx-auto mt-6 max-w-2xl space-y-3" x-data="{ open: null }">
            @foreach ($faqs as $i => [$question, $answer])
                <div class="reveal overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-100">
                    <button type="button" @click="open = open === {{ $i }} ? null : {{ $i }}"
                            :aria-expanded="open === {{ $i }}"
                            class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-sm font-semibold transition hover:bg-gray-50 sm:text-base">
                        {{ $question }}
                        <svg class="h-5 w-5 shrink-0 text-brand-dark transition-transform duration-200"
                             :class="open === {{ $i }} ? 'rotate-180' : ''"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                    </button>

                    <div x-show="open === {{ $i }}" x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0">
                        <p class="px-5 pb-4 text-sm leading-relaxed text-muted">{{ $answer }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Kontak dan media sosial --}}
    <section class="container-page pb-12 sm:pb-16">
        <div class="reveal flex flex-col gap-5 rounded-2xl bg-linear-to-r from-brand-dark to-brand p-6 text-white sm:p-8 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-xl font-bold">AromaLoka</h2>
                <p class="mt-1 text-sm text-white/95">Info produk baru dan promo.</p>
                @if ($instagram)
                    <p class="mt-1 text-sm font-semibold">&#64;{{ $instagram }}</p>
                @endif
            </div>

            <div class="flex flex-wrap gap-2.5">
                @forelse ($socials as $social)
                    <a href="{{ $social['url'] }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-ink shadow-sm transition hover:-translate-y-0.5 hover:shadow-md active:scale-95">
                        <svg class="h-4 w-4 {{ $social['color'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $social['icon'] !!}</svg>
                        {{ $social['label'] }}
                    </a>
                @empty
                    <x-button :href="route('products.index')">Lihat Katalog</x-button>
                @endforelse
            </div>
        </div>
    </section>
@endsection