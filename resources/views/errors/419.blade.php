@extends('errors.layout')

@section('title', 'Sesi Berakhir')
@section('code', '419')
@section('heading', 'Sesi halaman sudah berakhir')
@section('message', 'Halaman terlalu lama terbuka. Kembali, muat ulang halamannya, lalu coba lagi.')

@section('extra')
    <button type="button" onclick="history.back()"
        class="rounded-lg border border-brand-dark px-6 py-3 text-sm font-semibold text-brand-dark transition hover:bg-brand-dark hover:text-white active:scale-95">
        Kembali
    </button>
@endsection
