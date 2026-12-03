<footer class="bg-green-900 text-white">
    <div class="container-page flex flex-col items-center gap-4 py-8 text-center">
        <p class="text-xl font-bold">Aroma<span class="text-accent">Loka</span></p>

        <nav class="flex flex-wrap justify-center gap-x-6 gap-y-2 text-sm text-white/80">
            <a href="{{ route('products.index') }}" class="transition-colors hover:text-white">Katalog</a>
            <a href="{{ route('tracking.index') }}" class="transition-colors hover:text-white">Lacak Pesanan</a>
            <a href="{{ route('pages.about') }}" class="transition-colors hover:text-white">Tentang Kami</a>
        </nav>

        <p class="text-xs text-white/70">&copy; {{ date('Y') }} AromaLoka. Semua hak dilindungi.</p>
    </div>
</footer>
