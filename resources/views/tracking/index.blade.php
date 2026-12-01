@extends('layouts.app')

@section('title', 'Lacak Pesanan')

@section('content')
    <div class="container-page py-8 sm:py-10 lg:py-12">
        <div class="mx-auto max-w-4xl">
            <h1 class="animate-fade-up text-2xl font-bold sm:text-3xl">Lacak Pesanan</h1>
            <p class="animate-fade-up mt-1 text-sm text-muted" style="animation-delay: 100ms">
                Masukkan nomor pesanan dan email atau nomor HP untuk melihat posisi paketmu.
            </p>

            <div class="animate-fade-up mt-5" style="animation-delay: 200ms">
                @include('tracking._form')
            </div>

            <div class="animate-fade-up mt-8 rounded-xl border border-dashed border-gray-300 px-6 py-14 text-center"
                style="animation-delay: 300ms">
                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3 4 7v10l8 4 8-4V7z" />
                    <path d="m4 7 8 4 8-4M12 11v10" />
                </svg>
                <h2 class="mt-4 text-lg font-bold">Posisi paketmu akan tampil di sini</h2>
                <p class="mt-1 text-sm text-muted">Nomor pesanan ada di halaman yang muncul setelah checkout dan pembayaran.
                </p>
            </div>
        </div>
    </div>
@endsection
