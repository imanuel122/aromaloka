<footer class="border-t border-gray-100 bg-white">
    <div
        class="container-page flex flex-col items-center gap-4 py-8 text-center text-sm text-muted md:flex-row md:justify-between md:text-left">
        <p class="font-bold">
            <span class="text-brand-dark">Aroma</span><span class="text-accent">Loka</span>
            <span class="ml-2 font-normal">Wewangian lokal, ukuran pas.</span>
        </p>
        <nav class="flex flex-wrap justify-center gap-x-5 gap-y-2">
            <a href="{{ url('/produk') }}" class="transition-colors hover:text-brand-dark">Katalog</a>
            <a href="{{ url('/lacak') }}" class="transition-colors hover:text-brand-dark">Lacak Pesanan</a>
            <a href="{{ url('/tentang-kami') }}" class="transition-colors hover:text-brand-dark">Tentang Kami</a>
        </nav>
        <p>&copy; {{ date('Y') }} AromaLoka</p>
    </div>
</footer>
