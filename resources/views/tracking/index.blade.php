@extends('layouts.app')

@section('title', 'Lacak Pesanan')

@section('content')
    @php
        $input =
            'mt-1.5 w-full rounded-lg border px-3.5 py-2.5 text-sm transition placeholder:text-gray-400 focus:border-brand-dark focus:outline-hidden focus:ring-1 focus:ring-brand-dark';
        $border = $errors->any() ? 'border-red-400' : 'border-gray-300';
    @endphp

    <div class="container-page py-8 sm:py-10 lg:py-14">
        <div class="mx-auto max-w-md">
            <div class="text-center">
                <span
                    class="animate-pop mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-brand/15 text-brand-dark">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3 4 7v10l8 4 8-4V7z" />
                        <path d="m4 7 8 4 8-4M12 11v10" />
                    </svg>
                </span>
                <h1 class="animate-fade-up mt-4 text-2xl font-bold sm:text-3xl" style="animation-delay: 100ms">Lacak Pesanan
                </h1>
                <p class="animate-fade-up mt-2 text-sm text-muted sm:text-base" style="animation-delay: 200ms">
                    Masukkan nomor pesanan dan email atau nomor HP yang kamu pakai saat checkout.
                </p>
            </div>

            <form method="POST" action="{{ route('tracking.lookup') }}" x-data="{ submitting: false }" @submit="submitting = true"
                class="animate-fade-up mt-6 space-y-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm"
                style="animation-delay: 300ms">
                @csrf

                @if ($errors->any())
                    <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div>
                    <label for="order_number" class="text-sm font-semibold">Nomor Pesanan</label>
                    <input id="order_number" type="text" name="order_number" value="{{ old('order_number') }}"
                        placeholder="AL-20261130-0001" autocomplete="off" autocapitalize="characters"
                        class="{{ $input }} {{ $border }}">
                </div>

                <div>
                    <label for="contact" class="text-sm font-semibold">Email atau Nomor HP</label>
                    <input id="contact" type="text" name="contact" value="{{ old('contact') }}"
                        placeholder="nama@email.com atau 08xxxxxxxxxx" autocomplete="off"
                        class="{{ $input }} {{ $border }}">
                </div>

                <button type="submit" :disabled="submitting"
                    class="w-full rounded-lg bg-brand-dark px-5 py-3 text-sm font-semibold text-white transition duration-200 hover:-translate-y-0.5 hover:shadow-md active:translate-y-0 active:scale-95 disabled:cursor-not-allowed disabled:opacity-60 disabled:hover:translate-y-0 disabled:hover:shadow-none">
                    <span x-text="submitting ? 'Mencari…' : 'Lacak Pesanan'"></span>
                </button>

                <p class="text-center text-xs text-muted">
                    Nomor pesanan ada di halaman setelah checkout dan di email konfirmasi.
                </p>
            </form>
        </div>
    </div>
@endsection
