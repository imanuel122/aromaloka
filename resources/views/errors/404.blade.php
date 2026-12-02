@extends('errors.layout')

@section('title', 'Halaman Tidak Ditemukan')
@section('code', '404')
@section('heading', 'Halaman tidak ditemukan')
@section('message', 'Alamat yang kamu buka tidak ada atau sudah dipindahkan.')

@section('extra')
    <a href="{{ url('/produk') }}"
        class="rounded-lg border border-brand-dark px-6 py-3 text-sm font-semibold text-brand-dark transition hover:bg-brand-dark hover:text-white active:scale-95">
        Lihat Katalog
    </a>
@endsection
