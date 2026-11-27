<footer class="border-t border-gray-100 bg-white">
    <div
        class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-3 px-4 py-8 text-sm text-muted md:flex-row">
        <p class="font-bold">
            <span class="text-brand-dark">Aroma</span><span class="text-accent">Loka</span>
            <span class="ml-2 font-normal">Wewangian lokal, ukuran pas.</span>
        </p>
        <nav class="flex gap-5">
            <a href="{{ url('/produk') }}" class="hover:text-brand-dark">Katalog</a>
            <a href="{{ url('/lacak') }}" class="hover:text-brand-dark">Lacak Pesanan</a>
            <a href="{{ url('/tentang-kami') }}" class="hover:text-brand-dark">Tentang Kami</a>
        </nav>
        <p>&copy; {{ date('Y') }} AromaLoka</p>
    </div>
</footer>
