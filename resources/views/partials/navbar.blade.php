@php
    $cartCount = collect(session('cart', []))->sum();
    $links = [
        ['Beranda', route('home'), request()->routeIs('home')],
        ['Katalog', url('/produk'), request()->is('produk*')],
        ['Lacak Pesanan', url('/lacak'), request()->is('lacak*')],
        ['Tentang Kami', url('/tentang-kami'), request()->is('tentang-kami')],
    ];
@endphp

<header class="sticky top-0 z-40 border-b border-gray-100 bg-white/95 backdrop-blur-sm" x-data="{ menu: false, search: false }">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4">
        <a href="{{ route('home') }}" class="text-xl font-bold">
            <span class="text-brand-dark">Aroma</span><span class="text-accent">Loka</span>
        </a>

        <nav class="hidden items-center gap-8 text-sm font-medium md:flex">
            @foreach ($links as [$label, $href, $active])
                <a href="{{ $href }}"
                    class="{{ $active ? 'text-brand-dark font-semibold' : 'text-ink hover:text-brand-dark' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-4">
            <button type="button" @click="search = !search" aria-label="Cari" class="text-ink hover:text-brand-dark">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-3.5-3.5" />
                </svg>
            </button>

            <a href="{{ url('/keranjang') }}" aria-label="Keranjang" class="relative text-ink hover:text-brand-dark">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 4h2l2.2 9.5a1 1 0 0 0 1 .8h8.3a1 1 0 0 0 1-.8L19 7H6" />
                    <circle cx="9" cy="19" r="1.3" />
                    <circle cx="17" cy="19" r="1.3" />
                </svg>
                @if ($cartCount > 0)
                    <span
                        class="absolute -right-2 -top-2 flex h-4 min-w-4 items-center justify-center rounded-full bg-accent px-1 text-[10px] font-bold text-ink">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>

            <button type="button" @click="menu = !menu" aria-label="Menu" class="text-ink md:hidden">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round">
                    <path x-show="!menu" d="M4 7h16M4 12h16M4 17h16" />
                    <path x-show="menu" x-cloak d="M6 6l12 12M18 6 6 18" />
                </svg>
            </button>
        </div>
    </div>

    <form x-show="search" x-cloak action="{{ url('/produk') }}" method="GET"
        class="border-t border-gray-100 bg-white">
        <div class="mx-auto max-w-6xl px-4 py-3">
            <input type="text" name="q" placeholder="Cari aroma…"
                class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-brand-dark focus:outline-hidden focus:ring-1 focus:ring-brand-dark">
        </div>
    </form>

    <nav x-show="menu" x-cloak class="border-t border-gray-100 bg-white md:hidden">
        <div class="mx-auto flex max-w-6xl flex-col px-4 py-2 text-sm font-medium">
            @foreach ($links as [$label, $href, $active])
                <a href="{{ $href }}"
                    class="py-2 {{ $active ? 'text-brand-dark font-semibold' : 'text-ink' }}">{{ $label }}</a>
            @endforeach
        </div>
    </nav>
</header>
