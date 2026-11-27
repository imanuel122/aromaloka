@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    {{-- Hero --}}
    <section class="bg-linear-to-r from-brand-dark to-brand">
        <div class="mx-auto grid max-w-6xl items-center gap-8 px-4 py-14 md:grid-cols-2 md:py-20">
            <div class="text-white">
                <h1 class="text-3xl font-bold leading-tight md:text-4xl">
                    Wewangian Lokal, Ukuran Pas untuk Sehari-hari
                </h1>
                <p class="mt-4 max-w-md text-base text-white/95">
                    Parfum lokal 30 ml, 50 ml, dan 100 ml dengan kualitas premium dan harga yang masuk akal untuk cara
                    hidupmu.
                </p>
                <x-button :href="url('/produk')" class="mt-8">Belanja Sekarang</x-button>
            </div>

            {{-- Placeholder foto hero. Ganti dengan tag img yang memakai file public/images/hero.jpg --}}
            <div class="flex aspect-16/10 items-center justify-center rounded-2xl bg-white/15">
                <svg class="h-20 w-20 text-white/60" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 3h6v3H9zM8 6h8l1 4v9a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2v-9z" />
                </svg>
            </div>
        </div>
    </section>

    {{-- Kategori Aroma --}}
    <section class="mx-auto max-w-6xl px-4 py-12">
        <h2 class="text-lg font-bold">Kategori Aroma</h2>
        <div class="mt-6 grid grid-cols-4 gap-4">
            @foreach ([['Floral', 'floral', 'bg-rose-200'], ['Woody', 'woody', 'bg-earth/70'], ['Citrus', 'citrus', 'bg-accent'], ['Musk & Amber', 'musk_amber', 'bg-stone-400']] as [$label, $slug, $color])
                <a href="{{ url('/produk?aroma=' . $slug) }}" class="group flex flex-col items-center gap-2">
                    <span
                        class="h-16 w-16 rounded-full {{ $color }} ring-2 ring-transparent transition group-hover:ring-brand-dark md:h-20 md:w-20"></span>
                    <span class="text-center text-xs font-medium md:text-sm">{{ $label }}</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Produk Unggulan --}}
    <section class="mx-auto max-w-6xl px-4 pb-16">
        <div class="flex items-end justify-between">
            <h2 class="text-lg font-bold">Produk Unggulan</h2>
            <a href="{{ url('/produk') }}" class="text-sm font-semibold text-brand-dark hover:underline">Lihat semua</a>
        </div>
        <div class="mt-6 grid grid-cols-2 gap-4 md:grid-cols-3 md:gap-6">
            @foreach ($featured as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>
@endsection
