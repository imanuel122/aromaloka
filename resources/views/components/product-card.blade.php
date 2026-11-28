@props(['product', 'size' => null])

@php
    $active = $product->variants->where('is_active', true);
    $picked = $size ? $active->firstWhere('size_ml', (int) $size) : null;
    $price = $picked ? $picked->price : $active->min('price');
    $sizeText = $picked
        ? $picked->label
        : ($active->isEmpty()
            ? ''
            : $active->pluck('size_ml')->sort()->implode(' / ') . ' ml');

    // Stok: total semua ukuran, atau stok ukuran yang sedang difilter
    $hasStock = $active->isNotEmpty();
    $stock = $picked ? (int) $picked->stock : (int) $active->sum('stock');
    $lowLimit = $picked ? 5 : 15;

    if ($stock < 1) {
        $stockText = 'Stok habis';
        $stockClass = 'text-red-600';
    } elseif ($stock <= $lowLimit) {
        $stockText = "Sisa {$stock} botol";
        $stockClass = 'text-accent-dark';
    } else {
        $stockText = "Stok {$stock} botol";
        $stockClass = 'text-brand-dark';
    }
@endphp

<a href="{{ url('/produk/' . $product->slug) }}"
    class="group block h-full overflow-hidden rounded-xl border border-gray-200 bg-white transition duration-300 hover:-translate-y-1 hover:shadow-lg active:scale-98">
    <div
        class="relative flex aspect-video items-center justify-center overflow-hidden bg-linear-to-br from-brand/25 to-brand/5">
        @if ($product->image)
            <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}"
                class="h-full w-full object-cover transition duration-500 group-hover:scale-105 {{ $hasStock && $stock < 1 ? 'opacity-60 grayscale' : '' }}">
        @else
            <svg class="h-12 w-12 text-brand-dark/40 transition duration-500 group-hover:-rotate-6 group-hover:scale-110"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M9 3h6v3H9zM8 6h8l1 4v9a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2v-9z" />
            </svg>
        @endif

        @if ($hasStock && $stock < 1)
            <span
                class="absolute left-2 top-2 rounded-full bg-ink/85 px-2.5 py-1 text-[11px] font-semibold text-white">Habis</span>
        @endif
    </div>

    <div class="p-3 sm:p-4">
        <h3 class="text-sm font-semibold text-ink sm:text-base">{{ $product->name }}</h3>
        <p class="text-xs text-muted sm:text-sm">{{ $product->aroma_label }}@if ($sizeText)
                · {{ $sizeText }}
            @endif
        </p>

        @if ($price)
            <p class="mt-1 text-sm font-bold text-accent-dark sm:text-base">
                @unless ($picked)
                    <span class="text-xs font-normal text-muted">Mulai</span>
                @endunless
                Rp {{ number_format($price, 0, ',', '.') }}
            </p>
        @endif

        @if ($hasStock)
            <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium sm:text-sm {{ $stockClass }}">
                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current"></span>
                {{ $stockText }}
            </p>
        @endif
    </div>
</a>
