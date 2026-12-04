@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    {{-- Hero --}}
    <section class="relative overflow-hidden bg-linear-to-r from-brand-dark to-brand">
        <div
            class="animate-float pointer-events-none absolute -right-20 -top-24 h-72 w-72 rounded-full bg-white/10 blur-2xl">
        </div>
        <div class="animate-float pointer-events-none absolute -bottom-24 left-1/3 h-56 w-56 rounded-full bg-accent/20 blur-3xl"
            style="animation-delay: -3s"></div>

        <div class="container-page relative grid items-center gap-10 py-12 sm:py-16 md:grid-cols-2 lg:py-24">
            <div class="text-center text-white md:text-left">
                <h1 class="animate-fade-up text-3xl font-bold leading-tight sm:text-4xl lg:text-5xl">
                    Wewangian Lokal, Ukuran Pas untuk Sehari-hari
                </h1>
                <p class="animate-fade-up mx-auto mt-4 max-w-md text-base text-white/95 sm:text-lg md:mx-0"
                    style="animation-delay: 150ms">
                    Parfum lokal 30 ml, 50 ml, dan 100 ml dengan kualitas premium dan harga yang masuk akal untuk cara
                    hidupmu.
                </p>
                <div class="animate-fade-up mt-8" style="animation-delay: 300ms">
                    <x-button :href="url('/produk')">
                        Belanja Sekarang
                        <svg class="ml-2 h-4 w-4 transition-transform duration-200 group-hover:translate-x-1" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </x-button>
                </div>
            </div>

            {{-- Placeholder foto hero. Ganti dengan tag img yang memakai file public/images/hero.jpg --}}
            <div class="animate-fade-up" style="animation-delay: 200ms">
                <div class="flex aspect-16/10 items-center justify-center rounded-2xl bg-white/15 backdrop-blur-sm">
                    <img src="{{ asset('images/hero.jpg') }}" alt="Hero Image"
                        class="h-full w-full object-cover rounded-2xl" />
                    {{-- <svg class="animate-float h-20 w-20 text-white/60 sm:h-24 sm:w-24" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 3h6v3H9zM8 6h8l1 4v9a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2v-9z" />
                    </svg> --}}
                </div>
            </div>
        </div>
    </section>

    {{-- Kategori Aroma --}}
    <section class="container-page py-10 sm:py-12 lg:py-16">
        <h2 class="reveal text-lg font-bold sm:text-xl">Kategori Aroma</h2>
        <div class="mt-6 grid grid-cols-4 gap-3 sm:gap-6">
            @foreach ([['Floral', 'floral', 'bg-rose-200'], ['Woody', 'woody', 'bg-earth/70'], ['Citrus', 'citrus', 'bg-accent'], ['Musk & Amber', 'musk_amber', 'bg-stone-400']] as [$label, $slug, $color])
                <a href="{{ url('/produk?aroma=' . $slug) }}" class="reveal group flex flex-col items-center gap-2"
                    style="transition-delay: {{ $loop->index * 90 }}ms">
                    <span
                        class="h-14 w-14 overflow-hidden rounded-full {{ $color }} ring-2 ring-transparent transition duration-300 group-hover:scale-110 group-hover:ring-brand-dark group-active:scale-95 sm:h-20 sm:w-20 lg:h-24 lg:w-24">
                        <img src="{{ asset('images/categories/' . $slug . '.jpg') }}" alt="Aroma {{ $label }}"
                            loading="lazy" class="h-full w-full object-cover" />
                    </span>
                    <span class="text-center text-xs font-medium sm:text-sm">{{ $label }}</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Produk Unggulan --}}
    <section class="container-page pb-14 sm:pb-16 lg:pb-20">
        <div class="reveal flex items-end justify-between">
            <h2 class="text-lg font-bold sm:text-xl">Produk Unggulan</h2>
            <a href="{{ url('/produk') }}" class="text-sm font-semibold text-brand-dark hover:underline">Lihat semua</a>
        </div>
        <div class="mt-6 grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3 lg:gap-6">
            @foreach ($featured as $product)
                <div class="reveal" style="transition-delay: {{ min($loop->index, 5) * 70 }}ms">
                    <x-product-card :product="$product" />
                </div>
            @endforeach
        </div>
    </section>
@endsection
