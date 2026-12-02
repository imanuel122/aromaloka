@php
    $items = [
        [
            'label' => 'Pesanan',
            'href' => route('admin.orders.index'),
            'active' => request()->routeIs('admin.orders.*'),
            'icon' => '<path d="M4 7l8-4 8 4v10l-8 4-8-4z"/><path d="m4 7 8 4 8-4M12 11v10"/>',
        ],
        [
            'label' => 'Produk',
            'href' => route('admin.products.index'),
            'active' => request()->routeIs('admin.products.*') || request()->routeIs('admin.variants.*'),
            'icon' => '<path d="M9 3h6v3H9zM8 6h8l1 4v9a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2v-9z"/>',
        ],
        [
            'label' => 'Tarif Pengiriman',
            'href' => route('admin.shipping.index'),
            'active' => request()->routeIs('admin.shipping.*'),
            'icon' =>
                '<path d="M3 7h11v9H3zM14 10h4l3 3v3h-7z"/><circle cx="7" cy="18" r="1.5"/><circle cx="17" cy="18" r="1.5"/>',
        ],
        [
            'label' => 'Dashboard',
            'href' => null,
            'active' => false,
            'icon' => '<path d="M4 20V10M10 20V4M16 20v-8M22 20H2"/>',
        ],
    ];
@endphp

<div class="flex h-14 shrink-0 items-center border-b border-gray-200 px-5">
    <a href="{{ route('admin.orders.index') }}" class="text-lg font-bold">
        <span class="text-brand-dark">Aroma</span><span class="text-accent">Loka</span>
        <span class="ml-1 text-xs font-semibold uppercase tracking-wider text-muted">Admin</span>
    </a>
</div>

<nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4 text-sm font-medium">
    @foreach ($items as $item)
        @if ($item['href'])
            <a href="{{ $item['href'] }}"
                class="flex items-center gap-3 rounded-lg px-3 py-2.5 transition {{ $item['active'] ? 'bg-brand/10 font-semibold text-brand-dark' : 'text-ink hover:bg-gray-100' }}">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">{!! $item['icon'] !!}</svg>
                {{ $item['label'] }}
            </a>
        @else
            <span class="flex cursor-not-allowed items-center gap-3 rounded-lg px-3 py-2.5 text-gray-400"
                title="Tersedia di tahap berikutnya">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $item['icon'] !!}</svg>
                {{ $item['label'] }}
                <span class="ml-auto rounded-full bg-gray-100 px-2 py-0.5 text-[10px] font-semibold">Segera</span>
            </span>
        @endif
    @endforeach
</nav>

<div class="shrink-0 space-y-3 border-t border-gray-200 p-4 text-sm">
    <a href="{{ route('home') }}" target="_blank" rel="noopener"
        class="flex items-center gap-2 font-medium text-brand-dark hover:underline">
        Lihat Toko
        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M7 17 17 7M8 7h9v9" />
        </svg>
    </a>

    <div class="min-w-0">
        <p class="truncate font-semibold">{{ auth()->user()->name }}</p>
        <p class="truncate text-xs text-muted">{{ auth()->user()->email }}</p>
    </div>

    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit"
            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm font-semibold transition hover:border-red-300 hover:text-red-600 active:scale-95">
            Keluar
        </button>
    </form>
</div>
