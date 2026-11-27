@php
    $cartCount = collect(session('cart', []))->sum();
    $links = [
        ['Beranda', route('home'), request()->routeIs('home')],
        ['Katalog', url('/produk'), request()->is('produk*')],
        ['Lacak Pesanan', url('/lacak'), request()->is('lacak*')],
        ['Tentang Kami', url('/tentang-kami'), request()->is('tentang-kami')],
    ];
@endphp

<header class="sticky top-0 z-40 border-b border-gray-100 bg-white/95 backdrop-blur-sm transition-shadow duration-300"
    :class="scrolled ? 'shadow-sm' : ''" x-data="{ menu: false, search: false, scrolled: false }" @scroll.window="scrolled = window.scrollY > 8"
    @keydown.escape.window="menu = false; search = false">
    <div class="container-page flex h-16 items-center justify-between">
        <a href="{{ route('home') }}" class="text-xl font-bold transition active:scale-95">
            <span class="text-brand-dark">Aroma</span><span class="text-accent">Loka</span>
        </a>

        <nav class="hidden items-center gap-8 text-sm font-medium md:flex">
            @foreach ($links as [$label, $href, $active])
                <a href="{{ $href }}"
                    class="relative py-1 transition-colors after:absolute after:-bottom-0.5 after:left-0 after:h-0.5 after:w-full after:origin-left after:bg-brand-dark after:transition-transform after:duration-300 hover:after:scale-x-100
                          {{ $active ? 'font-semibold text-brand-dark after:scale-x-100' : 'text-ink hover:text-brand-dark after:scale-x-0' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-1">
            <button type="button" @click="search = !search; if (search) $nextTick(() => $refs.q.focus())"
                :aria-expanded="search" aria-label="Cari"
                class="flex h-10 w-10 items-center justify-center rounded-full text-ink transition hover:bg-gray-100 hover:text-brand-dark active:scale-90">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-3.5-3.5" />
                </svg>
            </button>

            <a href="{{ url('/keranjang') }}" aria-label="Keranjang"
                class="relative flex h-10 w-10 items-center justify-center rounded-full text-ink transition hover:bg-gray-100 hover:text-brand-dark active:scale-90">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 4h2l2.2 9.5a1 1 0 0 0 1 .8h8.3a1 1 0 0 0 1-.8L19 7H6" />
                    <circle cx="9" cy="19" r="1.3" />
                    <circle cx="17" cy="19" r="1.3" />
                </svg>
                @if ($cartCount > 0)
                    <span
                        class="animate-pop absolute right-0 top-0 flex h-4 min-w-4 items-center justify-center rounded-full bg-accent px-1 text-[10px] font-bold text-ink">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>

            <button type="button" @click="menu = !menu" :aria-expanded="menu" aria-label="Menu"
                class="flex h-10 w-10 items-center justify-center rounded-full text-ink transition hover:bg-gray-100 active:scale-90 md:hidden">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round">
                    <path x-show="!menu" d="M4 7h16M4 12h16M4 17h16" />
                    <path x-show="menu" x-cloak d="M6 6l12 12M18 6 6 18" />
                </svg>
            </button>
        </div>
    </div>

    <form x-show="search" x-cloak action="{{ url('/produk') }}" method="GET"
        x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
        class="border-t border-gray-100 bg-white">
        <div class="container-page py-3">
            <input x-ref="q" type="text" name="q" placeholder="Cari aroma…"
                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm transition focus:border-brand-dark focus:outline-hidden focus:ring-1 focus:ring-brand-dark">
        </div>
    </form>

    <nav x-show="menu" x-cloak x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2" class="border-t border-gray-100 bg-white md:hidden">
        <div class="container-page flex flex-col divide-y divide-gray-100 py-1 text-sm font-medium">
            @foreach ($links as [$label, $href, $active])
                <a href="{{ $href }}"
                    class="py-3 transition-colors {{ $active ? 'font-semibold text-brand-dark' : 'text-ink hover:text-brand-dark' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </nav>
</header>
