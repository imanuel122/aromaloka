@php
    $input =
        'w-full rounded-lg border px-3.5 py-2.5 text-sm transition placeholder:text-gray-400 focus:border-brand-dark focus:outline-hidden focus:ring-1 focus:ring-brand-dark';
    $border = $errors->any() ? 'border-red-400' : 'border-gray-300';
@endphp

<form method="POST" action="{{ route('tracking.lookup') }}" x-data="{ submitting: false }" @submit="submitting = true">
    @csrf

    <div class="grid gap-3 sm:grid-cols-[1.1fr_1fr_auto]">
        <div>
            <label for="order_number" class="sr-only">Nomor pesanan</label>
            <input id="order_number" type="text" name="order_number" value="{{ old('order_number', $prefill ?? '') }}"
                placeholder="Nomor pesanan, contoh AL-20261130-0001" autocomplete="off" autocapitalize="characters"
                class="{{ $input }} {{ $border }}">
        </div>

        <div>
            <label for="contact" class="sr-only">Email atau nomor HP</label>
            <input id="contact" type="text" name="contact" value="{{ old('contact') }}"
                placeholder="Email atau nomor HP saat checkout" autocomplete="off"
                class="{{ $input }} {{ $border }}">
        </div>

        <button type="submit" :disabled="submitting"
            class="rounded-lg bg-brand-dark px-6 py-2.5 text-sm font-semibold text-white transition duration-200 hover:-translate-y-0.5 hover:shadow-md active:translate-y-0 active:scale-95 disabled:cursor-not-allowed disabled:opacity-60 disabled:hover:translate-y-0 disabled:hover:shadow-none">
            <span x-text="submitting ? 'Mencari…' : 'Lacak'"></span>
        </button>
    </div>

    @if ($errors->any())
        <p class="mt-2 text-sm text-red-600" role="alert">{{ $errors->first() }}</p>
    @endif
</form>
