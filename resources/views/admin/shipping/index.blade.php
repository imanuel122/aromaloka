@extends('layouts.admin')

@section('title', 'Tarif Pengiriman')

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="animate-fade-up rounded-xl border border-gray-200 bg-white p-5">
            <h2 class="text-base font-bold">Tarif per Kilogram</h2>
            <p class="mt-1 text-sm text-muted">
                Ongkos kirim = tarif provinsi × berat dalam kilogram (dibulatkan ke atas, minimal 1 kg).
                Contoh: tarif Rp 12.000 dengan berat 1.500 gram dihitung 2 kg, jadi Rp 24.000.
                Provinsi yang dinonaktifkan tidak muncul di pilihan checkout.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.shipping.update') }}" x-data="{ q: '', submitting: false }" @submit="submitting = true"
            class="mt-4">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                    Ada tarif yang belum valid: {{ $errors->first() }}
                </div>
            @endif

            <label for="q" class="sr-only">Cari provinsi</label>
            <input id="q" type="search" x-model="q" placeholder="Cari provinsi"
                class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm focus:border-brand-dark focus:outline-hidden focus:ring-1 focus:ring-brand-dark">

            <div class="mt-3 overflow-hidden rounded-xl border border-gray-200 bg-white">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-600">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Provinsi</th>
                            <th class="px-4 py-3 font-semibold">Tarif per kg (Rp)</th>
                            <th class="px-4 py-3 text-center font-semibold">Aktif</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($rates as $rate)
                            <tr x-show="@js(\Illuminate\Support\Str::lower($rate->province)).includes(q.toLowerCase().trim())">
                                <td class="px-4 py-2.5 font-medium">{{ $rate->province }}</td>
                                <td class="px-4 py-2.5">
                                    <label for="cost_{{ $rate->id }}" class="sr-only">Tarif
                                        {{ $rate->province }}</label>
                                    <input id="cost_{{ $rate->id }}" type="number"
                                        name="rates[{{ $rate->id }}][cost]" min="0" max="1000000" step="500"
                                        value="{{ old('rates.' . $rate->id . '.cost', $rate->cost) }}"
                                        class="w-32 rounded-lg border px-3 py-1.5 text-sm focus:border-brand-dark focus:outline-hidden focus:ring-1 focus:ring-brand-dark {{ $errors->has('rates.' . $rate->id . '.cost') ? 'border-red-400' : 'border-gray-300' }}">
                                </td>
                                <td class="px-4 py-2.5 text-center">
                                    <input type="hidden" name="rates[{{ $rate->id }}][is_active]" value="0">
                                    <input type="checkbox" name="rates[{{ $rate->id }}][is_active]" value="1"
                                        aria-label="Aktifkan {{ $rate->province }}" @checked(old('rates.' . $rate->id . '.is_active', $rate->is_active))
                                        class="h-4 w-4 rounded border-gray-300 accent-brand-dark">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div
                class="sticky bottom-0 -mx-4 mt-4 border-t border-gray-200 bg-white/95 p-3 backdrop-blur-sm sm:mx-0 sm:rounded-xl sm:border">
                <button type="submit" :disabled="submitting"
                    class="w-full rounded-lg bg-brand-dark px-5 py-2.5 text-sm font-semibold text-white transition active:scale-95 disabled:cursor-not-allowed disabled:opacity-60">
                    <span x-text="submitting ? 'Menyimpan…' : 'Simpan Semua Tarif'"></span>
                </button>
            </div>
        </form>
    </div>
@endsection
