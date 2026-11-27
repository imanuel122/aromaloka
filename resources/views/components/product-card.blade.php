@props(['product'])

<a href="{{ url('/produk/' . $product->slug) }}"
    class="group block h-full overflow-hidden rounded-xl border border-gray-200 bg-white transition duration-300 hover:-translate-y-1 hover:shadow-lg active:scale-98">
    <div class="flex aspect-4/3 items-center justify-center overflow-hidden bg-linear-to-br from-brand/25 to-brand/5">
        @if ($product->image)
            <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}"
                class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        @else
            <svg class="h-14 w-14 text-brand-dark/40 transition duration-500 group-hover:-rotate-6 group-hover:scale-110"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M9 3h6v3H9zM8 6h8l1 4v9a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2v-9z" />
            </svg>
        @endif
    </div>
    <div class="p-3 sm:p-4">
        <h3 class="text-sm font-semibold text-ink sm:text-base">{{ $product->name }}</h3>
        <p class="text-xs text-muted sm:text-sm">{{ $product->aroma_label }}</p>
        <p class="mt-1 text-sm font-bold text-brand-dark">
            <span class="text-xs font-normal text-muted">Mulai</span>
            Rp {{ number_format($product->starting_price, 0, ',', '.') }}
        </p>
    </div>
</a>
