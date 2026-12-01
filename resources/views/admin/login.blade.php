@extends('layouts.admin')

@section('title', 'Masuk')

@section('content')
    @php
        $input =
            'mt-1.5 w-full rounded-lg border px-3.5 py-2.5 text-sm transition focus:border-brand-dark focus:outline-hidden focus:ring-1 focus:ring-brand-dark';
        $border = $errors->any() ? 'border-red-400' : 'border-gray-300';
    @endphp

    <div class="flex min-h-dvh items-center justify-center px-4 py-10">
        <div class="w-full max-w-sm">
            <div class="animate-fade-up text-center">
                <p class="text-2xl font-bold">
                    <span class="text-brand-dark">Aroma</span><span class="text-accent">Loka</span>
                </p>
                <p class="mt-1 text-sm text-muted">Masuk ke panel admin</p>
            </div>

            <form method="POST" action="{{ route('admin.login.submit') }}" x-data="{ submitting: false }" @submit="submitting = true"
                class="animate-fade-up mt-6 space-y-4 rounded-xl border border-gray-200 bg-white p-6 shadow-sm"
                style="animation-delay: 100ms">
                @csrf

                @if ($errors->any())
                    <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div>
                    <label for="email" class="text-sm font-semibold">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username"
                        autofocus class="{{ $input }} {{ $border }}">
                </div>

                <div>
                    <label for="password" class="text-sm font-semibold">Kata sandi</label>
                    <input id="password" type="password" name="password" autocomplete="current-password"
                        class="{{ $input }} {{ $border }}">
                </div>

                <label class="flex items-center gap-2 text-sm text-muted">
                    <input type="checkbox" name="remember" value="1"
                        class="h-4 w-4 rounded border-gray-300 accent-brand-dark">
                    Ingat saya di perangkat ini
                </label>

                <button type="submit" :disabled="submitting"
                    class="w-full rounded-lg bg-brand-dark px-5 py-3 text-sm font-semibold text-white transition duration-200 hover:-translate-y-0.5 hover:shadow-md active:translate-y-0 active:scale-95 disabled:cursor-not-allowed disabled:opacity-60 disabled:hover:translate-y-0 disabled:hover:shadow-none">
                    <span x-text="submitting ? 'Memeriksa…' : 'Masuk'"></span>
                </button>
            </form>
        </div>
    </div>
@endsection
