@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
    @php
        $whatsapp = config('store.whatsapp');
        $instagram = config('store.instagram');
        $hours = \App\Models\Order::PAYMENT_WINDOW_HOURS;

        $values = [
            [
                'Aroma Lokal',
                'Aroma yang dekat dengan keseharian kita: bunga, kayu, jeruk, hingga musk dan amber.',
                '<path d="M12 21c-4-3-7-6-7-10a7 7 0 0 1 14 0c0 4-3 7-7 10z"/><circle cx="12" cy="11" r="2.5"/>',
            ],
            [
                'Ukuran Pas',
                'Tersedia 30 ml, 50 ml, dan 100 ml. Coba dulu yang kecil, atau langsung pilih ukuran favoritmu.',
                '<path d="M9 3h6v3H9zM8 6h8l1 4v9a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2v-9z"/>',
            ],
            [
                'Harga Masuk Akal',
                'Kualitas yang terasa premium dengan harga yang ramah untuk dipakai setiap hari.',
                '<circle cx="12" cy="12" r="9"/><path d="M9.5 9.5c0-1 1-1.8 2.5-1.8s2.5.8 2.5 1.8-1 1.6-2.5 2-2.5 1-2.5 2.1 1 1.8 2.5 1.8 2.5-.8 2.5-1.8M12 6.5v1.2M12 16.3v1.2"/>',
            ],
        ];

        $steps = [
            ['Pilih aroma', 'Jelajahi katalog, saring berdasarkan aroma, ukuran, atau harga.'],
            ['Checkout tanpa akun', 'Isi data penerima, pilih kurir, dan ongkos kirim terhitung otomatis.'],
            ['Bayar', 'Transfer bank, e-wallet, atau QRIS lewat Midtrans.'],
            ['Lacak pesanan', 'Pantau posisi paketmu kapan saja dengan nomor pesanan.'],
        ];

        $faqs = [
            [
                'Apakah harus punya akun untuk berbelanja?',
                'Tidak. Kamu bisa langsung checkout. Untuk melacak pesanan, cukup isi nomor pesanan dan email atau nomor HP yang dipakai saat checkout.',
            ],
            [
                'Metode pembayaran apa saja yang tersedia?',
                'Transfer bank (virtual account), e-wallet, dan QRIS. Kamu memilih metodenya saat konfirmasi pembayaran, diproses lewat Midtrans.',
            ],
            [
                'Bagaimana ongkos kirim dihitung?',
                'Berdasarkan provinsi tujuan dan berat pesanan: tarif per kilogram, dibulatkan ke atas, minimal 1 kg. Kurir yang tersedia: JNT, JNE, dan SiCepat dengan tarif yang sama.',
            ],
            [
                'Berapa lama batas waktu pembayaran?',
                "{$hours} jam sejak pesanan dibuat. Setelah itu pesanan kedaluwarsa dan stoknya dikembalikan.",
            ],
            [
                'Bagaimana cara mengecek resi?',
                'Buka menu Lacak Pesanan. Nomor resi muncul setelah pesanan dikirim, dan bisa dicek juga di situs kurir lewat tautan di halaman itu.',
            ],
        ];
    @endphp

    {{-- Hero --}}
    <section class="relative overflow-hidden bg-linear-to-r from-brand-dark to-brand">
        <div
            class="animate-float pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full bg-white/10 blur-2xl">
        </div>

        <div class="container-page relative py-12 text-center text-white sm:py-16 lg:py-20">
            <h1 class="animate-fade-up text-3xl font-bold sm:text-4xl lg:text-5xl">Tentang AromaLoka</h1>
            <p class="animate-fade-up mx-auto mt-4 max-w-xl text-base text-white/95 sm:text-lg"
                style="animation-delay: 150ms">
                Wewangian lokal, ukuran pas untuk sehari-hari.
            </p>
        </div>
    </section>

    {{-- Cerita --}}
    <section class="container-page py-10 sm:py-14">
        <div class="reveal mx-auto max-w-2xl text-center">
            <h2 class="text-xl font-bold sm:text-2xl">Cerita Kami</h2>
            <p class="mt-3 text-sm leading-relaxed text-muted sm:text-base">
                AromaLoka adalah toko parfum lokal yang hadir untuk membuat memakai wewangian terasa mudah dan terjangkau.
                Kami menyediakan pilihan aroma dalam ukuran 30 ml, 50 ml, dan 100 ml, sehingga kamu bebas mencoba sebelum
                menentukan favorit, tanpa harus berkomitmen pada botol besar.
            </p>
        </div>

        <div class="mt-8 grid gap-4 sm:grid-cols-3">
            @foreach ($values as [$title, $text, $icon])
                <div class="reveal rounded-xl border border-gray-200 bg-white p-5 text-center"
                    style="transition-delay: {{ $loop->index * 90 }}ms">
                    <span
                        class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-brand/10 text-brand-dark">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round">{!! $icon !!}</svg>
                    </span>
                    <h3 class="mt-3 text-base font-bold">{{ $title }}</h3>
                    <p class="mt-1 text-sm text-muted">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Cara belanja --}}
    <section class="bg-sand">
        <div class="container-page py-10 sm:py-14">
            <h2 class="reveal text-center text-xl font-bold sm:text-2xl">Cara Belanja</h2>

            <ol class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($steps as [$title, $text])
                    <li class="reveal flex gap-4 rounded-xl bg-white p-5 lg:block"
                        style="transition-delay: {{ $loop->index * 90 }}ms">
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-accent-dark text-sm font-bold text-white">{{ $loop->iteration }}</span>
                        <div class="lg:mt-3">
                            <h3 class="text-sm font-bold sm:text-base">{{ $title }}</h3>
                            <p class="mt-1 text-sm text-muted">{{ $text }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="container-page py-10 sm:py-14">
        <h2 class="reveal text-center text-xl font-bold sm:text-2xl">Pertanyaan yang Sering Diajukan</h2>

        <div class="mx-auto mt-6 max-w-2xl space-y-3" x-data="{ open: null }">
            @foreach ($faqs as $i => [$question, $answer])
                <div class="reveal overflow-hidden rounded-xl border border-gray-200 bg-white">
                    <button type="button" @click="open = open === {{ $i }} ? null : {{ $i }}"
                        :aria-expanded="open === {{ $i }}"
                        class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-sm font-semibold transition hover:bg-gray-50 sm:text-base">
                        {{ $question }}
                        <svg class="h-5 w-5 shrink-0 text-brand-dark transition-transform duration-200"
                            :class="open === {{ $i }} ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>
                    <div x-show="open === {{ $i }}" x-cloak x-collapse.duration.200ms>
                        <p class="px-5 pb-4 text-sm leading-relaxed text-muted">{{ $answer }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Kontak --}}
    <section class="container-page pb-14 sm:pb-20">
        <div
            class="reveal mx-auto max-w-2xl rounded-2xl bg-linear-to-r from-brand-dark to-brand p-6 text-center text-white sm:p-8">
            <h2 class="text-xl font-bold sm:text-2xl">Ada pertanyaan?</h2>
            <p class="mt-2 text-sm text-white/95 sm:text-base">Hubungi kami, kami senang membantumu memilih aroma yang pas.
            </p>

            <div class="mt-5 flex flex-col justify-center gap-3 sm:flex-row">
                @if ($whatsapp)
                    <x-button target="_blank" rel="noopener" :href="'https://wa.me/' . $whatsapp . '?text=' . rawurlencode('Halo AromaLoka, saya ingin bertanya.')">
                        Chat WhatsApp
                    </x-button>
                @endif

                @if ($instagram)
                    <a href="https://instagram.com/{{ $instagram }}" target="_blank" rel="noopener"
                        class="inline-flex items-center justify-center rounded-lg border border-white/70 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10 active:scale-95">
                        Instagram &#64;{{ $instagram }}
                    </a>
                @endif

                @unless ($whatsapp || $instagram)
                    <x-button :href="route('products.index')">Lihat Katalog</x-button>
                @endunless
            </div>
        </div>
    </section>
@endsection
